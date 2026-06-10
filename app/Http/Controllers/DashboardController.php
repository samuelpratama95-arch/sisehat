<?php

namespace App\Http\Controllers;

use App\Services\EmployeeSurveyService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected EmployeeSurveyService $surveyService
    ) {}

    public function index(): View
    {
        $user = Auth::user()->loadMissing('umkm');
        $dashboardData = null;

        if ($user->id_umkm && in_array($user->role, ['owner', 'admin'], true)) {
            $dashboardData = $this->surveyService->getDashboardData((int) $user->id_umkm);
        }

        $hasSurveyData = $dashboardData !== null;

        return view('dashboard', compact('dashboardData', 'hasSurveyData'));
    }
}
