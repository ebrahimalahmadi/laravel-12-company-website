@if (count($Companies) > 0)
    <!-- Client Start -->
    <div class="container-xxl bg-primary my-6 py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="owl-carousel client-carousel">
                @foreach ($Companies as $Companie)
                    <a href="#"><img class="img-fluid" src="{{ asset("storage/Companies/$Companie->image") }}"
                            alt=""></a>
                @endforeach
            </div>

        </div>
    </div>
    <!-- Client End -->
@endif





{{-- <div class="owl-carousel client-carousel">
                <a href="#"><img class="img-fluid" src="{{ asset('assets-frontend') }}/img/logo-1.png"
                        alt=""></a>
                <a href="#"><img class="img-fluid" src="{{ asset('assets-frontend') }}/img/logo-2.png"
                        alt=""></a>
                <a href="#"><img class="img-fluid" src="{{ asset('assets-frontend') }}/img/logo-3.png"
                        alt=""></a>
                <a href="#"><img class="img-fluid" src="{{ asset('assets-frontend') }}/img/logo-4.png"
                        alt=""></a>
                <a href="#"><img class="img-fluid" src="{{ asset('assets-frontend') }}/img/logo-5.png"
                        alt=""></a>
                <a href="#"><img class="img-fluid" src="{{ asset('assets-frontend') }}/img/logo-6.png"
                        alt=""></a>
                <a href="#"><img class="img-fluid" src="{{ asset('assets-frontend') }}/img/logo-7.png"
                        alt=""></a>
                <a href="#"><img class="img-fluid" src="{{ asset('assets-frontend') }}/img/logo-8.png"
                        alt=""></a>
            </div> --}}
