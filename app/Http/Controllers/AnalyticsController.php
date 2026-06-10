<?php

namespace App\Http\Controllers;

use App\Services\EmployeeSurveyService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __construct(
        protected EmployeeSurveyService $surveyService
    ) {}

    public function analysis(): View
    {
        return view('analysis', $this->viewData());
    }

    public function insights(): View
    {
        return view('insights', $this->viewData());
    }

    public function datatables(): View
    {
        return view('datatables', $this->viewData());
    }

    /**
     * @return array{analyticsData: array|null}
     */
    private function viewData(): array
    {
        $user = Auth::user();
        $analyticsData = null;

        if ($user) {
            $user->loadMissing('umkm');
        }

        if ($user?->id_umkm && in_array($user->role, ['owner', 'admin'], true)) {
            $analyticsData = $this->surveyService->getAnalyticsData((int) $user->id_umkm);
        }

        return [
            'analyticsData' => $analyticsData,
            'hasSurveyData' => $analyticsData !== null,
        ];
    }
}
