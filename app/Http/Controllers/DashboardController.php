<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

final class DashboardController extends Controller
{
    public function index(Request $request): Response|SymfonyResponse
    {
        $user = $request->user();

        if ($user instanceof User && $user->role === UserRole::Admin) {
            if ($request->header('X-Inertia')) {
                return Inertia::location(route('filament.admin.pages.dashboard'));
            }

            return redirect()->route('filament.admin.pages.dashboard');
        }

        if ($user instanceof User && $user->role === UserRole::Staff) {
            if ($request->header('X-Inertia')) {
                return Inertia::location(route('filament.admin.resources.bookings.index'));
            }

            return redirect()->route('filament.admin.resources.bookings.index');
        }

        return Inertia::render('Dashboard');
    }
}
