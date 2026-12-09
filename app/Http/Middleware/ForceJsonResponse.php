<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Для API клиент мог не прислать заголовок Accept.
 * Ставим его сами, чтобы ошибки (валидация, 401, 404) всегда приходили в JSON, а не редиректом.
 * Плюс отдаём кириллицу без \u-экранирования.
 */
class ForceJsonResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        $response = $next($request);

        // Русские буквы и слэши отдаём как есть, а не Т и \/ — так ответ читается глазами
        if ($response instanceof JsonResponse) {
            $response->setEncodingOptions($response->getEncodingOptions() | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return $response;
    }
}
