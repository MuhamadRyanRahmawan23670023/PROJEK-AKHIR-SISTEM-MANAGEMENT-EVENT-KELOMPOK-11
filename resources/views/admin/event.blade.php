@extends('admin.layout.app')

@section('content')
<div class="container-fluid">

    <!-- Judul Halaman & Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18 font-weight-bold">DATA EVENT</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Data Event</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Event -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    
                    <!-- Tombol Tambah Data -->
                    <div class="mb-3">
                        <a href="{{ route('admin-events.create') }}" class="btn btn-md btn-success">
                            <i class="feather-plus mr-1"></i> Tambah data
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table id="basic-datatable" class="table table-striped table-bordered" style="width: 100%;">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 50px;" class="text-center">NO</th>
                                    <th style="width: 110px;">POSTER</th>
                                    <th>NAMA EVENT</th>
                                    <th>KATEGORI</th>
                                    <th>TANGGAL</th>
                                    <th>HARGA</th>
                                    <th>KUOTA</th>
                                    <th>STATUS</th>
                                    <th style="width: 210px;" class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($events as $item)
                                    <tr>
                                        <td class="align-middle text-center font-weight-bold">{{ $loop->iteration }}</td>
                                        <td class="align-middle">
                                            <img src="{{ asset('storage/eventposter/' . $item->poster) }}" onerror="this.onerror=null;this.src='{{ asset('landing/img/placeholder_event.jpg') }}';" alt="Poster" class="rounded shadow-sm" style="width: 85px; height: 50px; object-fit: cover;">
                                        </td>
                                                                                <td class="align-middle">
                                            <span class="font-weight-bold text-dark font-size-14">{{ $item->title }}</span><br>
                                            <small class="text-muted"><i class="feather-map-pin text-danger"></i> {{ $item->location }}</small>
                                            @if ($item->organizer)
                                                <br><small class="text-muted"><i class="feather-user text-primary"></i> {{ $item->organizer }}</small>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge badge-soft-primary font-size-12">{{ $item->category->name ?? 'Umum' }}</span><br>
                                            <span class="badge badge-soft-info font-size-11 mt-1">{{ $item->event_type ?? 'Offline' }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="font-weight-bold">{{ \Carbon\Carbon::parse($item->event_date)->translatedFormat('d M Y') }}</span><br>
                                            <small class="text-muted">
                                                <i class="feather-clock"></i> {{ substr($item->event_time, 0, 5) }} - {{ $item->end_time ? substr($item->end_time, 0, 5) : 'Selesai' }} WIB
                                            </small>
                                        </td>
                                        <td class="align-middle">
                                            <span class="font-weight-bold text-success font-size-14">
                                                {{ $item->price == 0 ? 'Gratis' : 'Rp ' . number_format($item->price, 0, ',', '.') }}
                                            </span>
                                            @if ($item->vip_price !== null)
                                                <br><small class="font-weight-bold text-warning">VIP: Rp {{ number_format($item->vip_price, 0, ',', '.') }}</small>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <span class="font-weight-bold">{{ $item->quota }} Reguler</span>
                                            @if ($item->vip_quota !== null)
                                                <br><small class="font-weight-bold text-warning">{{ $item->vip_quota }} VIP</small>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            @if ($item->event_date < now()->toDateString())
                                                <span class="badge badge-secondary px-2 py-1">Selesai</span>
                                            @else
                                                <span class="badge {{ $item->status == 'active' ? 'badge-success' : 'badge-danger' }} px-2 py-1">{{ ucfirst($item->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="align-middle text-center text-nowrap">
                                            <form action="{{ route('admin-events.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}">
                                                <a href="{{ route('admin-events.show', $item->id) }}" class="btn btn-sm btn-dark">LIHAT</a>
                                                <a href="{{ route('admin-events.edit', $item->id) }}" class="btn btn-sm btn-warning">UBAH</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $item->id }})">HAPUS</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="alert alert-danger mb-0">Data Event masih kosong</div>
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
