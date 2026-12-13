<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!-- LOGO -->
        <div class="navbar-brand-box">
            <a href="{{ url('/admin') }}" class="logo">
                <span>
                    <span class="font-weight-bold font-size-20 text-dark" style="letter-spacing: 1px;">EVENT<span style="color: #ff3e6c;">IFY</span></span>
                </span>
                <i>
                    <span class="font-weight-bold font-size-18" style="color: #ff3e6c;">E</span>
                </i>
            </a>
        </div>

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Utama</li>

                <li>
                    <a href="{{ url('/admin') }}"><i class="feather-home"></i><span>Dashboard</span></a>
                </li>

                <li class="menu-title">Manajemen Event</li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow"><i class="feather-calendar"></i><span>Kelola Event</span></a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('admin.event') }}">Daftar Event</a></li>
                        <li><a href="{{ route('admin-events.create') }}">Tambah Event</a></li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('admin.category') }}"><i class="feather-tag"></i><span>Kategori Event</span></a>
                </li>

                <li>
                    <a href="{{ route('admin.participant') }}"><i class="feather-users"></i><span>Data Peserta</span></a>
                </li>

                <li class="menu-title">Situs Publik</li>

                <li>
                    <a href="{{ url('/') }}" target="_blank"><i class="feather-globe"></i><span>Lihat Landing Page</span></a>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
