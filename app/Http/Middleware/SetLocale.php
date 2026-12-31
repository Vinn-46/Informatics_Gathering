<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/** Memakai bahasa yang dipilih pengunjung di panel Pengaturan (disimpan di cookie "locale"). */
class SetLocale
{
    public const LOCALES = ['id', 'en'];

    public static function apply(Request $request): void
    {
        $locale = $request->cookie('locale');

        App::setLocale(in_array($locale, self::LOCALES, true) ? $locale : 'id');
    }

    public function handle(Request $request, Closure $next): Response
    {
        self::apply($request);

        return $next($request);
    }
}