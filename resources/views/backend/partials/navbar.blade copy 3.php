 <nav class="topnav navbar navbar-light">
     <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
         <i class="fe fe-menu navbar-toggler-icon"></i>
     </button>
     <form class="form-inline mr-auto searchform text-muted">
         <input class="form-control mr-sm-2 bg-transparent border-0 pl-4 text-muted" type="search"
             placeholder="Type something..." aria-label="Search">
     </form>
     <ul class="nav">


         <li class="nav-item d-flex align-items-center">
             @include('backend.partials.language')
         </li>

         {{-- <li class="nav-item d-flex align-items-center">
             <span class="mr-2 text-muted">Language:</span>
             <select id="inputLang" class="form-control form-control-sm m-0">
                 @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                     <option value="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                         {{ app()->getLocale() === $localeCode ? 'selected' : '' }}>
                         {{ $properties['native'] }}
                     </option>
                 @endforeach
             </select>
         </li>

         <script>
             document.getElementById('inputLang').addEventListener('change', function() {
                 window.location.href = this.value;
             });
         </script> --}}


         {{-- <li class="nav-item d-flex align-items-center">
             <select id="inputLang" class="form-control form-control-sm m-0">
                 @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                     <option value="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                         {{ app()->getLocale() === $localeCode ? 'selected' : '' }}>
                         {{ $properties['native'] }}
                     </option>
                 @endforeach
             </select>
         </li>

         <script>
             document.getElementById('inputLang').addEventListener('change', function() {
                 window.location.href = this.value;
             });
         </script> --}}



         {{-- <li class="nav-item">
             <a class="nav-link text-muted my-2" href="#">
                 <i class="fe fe-16">
                     <select id="inputLang" class="form-control">
                         @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                             <option value="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                                 {{ app()->getLocale() === $localeCode ? 'selected' : '' }}>
                                 {{ $properties['native'] }}
                             </option>
                         @endforeach
                     </select>
                 </i>
             </a>
         </li>

         <script>
             document.getElementById('inputLang').addEventListener('change', function() {
                 window.location.href = this.value;
             });
         </script> --}}



         {{-- @php
             $locale = LaravelLocalization::getCurrentLocale() == 'ar' ? 'en' : 'ar';
         @endphp
         <li class="nav-item">
             <a class="nav-link text-muted my-2" href="{{ LaravelLocalization::getLocalizedURL($locale) }}"
                 id="langSwitcher">
                 {{ strtoupper($locale) }}
             </a>
         </li> --}}

         {{-- <div class="form-group  d-inline-flex">
             <label for="inputLang ">Language</label>
             <select id="inputLang" class="form-control">
                 <option value="en">English</option>
                 <option value="fr">Français</option>
             </select>
         </div> --}}

         {{-- @php
             $locale = LaravelLocalization::getCurrentLocale() == 'ar' ? 'en' : 'ar';
         @endphp
         <li class="nav-item">
             <a class="nav-link text-muted my-2" href="{{ LaravelLocalization::getLocalizedURL($locale) }}"
                 id="langSwitcher">
                 {{ strtoupper($locale) }}
             </a>
         </li> --}}

         {{-- <li class="nav-item">
             <a class="nav-link text-muted my-2"
                 href="{{ LaravelLocalization::getLocalizedURL(LaravelLocalization::getCurrentLocale() == 'ar' ? 'en' : 'ar') }}"
                 id="langSwitcher">
                 {{ strtoupper(LaravelLocalization::getCurrentLocale() == 'ar' ? 'en' : 'ar') }}
             </a>
         </li> --}}

         {{-- <li class="nav-item">
             <a class="nav-link text-muted my-2" href="#" id="langSwitcher">
                 {{ strtoupper(LaravelLocalization::getCurrentLocale() == 'ar' ? 'en' : 'ar') }}
             </a>
         </li> --}}

         <li class="nav-item">
             <a class="nav-link text-muted my-2" href="#" id="modeSwitcher" data-mode="light">
                 <i class="fe fe-sun fe-16"></i>
             </a>
         </li>
         <li class="nav-item">
             <a class="nav-link text-muted my-2" href="./#" data-toggle="modal" data-target=".modal-shortcut">
                 <span class="fe fe-grid fe-16"></span>
             </a>
         </li>
         <li class="nav-item nav-notif">
             <a class="nav-link text-muted my-2" href="./#" data-toggle="modal" data-target=".modal-notif">
                 <span class="fe fe-bell fe-16"></span>
                 <span class="dot dot-md bg-success"></span>
             </a>
         </li>
         <li class="nav-item dropdown">
             <a class="nav-link dropdown-toggle text-muted pr-0" href="#" id="navbarDropdownMenuLink"
                 role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                 <span class="avatar avatar-sm mt-2">
                     <img src="{{ asset('assets-backend') }}/./assets/avatars/face-1.jpg" alt="..."
                         class="avatar-img rounded-circle">
                 </span>
             </a>
             <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                 <a class="dropdown-item" href="#">Profile</a>
                 <a class="dropdown-item" href="#">Settings</a>
                 <a class="dropdown-item" href="#">Activities</a>

                 <form method="POST" action="{{ route('admin.logout') }}">
                     @csrf
                     <button class="dropdown-item text-danger" type="submit">{{ __('keywords.logout') }}</button>
                 </form>

             </div>
         </li>
     </ul>
 </nav>
