    <!-- Navbar & Hero Start -->
    <div class="container-xxl position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="{{ url('frontend/') }}" class="navbar-brand p-0">
                <h1 class="m-0">BizConsult</h1>
                {{-- <img src="{{ asset('assets-frontend/img/logo-1.png') }}" alt="Logo"> --}}

            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    {{-- <a href="{{ url('frontend/') }}" class="nav-item nav-link @yield('Home-active')">Home</a> --}}
                    <a href="{{ url('/') }}" class="nav-item nav-link @yield('Home-active')">Home</a>
                    <a href="{{ route('frontend.about') }}" class="nav-item nav-link @yield('About-active')">About</a>
                    <a href="{{ route('frontend.service') }}" class="nav-item nav-link @yield('Service-active')">Service</a>
                    <a href="{{ route('frontend.contact') }}" class="nav-item nav-link @yield('Contact-active')">Contact</a>
                </div>
            </div>
        </nav>
    </div>
    <!-- Navbar & Hero End -->
