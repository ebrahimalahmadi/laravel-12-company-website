    <aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
        <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
            <i class="fe fe-x"><span class="sr-only"></span></i>
        </a>
        <nav class="vertnav navbar navbar-light">
            <!-- nav bar -->
            <div class="w-100 mb-4 d-flex">
                <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="{{ route('admin.index') }}">
                    <svg version="1.1" id="logo" class="navbar-brand-img brand-sm"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                        viewBox="0 0 120 120" xml:space="preserve">
                        <g>
                            <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
                            <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
                            <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
                        </g>
                    </svg>
                </a>
            </div>
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item w-100">
                    <a class="nav-link" href="{{ route('admin.index') }}">
                        <i class="fe fe-home fe-16"></i>
                        <span class="ml-3 item-text">{{ __('keywords.dashboard') }}</span>
                    </a>
                </li>
            </ul>

            {{-- <p class="text-muted nav-heading mt-4 mb-1">
                <span>{{ __('keywords.Services_Setup') }}</span>
            </p>
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item dropdown">
                    <a href="#ui-elements" data-toggle="collapse" aria-expanded="false"
                        class="dropdown-toggle nav-link">
                        <i class="fe fe-codesandbox fe-20"></i>
                        <span class="ml-3 item-text">{{ __('keywords.services') }}</span>
                    </a>
                    <ul class="collapse list-unstyled pl-4 w-100" id="ui-elements">
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="{{ route('admin.services.index') }}"><span
                                    class="ml-1 item-text">{{ __('keywords.add_new_service') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="{{ route('admin.services.create') }}"><span
                                    class="ml-1 item-text">{{ __('keywords.List_service') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="./ui-typograpy.html"><span
                                    class="ml-1 item-text">Typograpy</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="./ui-icons.html"><span
                                    class="ml-1 item-text">Icons</span></a>
                        </li>
                    </ul>
                </li> --}}

            <p class="text-muted nav-heading mt-4 mb-1">
                <span>{{ __('keywords.components') }}</span>
            </p>

            {{-- Services --}}
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item w-100">
                    <a class="nav-link" href="{{ route('admin.services.index') }}">
                        <i class="fe fe-codesandbox fe-16"></i>
                        <span class="ml-3 item-text">{{ __('keywords.services') }}</span>
                    </a>
                </li>
            </ul>

            {{-- features --}}
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item w-100">
                    <a class="nav-link" href="{{ route('admin.features.index') }}">
                        <i class="fe fe-bookmark fe-16"></i>
                        <span class="ml-3 item-text">{{ __('keywords.features') }}</span>
                    </a>
                </li>
            </ul>

            {{-- messages --}}
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item w-100">
                    <a class="nav-link" href="{{ route('admin.messages.index') }}">
                        <i class="fe fe-message-square fe-16"></i>
                        <span class="ml-3 item-text">{{ __('keywords.messages') }}</span>
                    </a>
                </li>
            </ul>

            {{-- Subscribers --}}
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item w-100">
                    <a class="nav-link" href="{{ route('admin.subscribers.index') }}">
                        <i class="fe fe-users fe-16"></i>
                        <span class="ml-3 item-text">{{ __('keywords.subscribers') }}</span>
                    </a>
                </li>
            </ul>

            {{-- Testmonials --}}
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item w-100">
                    <a class="nav-link" href="{{ route('admin.testmonials.index') }}">
                        <i class="fe fe-message-circle fe-16"></i>
                        <span class="ml-3 item-text">{{ __('keywords.testmonials') }}</span>
                    </a>
                </li>
            </ul>


            {{-- Members --}}
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item w-100">
                    <a class="nav-link" href="{{ route('admin.members.index') }}">
                        <i class="fe fe-slack fe-16"></i>
                        <span class="ml-3 item-text">{{ __('keywords.members') }}</span>
                    </a>
                </li>
            </ul>


            {{-- Settings --}}
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item w-100">
                    <a class="nav-link" href="{{ route('admin.settings.index') }}">
                        <i class="fe fe-settings fe-16"></i>
                        <span class="ml-3 item-text">{{ __('keywords.settings') }}</span>
                    </a>
                </li>
            </ul>

            {{-- Companies --}}
            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item w-100">
                    <a class="nav-link" href="{{ route('admin.companies.index') }}">
                        <i class="fe fe-settings fe-16"></i>
                        <span class="ml-3 item-text">{{ __('keywords.Companies') }}</span>
                    </a>
                </li>
            </ul>



            <p class="text-muted nav-heading mt-4 mb-1">
                <span>Extra</span>
            </p>

            <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item dropdown">
                    <a href="#pages" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                        <i class="fe fe-file fe-16"></i>
                        <span class="ml-3 item-text">Pages</span>
                    </a>
                    <ul class="collapse list-unstyled pl-4 w-100 w-100" id="pages">
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="./page-orders.html">
                                <span class="ml-1 item-text">Orders</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="./page-timeline.html">
                                <span class="ml-1 item-text">Timeline</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="./page-invoice.html">
                                <span class="ml-1 item-text">Invoice</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="./page-404.html">
                                <span class="ml-1 item-text">Page 404</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="./page-500.html">
                                <span class="ml-1 item-text">Page 500</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="./page-blank.html">
                                <span class="ml-1 item-text">Blank</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a href="#auth" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                        <i class="fe fe-shield fe-16"></i>
                        <span class="ml-3 item-text">Authentication</span>
                    </a>
                    <ul class="collapse list-unstyled pl-4 w-100" id="auth">
                        <a class="nav-link pl-3" href="./auth-login.html"><span class="ml-1">Login 1</span></a>
                        <a class="nav-link pl-3" href="./auth-login-half.html"><span class="ml-1">Login
                                2</span></a>
                        <a class="nav-link pl-3" href="./auth-register.html"><span class="ml-1">Register</span></a>
                        <a class="nav-link pl-3" href="./auth-resetpw.html"><span class="ml-1">Reset
                                Password</span></a>
                        <a class="nav-link pl-3" href="./auth-confirm.html"><span class="ml-1">Confirm
                                Password</span></a>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a href="#layouts" data-toggle="collapse" aria-expanded="false"
                        class="dropdown-toggle nav-link">
                        <i class="fe fe-layout fe-16"></i>
                        <span class="ml-3 item-text">Layout</span>
                    </a>
                    <ul class="collapse list-unstyled pl-4 w-100" id="layouts">
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="./index.html"><span
                                    class="ml-1 item-text">Default</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="./index-horizontal.html"><span class="ml-1 item-text">Top
                                    Navigation</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pl-3" href="./index-boxed.html"><span
                                    class="ml-1 item-text">Boxed</span></a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </aside>
