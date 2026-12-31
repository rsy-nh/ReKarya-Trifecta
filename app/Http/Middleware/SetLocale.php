<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = Auth::check() ? Auth::user()->language : session('locale', config('app.locale', 'id'));
        if (!in_array($locale, ['id', 'en'], true)) $locale = 'id';

        session(['locale' => $locale]);
        App::setLocale($locale);
        return $next($request);
    }
}
