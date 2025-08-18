<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    function index()
    {
        // $Services = Service::latest()->paginate(6);
        // return view('frontend.index', compact('Services'));


        // // <!-- I Refactoring Service Data  by using Components Pages  for show in Home page and Service Page and another page if i want -->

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
