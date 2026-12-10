
    <header class="site-header">
        <div class="container">
            <nav class="navbar navbar-expand-xl navbar-light p-0">
                <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                    <img src="{{ asset($site_setting->logo) }}" alt="Ruffino's School of Pool" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'brand-logo-wrap\'><span class=\'logo-r\'>R</span><span class=\'logo-text\'>uffino</span><div class=\'brand-tagline\'>THE RUFFINO SCHOOL OF POOL<br>COMMERCIAL CPO INSTRUCTOR</div></div>';">
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
                    <ul class="navbar-nav align-items-xl-center gap-1 my-3 my-xl-0">
                        <li class="nav-item"><a class="nav-link nav-pill-{{ Route::is('index') ? 'btn' : 'link' }}" href="{{ route('index') }}/">Home</a></li>
                        <li class="nav-item"><a class="nav-link nav-pill-{{ Route::is('about') ? 'btn' : 'link' }}" href="{{ route('about') }}">About</a></li>
                        
                        <!-- Services with direct link AND smooth dropdown toggle -->
                        <li class="nav-item dropdown">
                            <div class="nav-services-group">
                                <a class="nav-link-direct nav-pill-{{ Route::is('services') ? 'btn' : 'link' }}" href="{{ route('services') }}">Services</a>
                                <button type="button" class="dropdown-toggle-icon dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="visually-hidden">Toggle Dropdown</span>
                                </button>
                            </div>
                            <ul class="dropdown-menu shadow rounded-4 border-0">
                                <li><a class="dropdown-item" href="{{ route('services') }}#consulting"><i class="bi bi-chevron-right text-primary me-2"></i>Consulting Services</a></li>
                                <li><a class="dropdown-item" href="{{ route('services') }}#sales"><i class="bi bi-chevron-right text-primary me-2"></i>Sales & Equipment</a></li>
                                <li><a class="dropdown-item" href="{{ route('services') }}#poolmedic"><i class="bi bi-chevron-right text-primary me-2"></i>Reno Pool Medic</a></li>
                                <li><a class="dropdown-item" href="{{ route('services') }}#factory"><i class="bi bi-chevron-right text-primary me-2"></i>Factory Trained Techs</a></li>
                            </ul>
                        </li>

                        <li class="nav-item"><a class="nav-link nav-pill-{{ Route::is('specialization') ? 'btn' : 'link' }}" href="{{ route('specialization') }}">Specialization</a></li>
                        <li class="nav-item"><a class="nav-link nav-pill-{{ Route::is('news') ? 'btn' : 'link' }}" href="{{ route('news') }}">News</a></li>
                        <li class="nav-item"><a class="nav-link nav-pill-{{ Route::is('classes') ? 'btn' : 'link' }}" href="{{ route('classes') }}">Classes</a></li>
                        <li class="nav-item"><a class="nav-link nav-pill-{{ Route::is('shop') ? 'btn' : 'link' }}" href="{{ route('shop') }}">Shop</a></li> 
                    </ul>
                    <div class="d-flex align-items-center gap-2 ms-xl-2 flex-wrap">
                        @auth
                            <div x-data="{ open: false }" class="relative inline-block text-left" @click.outside="open = false">
                                <!-- Dropdown Toggle Button -->
                                <button @click="open = !open" type="button" class="flex items-center gap-2 px-3 py-2 rounded-xl border border-gray-200 hover:border-gray-300 bg-white hover:bg-gray-50 transition focus:outline-none shadow-sm">
                                    <div class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4 text-gray-500 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.068l3.71-3.838a.75.75 0 111.08 1.04l-4.25 4.399a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                                    </svg>
                                </button>

                                <!-- Dropdown Menu -->
                                <div x-show="open"
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                    x-transition:leave="transition ease-in duration-100"
                                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                    x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                                    style="display: none;"
                                    class="absolute right-0 z-50 mt-2 w-60 origin-top-right rounded-2xl border border-gray-200 bg-white shadow-xl overflow-hidden">
                                    
                                    <!-- User Info Header -->
                                    <div class="px-4 py-3 bg-gradient-to-br from-indigo-50 to-white border-b border-gray-100">
                                        <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                        <div class="mt-2 inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                                            {{ ucfirst(Auth::user()->role) }}
                                        </div>
                                    </div>

                                    <!-- Navigation Links -->
                                    <div class="py-1">
                                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                            </svg>
                                            My Dashboard
                                        </a>
                                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            My Profile
                                        </a>
                                    </div>

                                    @if(Session::has('cart'))
                                    <div>
                                        <a href="{{ route('cart') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12v2m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                            </svg>
                                            Cart
                                        </a>
                                    </div>
                                    @endif

                                    <!-- Logout Form -->
                                    <div class="border-t border-gray-100 py-1">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                                </svg>
                                                Log Out
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary-custom {{ Route::is('login') ? 'active' : '' }}">Get Started</a>
                        @endauth
                    </div>
                </div>
            </nav>
        </div>
    </header>