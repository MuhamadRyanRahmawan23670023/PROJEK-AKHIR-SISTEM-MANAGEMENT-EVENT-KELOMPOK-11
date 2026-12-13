@extends('admin.layout.app')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18 font-weight-bold">DATA PESERTA</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Data Peserta</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="table-responsive">
                        <table id="basic-datatable" class="table table-striped table-bordered" style="width: 100%;">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 50px;" class="text-center">NO</th>
                                    <th>KODE TIKET</th>
                                    <th>PESERTA</th>
                                    <th>EVENT</th>
                                    <th>TIKET & HARGA</th>
                                    <th>STATUS</th>
                                    <th style="width: 100px;" class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($participants as $item)
                                    <tr>
                                        <td class="align-middle text-center font-weight-bold">{{ $loop->iteration }}</td>
                                        <td class="align-middle font-weight-bold text-dark">{{ $item->ticket_code }}</td>
                                        <td class="align-middle">
                                            <span class="font-weight-bold text-dark">{{ $item->user->name ?? '-' }}</span><br>
                                            <small class="text-muted">{{ $item->user->email ?? '-' }} | {{ $item->phone }}</small>
                                        </td>
                                        <td class="align-middle">{{ $item->event->title ?? '-' }}</td>
                                        <td class="align-middle">
                                            <span class="badge badge-soft-info">{{ $item->ticket_type }}</span><br>
                                            <small class="font-weight-bold text-success">
                                                {{ $item->amount == 0 ? 'Gratis' : 'Rp ' . number_format($item->amount, 0, ',', '.') }}
                                            </small>
                                        </td>
                                        <td class="align-middle">
                                            @if ($item->event && $item->event->event_date < now()->toDateString())
                                                @if ($item->status == 'paid')
                                                    <span class="badge badge-secondary px-2 py-1">Selesai</span>
                                                @else
                                                    <span class="badge badge-danger px-2 py-1">Kadaluarsa</span>
                                                @endif
                                            @elseif ($item->status == 'paid')
                                                <span class="badge badge-success px-2 py-1">Lunas</span>
                                            @else
                                                <span class="badge badge-warning px-2 py-1">Pending</span>
                                            @endif
                                        </td>
                                        <td class="align-middle text-center">
                                            <form action="{{ route('admin.participant.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $item->id }})">HAPUS</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="alert alert-danger mb-0">Belum ada peserta yang mendaftar</div>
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
        @endif
    });
</script>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: "Apakah anda yakin??",
            text: "Data peserta yang dihapus tidak bisa diakses kembali",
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
