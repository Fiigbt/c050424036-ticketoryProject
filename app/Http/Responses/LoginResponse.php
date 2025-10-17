<?php

namespace App\Http\Responses;

use Filament\Auth\Http\Responses\LoginResponse as BaseLoginResponse;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Livewire\Features\SupportRedirects\Redirector;

class LoginResponse extends BaseLoginResponse
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return redirect()->to(Filament::getPanel('admin')->getUrl());
        }

        if ($user->hasRole('technician')) {
            return redirect()->to(Filament::getPanel('technician')->getUrl());
        }

        return redirect()->to(Filament::getPanel('user')->getUrl());
    }
}
