<span class="mr-2 text-muted">Language:</span>
<select id="inputLang" class="form-control form-control-sm m-0">
    @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
        <option value="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
            {{ app()->getLocale() === $localeCode ? 'selected' : '' }}>
            {{ $properties['native'] }}
        </option>
    @endforeach
</select>

<script>
    document.getElementById('inputLang').addEventListener('change', function() {
        window.location.href = this.value;
    });
</script>


{{-- ================================================ --}}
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



{{-- ================================================ --}}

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

{{-- ================================================ --}}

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


{{-- ================================================ --}}


{{-- @php
             $locale = LaravelLocalization::getCurrentLocale() == 'ar' ? 'en' : 'ar';
         @endphp
         <li class="nav-item">
             <a class="nav-link text-muted my-2" href="{{ LaravelLocalization::getLocalizedURL($locale) }}"
                 id="langSwitcher">
                 {{ strtoupper($locale) }}
             </a>
         </li> --}}

{{-- ================================================ --}}


{{-- <div class="form-group  d-inline-flex">
             <label for="inputLang ">Language</label>
             <select id="inputLang" class="form-control">
                 <option value="en">English</option>
                 <option value="fr">Français</option>
             </select>
         </div> --}}

{{-- ================================================ --}}

{{-- @php
             $locale = LaravelLocalization::getCurrentLocale() == 'ar' ? 'en' : 'ar';
         @endphp
         <li class="nav-item">
             <a class="nav-link text-muted my-2" href="{{ LaravelLocalization::getLocalizedURL($locale) }}"
                 id="langSwitcher">
                 {{ strtoupper($locale) }}
             </a>
         </li> --}}

{{-- ================================================ --}}

{{-- <li class="nav-item">
             <a class="nav-link text-muted my-2"
                 href="{{ LaravelLocalization::getLocalizedURL(LaravelLocalization::getCurrentLocale() == 'ar' ? 'en' : 'ar') }}"
                 id="langSwitcher">
                 {{ strtoupper(LaravelLocalization::getCurrentLocale() == 'ar' ? 'en' : 'ar') }}
             </a>
         </li> --}}

{{-- ================================================ --}}

{{-- <li class="nav-item">
             <a class="nav-link text-muted my-2" href="#" id="langSwitcher">
                 {{ strtoupper(LaravelLocalization::getCurrentLocale() == 'ar' ? 'en' : 'ar') }}
             </a>
         </li> --}}






{{-- ================================================ --}}



{{-- @php
    $locale = LaravelLocalization::getCurrentLocale() == 'ar' ? 'en' : 'ar';
@endphp
<a class="nav-link text-muted my-2" href="{{ LaravelLocalization::getLocalizedURL($locale) }}" id="langSwitcher">
    {{ strtoupper($locale) }}
</a> --}}
