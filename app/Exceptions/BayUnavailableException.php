<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BayUnavailableException extends Exception
{
    public function __construct(
        string $bayCode,
        string $currentStatus,
        int $code = 422
    ) {
        parent::__construct(
            "Bay [{$bayCode}] tidak dapat digunakan karena berstatus '{$currentStatus}'. Pilih bay lain yang tersedia.",
            $code
        );
    }

    public function render(Request $request): RedirectResponse
    {
        return back()
            ->withInput()
            ->with('error', $this->getMessage());
    }
}