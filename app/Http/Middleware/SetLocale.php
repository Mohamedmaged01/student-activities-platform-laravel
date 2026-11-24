<?php

namespace App\Http\Middleware;

use App\Support\Dict;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the {lang} route prefix (ar|en) and shares the dictionary with every view,
 * replacing the [lang] segment + getDictionary() of the Next.js app.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $lang = $request->route('lang');

        if (! in_array($lang, Dict::LOCALES, true)) {
            abort(404);
        }

        app()->setLocale($lang);
        URL::defaults(['lang' => $lang]);

        View::share([
            'lang' => $lang,
            'isAr' => $lang === 'ar',
            'dict' => Dict::get($lang),
        ]);

        // Controllers receive the remaining route parameters without {lang}.
        $request->route()->forgetParameter('lang');

        return $next($request);
    }
}
