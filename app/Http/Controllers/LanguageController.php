<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch(Request $request)
    {
        $language = $request->input('language');
        
        if (in_array($language, ['pt_BR', 'en'])) {
            Session::put('locale', $language);
            App::setLocale($language);
        }
        
        return redirect()->back();
    }
}