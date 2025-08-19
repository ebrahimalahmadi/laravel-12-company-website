<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Http\Requests\StoreSubscriberRequest;
use App\Models\Message;
use App\Models\Service;
use App\Models\Subscriber;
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

    /**
     * SubscriberStore
     */
    public function SubscriberStore(StoreSubscriberRequest $request)
    {
        $data = $request->validated();
        $Save_Data = Subscriber::create($data);
        return back()->with('subscriber_success_msg', 'Subscribed Successfully');
    }

    /**
     * ContactStore
     */
    public function contactStore(StoreMessageRequest $request)
    {
        $data = $request->validated();
        Message::create($data);
        return back()->with('success', 'Your Message sent Successfully');
    }
}
