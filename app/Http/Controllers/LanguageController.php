<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index()
    {
        $currentLocale = session('locale', 'id');

        return view('language.index', compact('currentLocale'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'locale' => ['required', 'in:id,en'],
        ]);

        $locale = $validated['locale'];

        session(['locale' => $locale]);

        $msg = $locale === 'en'
            ? 'Language successfully switched to English.'
            : 'Bahasa berhasil diubah ke Bahasa Indonesia.';

        return back()->with('success', $msg);
    }
}