<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PrivacyPolicyController extends Controller
{
    public function index()
    {
        return view('front.privacy-policy');
    }

    public function termsConditions()
    {
        return view('front.terms-and-conditions');
    }
}
