@extends('admin.layout.app')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18 font-weight-bold">EDIT KATEGORI</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.category') }}">Kategori Event</a></li>
                        <li class="breadcrumb-item active">Edit Kategori</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title">Form Ubah Kategori</h4>
                    <p class="card-subtitle mb-4 text-muted">Perbarui nama kategori acara di bawah ini.</p>

                    <form action="{{ route('admin-categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">NAMA KATEGORI</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $category->name) }}" placeholder="Contoh: Kompetisi / Konser Musik / Bootcamp">
                            @error('name')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="feather-save mr-1"></i> SIMPAN PERUBAHAN
                            </button>
                            <a href="{{ route('admin.category') }}" class="btn btn-secondary">
                                <i class="feather-arrow-left mr-1"></i> KEMBALI
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection