<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="utf-8" />
        <title>Daftar Akun - Eventify</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <link rel="icon" type="image/svg+xml" href="{{ asset('admin/assets/images/favicon.svg') }}">

        <link href="{{ asset('admin/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('admin/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('admin/assets/css/theme.min.css') }}" rel="stylesheet" type="text/css" />
    </head>

    <body>

        <div class="bg-primary">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex align-items-center min-vh-100">
                            <div class="w-100 d-block bg-white shadow-lg rounded my-5">
                                <div class="row">
                                    <div class="col-lg-5 d-none d-lg-block bg-register rounded-left"></div>
                                    <div class="col-lg-7">
                                        <div class="p-5">
                                            <div class="text-center mb-4">
                                                <a href="{{ route('home') }}" class="d-block">
                                                    <span class="font-weight-bold font-size-24 text-dark">EVENT<span style="color: #ff3e6c;">IFY</span></span>
                                                </a>
                                            </div>
                                            <h1 class="h5 mb-1">Buat Akun Peserta Baru</h1>
                                            <p class="text-muted mb-4">Daftar gratis untuk memesan tiket berbagai event menarik di Eventify.</p>

                                            <form class="user" action="{{ route('register.post') }}" method="POST">
                                                @csrf
                                                <div class="form-group">
                                                    <input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-user @error('name') is-invalid @enderror" placeholder="Nama Lengkap" required>
                                                    @error('name')
                                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="form-group">
                                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-user @error('email') is-invalid @enderror" placeholder="Alamat Email" required>
                                                    @error('email')
                                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="form-group row">
                                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                                        <input type="password" name="password" class="form-control form-control-user @error('password') is-invalid @enderror" placeholder="Password (Min. 6 huruf & angka)" required>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <input type="password" name="password_confirmation" class="form-control form-control-user" placeholder="Ulangi Password" required>
                                                    </div>
                                                    @error('password')
                                                        <div class="col-12">
                                                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                        </div>
                                                    @enderror
                                                </div>
                                                <button type="submit" class="btn btn-success btn-block"> Daftar Akun </button>
                                            </form>

                                            <div class="row mt-4">
                                                <div class="col-12 text-center">
                                                    <p class="text-muted mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="text-primary font-weight-medium ml-1"><b>Masuk di Sini</b></a></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="{{ asset('admin/assets/js/jquery.min.js') }}"></script>
        <script src="{{ asset('admin/assets/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('admin/assets/js/metismenu.min.js') }}"></script>
        <script src="{{ asset('admin/assets/js/waves.js') }}"></script>
        <script src="{{ asset('admin/assets/js/simplebar.min.js') }}"></script>
        <script src="{{ asset('admin/assets/js/theme.js') }}"></script>

    </body>

</html>