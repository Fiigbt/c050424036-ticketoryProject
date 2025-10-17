<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Filament\Facades\Filament;

class RedirectToProperPanelMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            $user = auth()->user();

            // Ambil panel aktif saat ini, bisa null jika belum di Filament route
            $currentPanel = Filament::getCurrentPanel()?->getId();

            $targetPanel = null;

            if ($user->hasRole('admin')) {
                $targetPanel = 'admin';
            } elseif ($user->hasRole('technician')) {
                $targetPanel = 'technician';
            } elseif ($user->hasRole('user')) {
                $targetPanel = 'user';
            }

            if ($targetPanel && $currentPanel !== $targetPanel) {
                return redirect()->to(Filament::getPanel($targetPanel)->getUrl());
            }
        }

        return $next($request);
    }
}
