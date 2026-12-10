<?php

namespace App\Modules\Care\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.dashboard', ['profile' => current_profile()]);
    }

    public function today(Request $request): View
    {
        return view('app.dashboard', ['profile' => current_profile()]);
    }

    public function more(): View
    {
        return view('app.more');
    }

    public function poll(Request $request): JsonResponse
    {
        return response()->json(['ok' => true]);
    }
}
