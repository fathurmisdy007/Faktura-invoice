<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Validation\ValidationException;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function shouldValidateTurnstile(): bool
    {
        return filled(config('services.turnstile.site_key'))
            && filled(config('services.turnstile.secret_key'));
    }

    protected function validateTurnstile(Request $request): void
    {
        if (!$this->shouldValidateTurnstile()) {
            return;
        }

        $request->validate([
            'cf-turnstile-response' => ['required', 'string'],
        ]);

        $result = Http::asForm()
            ->timeout(10)
            ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => config('services.turnstile.secret_key'),
                'response' => $request->input('cf-turnstile-response'),
                'remoteip' => $request->ip(),
            ])
            ->json();

        if (!($result['success'] ?? false)) {
            throw ValidationException::withMessages([
                'cf-turnstile-response' => 'Captcha tidak valid. Silakan coba lagi.',
            ]);
        }
    }
}
