<!DOCTYPE html>
<html lang="id">
<head>
    @extends('admin.layout.head')
</head>
<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <!-- Sidebar Menu Samping -->
        @extends('admin.layout.sidebar')

        <!-- Area Konten Utama Kanan -->
        <div class="main-content">

            <!-- Topbar Header Atas -->
            @extends('admin.layout.header')

            <!-- Halaman Bodi Dinamis -->
            <div class="page-content">
                @yield('content')
            </div>
            <!-- End Page-content -->

            <!-- Footer Bawah -->
            @extends('admin.layout.footer')

        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Overlay untuk Mobile -->
    <div class="menu-overlay"></div>

    <!-- Javascript Scripts -->
    @extends('admin.layout.script')

</body>
</html>
