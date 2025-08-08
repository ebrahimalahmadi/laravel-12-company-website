<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    function index()
    {
        return view('frontend.index');
    }


    function Service()
    {
        return view('frontend.Service.index');
    }

    function about()
    {
        return view('frontend.about.index');
    }

    function contact()
    {
        return view('frontend.contact.index');
    }
}
