<!doctype html>
<html lang="en">

@include('backend.partials.head')

{{-- <body class="vertical  light  "> --}}

<body class="vertical  light  @if (LaravelLocalization::getCurrentLocale() == 'ar') rtl @endif">
    <div class="wrapper">
        <!-- navbar Start -->
        @include('backend.partials.navbar')
        <!-- navbar End -->

        <!-- sidebar Start -->
        @include('backend.partials.sidebar')
        <!-- sidebar End -->


        <main role="main" class="main-content">
            @yield('content')
        </main> <!-- main -->
    </div> <!-- .wrapper -->




    <!-- scripts Start -->
    @include('backend.partials.scripts')
    <!-- scripts End -->

</body>

</html>
