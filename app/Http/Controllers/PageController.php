<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * PageController
 *
 * Thin controller — zero business logic, just returns views.
 * All static page rendering lives here.
 */
class PageController extends Controller
{
    public function home(): \Illuminate\View\View
    {
        return view('pages.home', ['page' => 'home']);
    }

    public function about(): \Illuminate\View\View
    {
        return view('pages.about', ['page' => 'about']);
    }

    public function quality(): \Illuminate\View\View
    {
        return view('pages.quality', ['page' => 'quality']);
    }

    public function certified(): \Illuminate\View\View
    {
        return view('pages.certified', ['page' => 'certified']);
    }

    public function products(): \Illuminate\View\View
    {
        return view('pages.products', ['page' => 'products']);
    }

    public function safety(): \Illuminate\View\View
    {
        return view('pages.safety', ['page' => 'safety']);
    }

    public function fleet(): \Illuminate\View\View
    {
        return view('pages.fleet', ['page' => 'fleet']);
    }

    public function gallery(): \Illuminate\View\View
    {
        return view('pages.gallery', ['page' => 'gallery']);
    }

    public function news(): \Illuminate\View\View
    {
        return view('pages.news', ['page' => 'news']);
    }

    public function certs(): \Illuminate\View\View
    {
        return view('pages.certs', ['page' => 'certs']);
    }

    public function privacy(): \Illuminate\View\View
    {
        return view('pages.privacy', ['page' => 'privacy']);
    }

    public function cookies(): \Illuminate\View\View
    {
        return view('pages.cookies', ['page' => 'cookies']);
    }
}
