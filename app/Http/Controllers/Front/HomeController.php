<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\Post;
use App\Models\Partner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $specialties = Specialty::with('image')->take(8)->get();
        $hospitals = Hospital::with(['image', 'specialty'])->withCount('doctors')->take(6)->get();
        $doctors = Doctor::with(['image', 'specialty'])->take(6)->get();
        $latestPosts = Post::with(['image', 'specialty'])->latest()->take(3)->get();
        $partners = Partner::with('image')->get();

        return view('index', compact('specialties', 'hospitals', 'doctors', 'latestPosts', 'partners'));
    }

    public function specialties()
    {
        $specialties = Specialty::with('image')->get();
        return view('specialties', compact('specialties'));
    }

    public function about()
    {
        return view('about-us');
    }

    public function contact()
    {
        return view('contact-us');
    }

    public function consultation()
    {
        return view('consultation');
    }

    public function privacy()
    {
        return view('privacy');
    }

    public function policies()
    {
        return view('policies');
    }

    public function serviceDetails()
    {
        return view('service-details');
    }
}

