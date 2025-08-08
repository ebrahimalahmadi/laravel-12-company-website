<!DOCTYPE html>
<html lang="en">

@include('frontend.partials.head')

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        @include('frontend.partials.SpinnerStart')
        <!-- Spinner End -->


        <!-- Navbar & Hero Start -->
        @include('frontend.partials.navbar')
        {{-- @include('frontend.partials.hero') --}}
        @yield('hero')
        <!-- Navbar & Hero End -->

        @yield('content')

        <!-- Footer Start -->
        @include('frontend.partials.footer')
        <!-- Footer End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Start -->
    @include('frontend.partials.scripts')
    <!-- JavaScript End -->
</body>

</html>
