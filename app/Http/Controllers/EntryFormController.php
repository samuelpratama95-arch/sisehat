<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Umkm;
use App\Services\EmployeeSurveyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EntryFormController extends Controller
{
    public function __construct(
        protected EmployeeSurveyService $surveyService
    ) {}

    public function ownerForm(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user->role === 'employee') {
            return redirect()->route('entryform.employee');
        }

        if (!$user->id_umkm) {
            return redirect()->route('dashboard')
                ->withErrors(['umkm' => 'Akun Anda belum terhubung ke UMKM. Hubungi administrator.']);
        }

        $questionsByPilar = Question::forRole('owner')
            ->orderBy('id_question')
            ->get()
            ->groupBy('pilar');

        return view('entryform', [
            'questionsByPilar' => $questionsByPilar,
            'pilarLabels' => Question::pilarLabels(),
            'targetRole' => 'owner',
        ]);
    }

    public function employeeForm(): View|RedirectResponse
    {
        if (Auth::check() && in_array(Auth::user()->role, ['owner', 'admin'], true)) {
            return redirect()->route('entryform.owner');
        }

        $questionsByPilar = Question::forRole('employee')
            ->orderBy('id_question')
            ->get()
            ->groupBy('pilar');

        $umkmList = Umkm::orderBy('nama_umkm')->get(['id_umkm', 'nama_umkm']);
        $defaultUmkmId = Auth::user()?->id_umkm;

        return view('entryformkaryawan', [
            'questionsByPilar' => $questionsByPilar,
            'pilarLabels' => Question::pilarLabels(),
            'targetRole' => 'employee',
            'umkmList' => $umkmList,
            'defaultUmkmId' => $defaultUmkmId,
        ]);
    }

    public function submitOwner(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->id_umkm) {
            return back()->withErrors(['umkm' => 'Akun Anda belum terhubung ke UMKM.']);
        }

        $validated = $request->validate([
            'answers' => ['required', 'array', 'min:1'],
        ]);

        $ownerQuestions = Question::forRole('owner')->get();
        $answers = [];

        foreach ($ownerQuestions as $question) {
            $key = (string) $question->id_question;
            if (!isset($validated['answers'][$key]) && !isset($validated['answers'][$question->id_question])) {
                return back()->withErrors(['answers' => 'Semua pertanyaan wajib dijawab.'])->withInput();
            }

            $nilai = (int) ($validated['answers'][$key] ?? $validated['answers'][$question->id_question]);

            if ($question->pilar === 'INS') {
                if ($nilai < 1 || $nilai > 3) {
                    return back()->withErrors(['answers' => 'Jawaban Institutional Resources tidak valid.'])->withInput();
                }
            } elseif ($nilai < 1 || $nilai > 5) {
                return back()->withErrors(['answers' => 'Jawaban tidak valid.'])->withInput();
            }

            $answers[$question->id_question] = $nilai;
        }

        $this->surveyService->simpanOwner(
            (int) $user->id_umkm,
            $user->display_name,
            $answers,
            $user->id_user
        );

        return redirect()
            ->route('dashboard')
            ->with('success', 'Survei owner berhasil disimpan. Dashboard telah diperbarui.');
    }

    public function submitEmployee(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_umkm' => ['required', 'integer', 'exists:umkm,id_umkm'],
            'nama' => ['required', 'string', 'max:100'],
            'gender' => ['required', Rule::in(['1', '2', 1, 2])],
            'answers' => ['required', 'array', 'min:1'],
            'answers.*' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $employeeQuestionIds = Question::forRole('employee')->pluck('id_question')->all();
        $missing = array_diff($employeeQuestionIds, array_map('intval', array_keys($validated['answers'])));

        if (!empty($missing)) {
            return back()->withErrors(['answers' => 'Semua pertanyaan wajib dijawab.'])->withInput();
        }

        $this->surveyService->simpanEmployee(
            (int) $validated['id_umkm'],
            $validated['nama'],
            $validated['answers'],
            (int) $validated['gender'],
            Auth::id()
        );

        return redirect()->route('success', ['type' => 'karyawan']);
    }
}
