@extends('admin.layout.app')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18 font-weight-bold">DETAIL EVENT</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.event') }}">Data Event</a></li>
                        <li class="breadcrumb-item active">Detail Event</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center p-3">
                    <img src="{{ asset('storage/eventposter/' . $event->poster) }}" onerror="this.onerror=null;this.src='{{ asset('landing/img/placeholder_event.jpg') }}';" 
                         alt="{{ $event->title }}" 
                         class="img-fluid rounded shadow-sm mb-3" 
                         style="width: 100%; max-height: 400px; object-fit: cover;">
                    <div class="d-flex justify-content-center flex-wrap">
                        <span class="badge badge-primary px-3 py-2 mr-1 mb-1 font-size-13">{{ $event->category->name ?? 'Umum' }}</span>
                        <span class="badge badge-info px-3 py-2 mr-1 mb-1 font-size-13">{{ strtoupper($event->event_type ?? 'Offline') }}</span>
                        <span class="badge {{ $event->status == 'active' ? 'badge-success' : 'badge-danger' }} px-3 py-2 mb-1 font-size-13">{{ strtoupper($event->status) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h3 class="font-weight-bold text-dark mb-1">{{ $event->title }}</h3>
                    <p class="text-muted mb-3"><i class="feather-user mr-1"></i> Penyelenggara: <strong>{{ $event->organizer ?? '-' }}</strong></p>
                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-6 mb-2">
                            <span class="text-muted d-block"><i class="feather-calendar text-primary mr-1"></i> Tanggal Pelaksanaan:</span>
                            <strong>{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }}</strong>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <span class="text-muted d-block"><i class="feather-clock text-info mr-1"></i> Waktu Acara:</span>
                            <strong>
                                {{ substr($event->event_time, 0, 5) }} - {{ $event->end_time ? substr($event->end_time, 0, 5) : 'Selesai' }} WIB
                            </strong>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-6 mb-2">
                            <span class="text-muted d-block"><i class="feather-map-pin text-danger mr-1"></i> Lokasi ({{ $event->event_type ?? 'Offline' }}):</span>
                            <strong>{{ $event->location }}</strong>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <span class="text-muted d-block"><i class="feather-tag text-success mr-1"></i> Tiket Reguler:</span>
                            <strong class="text-success font-size-15">
                                {{ $event->price == 0 ? 'Gratis' : 'Rp ' . number_format($event->price, 0, ',', '.') }}
                            </strong>
                            <span class="text-muted">({{ $event->quota }} Kursi)</span>
                        </div>
                    </div>

                    @if ($event->vip_price !== null || $event->vip_quota !== null)
                    <div class="row mb-3">
                        <div class="col-sm-6 mb-2">
                            <span class="text-muted d-block"><i class="feather-award text-warning mr-1"></i> Tiket VIP:</span>
                            <strong class="text-warning font-size-15">
                                Rp {{ number_format($event->vip_price ?? 0, 0, ',', '.') }}
                            </strong>
                            <span class="text-muted">({{ $event->vip_quota ?? 0 }} Kursi)</span>
                        </div>
                    </div>
                    @endif

                    <div class="mb-4">
                        <h6 class="font-weight-bold text-muted">DESKRIPSI ACARA:</h6>
                        <div class="p-3 bg-light rounded">
                            {!! nl2br(e($event->description)) !!}
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('admin.event') }}" class="btn btn-secondary mr-2">
                            <i class="feather-arrow-left mr-1"></i> KEMBALI
                        </a>
                        <a href="{{ route('admin-events.edit', $event->id) }}" class="btn btn-warning">
                            <i class="feather-edit mr-1"></i> UBAH DATA
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection