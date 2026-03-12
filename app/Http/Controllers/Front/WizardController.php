<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WizardController extends Controller
{
    public function step1()
    {
        return view('questions');
    }

    public function step2()
    {
        return view('q2');
    }

    public function step3()
    {
        return view('q3');
    }

    public function step4()
    {
        return view('q4');
    }

    public function step5()
    {
        return view('q5');
    }
}
