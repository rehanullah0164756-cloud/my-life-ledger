<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch(Request $request): RedirectResponse
    {
        $locale = $request->get('locale', 'en');

        if (!in_array($locale, ['en', 'ur'])) {
            $locale = 'en';
        }

        // Save in session
        Session::put('locale', $locale);

        // Also save in user profile if logged in
        if (auth()->check()) {
            auth()->user()->update(['locale' => $locale]);
        }

        return back()->with('success',
            $locale === 'ur'
                ? 'زبان کامیابی سے تبدیل ہو گئی!'
                : 'Language changed successfully!'
        );
    }
}
