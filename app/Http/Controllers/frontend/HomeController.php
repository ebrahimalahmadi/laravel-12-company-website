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
        // return view('frontend.index');


        // $Services = Service::findOrFail(225);
        // $Services = Service::all();
        // $Services = Service::paginate(6);
        // $Services = Service::get()->orderBy('desc');
        $Services = Service::latest()->paginate(6);
        return view('frontend.index', compact('Services'));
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
