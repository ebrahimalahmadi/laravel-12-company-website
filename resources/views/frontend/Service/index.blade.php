@extends('frontend.master')
@section('title', 'Service Page')
@section('Service-active', 'active')
@section('hero')
    <x-hero-section title='Services' subtitle='Services'></x-hero-section>
@endsection


@section('content')




    <!-- Service Start -->
    <x-front-end-services-component></x-front-end-services-component>
    <!-- Service End -->


    <!-- Testimonial Start -->

    <x-front-end-testmonials-component></x-front-end-testmonials-component>

    <!-- Testimonial End -->

@endsection
