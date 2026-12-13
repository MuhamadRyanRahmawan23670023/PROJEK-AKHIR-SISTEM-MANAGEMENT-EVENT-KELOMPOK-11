            <header id="page-topbar">
                <div class="navbar-header">
                    <div class="d-flex align-items-center">
                        <button type="button" class="btn btn-sm mr-2 d-lg-none header-item" id="vertical-menu-btn">
                            <i class="fa fa-fw fa-bars"></i>
                        </button>

                        <div class="header-breadcumb">
                            <h6 class="header-pretitle d-none d-md-block">Panel <i class="dripicons-arrow-thin-right"></i> Manajemen Event</h6>
                            <h2 class="header-title">Dashboard Admin</h2>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">

                        <div class="dropdown d-inline-block ml-2">
                            <button type="button" class="btn header-item" id="page-header-user-dropdown"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="rounded-circle header-profile-user" src="{{ asset('admin/assets/images/users/avatar-1.jpg') }}"
                                    alt="Header Avatar">
                                <span class="d-none d-sm-inline-block ml-1">{{ Auth::user()->name ?? 'Administrator' }}</span>
                                <i class="mdi mdi-chevron-down d-none d-sm-inline-block"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ route('home') }}">
                                    <span>Lihat Landing Page</span>
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between text-danger">
                                        <span>Log Out</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </header>
