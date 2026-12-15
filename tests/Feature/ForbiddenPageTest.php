<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/simplysmart13.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

namespace Tests\Feature;

use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

/**
 * Strona błędu 403 (resources/views/errors/403.blade.php, przestrzeń `errors::` rejestrowana przez
 * Illuminate\Foundation\Exceptions\Handler::getHttpExceptionView): bez tego widoku Laravel poza trybem debug
 * renderuje domyślną stronę Symfony, która treść wyjątku pomija — każdy middleware zgłaszający 403 z komunikatem
 * (np. przez `abort_unless(..., 403, $message)`) de facto nic nie pokazuje użytkownikowi.
 */
class ForbiddenPageTest extends TestCase
{
    public function test_forbidden_page_shows_the_exception_message(): void
    {
        $this->app->setLocale('pl');
        $exception = new HttpException(403, 'Testowa wiadomość o braku dostępu.');

        $response = $this->view('errors.403', ['exception' => $exception]);

        $response->assertSee('Testowa wiadomość o braku dostępu.');
    }

    public function test_forbidden_page_falls_back_to_default_text_when_exception_has_no_message(): void
    {
        $this->app->setLocale('pl');
        $exception = new HttpException(403);

        $response = $this->view('errors.403', ['exception' => $exception]);

        $response->assertSee(text('errors.403.lead'));
    }

    public function test_forbidden_page_includes_a_back_button(): void
    {
        $this->app->setLocale('pl');
        $exception = new HttpException(403, 'Komunikat.');

        $response = $this->view('errors.403', ['exception' => $exception]);

        $response->assertSee(text('errors.back'));
        $response->assertSee('window.history.back()', false);
    }

    public function test_every_forbidden_page_text_is_translated(): void
    {
        $this->app->setLocale('pl');
        $keys = ['errors.403.eyebrow', 'errors.403.title', 'errors.403.lead', 'errors.back'];

        foreach ($keys as $key) {
            $this->assertNotSame($key, text($key), "Brak tekstu {$key}.");
        }
    }
}
