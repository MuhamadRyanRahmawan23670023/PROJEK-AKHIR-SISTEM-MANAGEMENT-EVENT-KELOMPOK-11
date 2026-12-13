@extends('admin.layout.app')

@section('content')
<div class="container-fluid">

    <!-- Judul Halaman & Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18 font-weight-bold">KATEGORI EVENT</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Kategori Event</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Kategori -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">

                    <!-- Tombol Tambah Data -->
                    <div class="mb-3">
                        <a href="{{ route('admin-categories.create') }}" class="btn btn-md btn-success">
                            <i class="feather-plus mr-1"></i> Tambah data
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table id="basic-datatable" class="table table-striped table-bordered" style="width: 100%;">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 60px;" class="text-center">NO</th>
                                    <th>NAMA KATEGORI</th>
                                    <th style="width: 180px;">JUMLAH EVENT</th>
                                    <th style="width: 180px;" class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $item)
                                    <tr>
                                        <td class="align-middle text-center font-weight-bold">{{ $loop->iteration }}</td>
                                        <td class="align-middle">
                                            <span class="font-weight-bold text-dark font-size-14">{{ $item->name }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge badge-soft-primary font-size-12">{{ $item->events_count }} Event</span>
                                        </td>
                                        <td class="align-middle text-center text-nowrap">
                                            <form action="{{ route('admin-categories.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}">
                                                <a href="{{ route('admin-categories.edit', $item->id) }}" class="btn btn-sm btn-warning">UBAH</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $item->id }})">HAPUS</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            <div class="alert alert-danger mb-0">Data Kategori masih kosong</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

<script>
    window.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
        Swal.fire({
            icon: "success",
            title: "BERHASIL",
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000,
        });
        @elseif(session('error'))
        Swal.fire({
            icon: "error",
            title: "GAGAL",
            text: "{{ session('error') }}",
            showConfirmButton: false,
            timer: 2000,
        });
        @endif
    });
</script>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: "Apakah anda yakin??",
            text: "Data yang dihapus tidak bisa diakses kembali",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'saya yakin',
            cancelButtonText: 'batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection