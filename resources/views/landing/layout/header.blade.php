<header id="home" class="header-area">            
    <div id="header-sticky" class="menu-area">
        <div class="container">
            <div class="second-menu">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-3">
                        <div class="logo">
                            <a href="{{ url('/') }}"><h3 class="text-white font-weight-bold mb-0" style="letter-spacing: 1px;">EVENT<span style="color: #ff3e6c;">IFY</span></h3></a>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-9">
                        <div class="responsive"><i class="icon dripicons-align-right"></i></div>
                        <div class="main-menu text-right text-xl-center">
                            <nav id="mobile-menu">
                                <ul>
                                    <li class="active has-sub"><a href="{{ url('/') }}">Home</a></li>
                                    <li class="has-sub"><a href="{{ url('/') }}#about">Tentang</a></li>
                                    <li class="has-sub"><a href="{{ route('event.index') }}">Daftar Event</a></li>
                                    @auth
                                        <li class="has-sub">
                                            <a href="#">{{ Auth::user()->name }} +</a>
                                            <ul>
                                                @if (Auth::user()->role === 'admin')
                                                    <li><a href="{{ route('admin.index') }}">Dashboard Admin</a></li>
                                                @endif
                                                <li><a href="{{ route('my.tickets') }}">Tiket Saya</a></li>
                                                <li>
                                                    <a href="#" onclick="event.preventDefault(); document.getElementById('landing-logout-form').submit();">Log Out</a>
                                                </li>
                                            </ul>
                                        </li>
                                    @endauth
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="col-xl-3 text-right d-none d-xl-block">
                        <div class="header-btn second-header-btn">
                            @guest
                                <a href="{{ route('login') }}" class="btn"><i class="far fa-user"></i> Masuk / Daftar</a>
                            @else
                                @if (Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.index') }}" class="btn">Panel Admin</a>
                                @else
                                    <a href="{{ route('event.index') }}" class="btn"><i class="far fa-ticket-alt"></i> Cari Event</a>
                                @endif
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <form id="landing-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</header>
