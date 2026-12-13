<!doctype html>
<html class="no-js" lang="id">
<head>
    @extends('landing.layout.head')
</head>
<body>
    <!-- Header / Navbar -->
    @extends('landing.layout.header')

    <!-- Konten Utama Halaman -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @extends('landing.layout.footer')

    <!-- Javascript -->
    @extends('landing.layout.script')
</body>
</html>
