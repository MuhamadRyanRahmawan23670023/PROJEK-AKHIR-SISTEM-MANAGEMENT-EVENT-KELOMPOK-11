@extends('landing.layout.app')

@section('content')

    <!-- breadcrumb-area -->
    <section id="parallax" class="slider-area breadcrumb-area d-flex align-items-center justify-content-center fix" style="background-image:url({{ asset('landing/img/innerpage_bg_img.jpg') }})">
        <div class="slider-shape ss-one layer" data-depth="0.10"><img src="{{ asset('landing/img/doddle_6.png') }}" alt="shape"></div>
        <div class="slider-shape ss-three layer" data-depth="0.40"><img src="{{ asset('landing/img/doddle_9.png') }}" alt="shape"></div>
        <div class="slider-shape ss-four layer" data-depth="0.60"><img src="{{ asset('landing/img/doddle_7.png') }}" alt="shape"></div>
        <div class="container">
            <div class="row">
                <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2">
                    <div class="breadcrumb-wrap text-center">
                        <div class="breadcrumb-title mb-30">
                            <h2>Detail Event</h2>
                        </div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $event->category->name ?? 'Event' }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb-area-end -->

    <!-- shop-banner-area start -->
    <section class="shop-banner-area pt-120 pb-90 wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
        <div class="container">
            <div class="row">
                <div class="col-xl-7">
                    <div class="product-details-img mb-30">
                        <div class="product-large-img">
                            <img src="{{ asset('storage/eventposter/' . $event->poster) }}" onerror="this.onerror=null;this.src='{{ asset('landing/img/placeholder_event.jpg') }}';" alt="{{ $event->title }}" style="width: 100%; max-height: 550px; object-fit: cover; border-radius: 8px;">
                        </div>
                    </div>
                </div>
                <div class="col-xl-5">
                    <div class="product-details mb-30">
                        <div class="product-details-title">
                            <p>{{ strtoupper($event->event_type ?? 'OFFLINE') }} | <i class="fas fa-map-marker-alt"></i> {{ $event->location }}</p>
                            <h1>{{ $event->title }}</h1>
                            <div class="price details-price pb-30 mb-20">
                                <span>Reguler: {{ $event->price == 0 ? 'GRATIS' : 'Rp ' . number_format($event->price, 0, ',', '.') }}</span>
                                @if ($event->vip_price)
                                    <span>| VIP: Rp {{ number_format($event->vip_price, 0, ',', '.') }}</span>
                                @endif
                            </div>
                        </div>
                        <p>{{ \Illuminate\Support\Str::limit($event->description, 180) }}</p>
                        <div class="product-cat mt-30 mb-20">
                            <span>Penyelenggara: </span>
                            <a href="#">{{ $event->organizer ?? 'Eventify Organizer' }}</a>
                        </div>
                        <div class="product-cat mb-20">
                            <span>Kategori: </span>
                            <a href="{{ route('event.index', ['category_id' => $event->category_id]) }}">{{ $event->category->name ?? 'Event' }}</a>
                        </div>
                        <div class="product-cat mb-20">
                            <span>Jadwal: </span>
                            <a href="#">{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }} ({{ substr($event->event_time, 0, 5) }} - {{ $event->end_time ? substr($event->end_time, 0, 5) : 'Selesai' }} WIB)</a>
                        </div>
                        <div class="product-cat mb-30">
                            <span>Kuota Tersedia: </span>
                            <a href="#">
                                Reguler {{ $event->quota }} Kursi
                                @if ($event->vip_quota)
                                    | VIP {{ $event->vip_quota }} Kursi
                                @endif
                            </a>
                        </div>
                        <div class="product-details-action mt-30">
                            @if (session('error'))
                                <div class="alert alert-danger mb-3">{{ session('error') }}</div>
                            @endif

                            @guest
                                <a href="{{ route('login') }}" class="btn mr-2">Masuk untuk Pesan Tiket</a>
                                <a href="{{ route('event.index') }}" class="btn btn-black">Kembali</a>
                            @else
                                @if ($event->status == 'active' && $event->event_date >= now()->toDateString())
                                    <form action="{{ route('event.register', $event->id) }}" method="POST">
                                        @csrf
                                        <div class="form-group mb-3">
                                            <label class="font-weight-bold">Pilih Jenis Tiket</label>
                                            <select name="ticket_type" class="form-control" required>
                                                <option value="Reguler">
                                                    Reguler - {{ $event->price == 0 ? 'GRATIS' : 'Rp ' . number_format($event->price, 0, ',', '.') }} (Sisa {{ $event->quota }} Kursi)
                                                </option>
                                                @if ($event->vip_price !== null && $event->vip_quota > 0)
                                                    <option value="VIP">
                                                        VIP - Rp {{ number_format($event->vip_price, 0, ',', '.') }} (Sisa {{ $event->vip_quota }} Kursi)
                                                    </option>
                                                @endif
                                            </select>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="font-weight-bold">Nomor WhatsApp / HP</label>
                                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Contoh: 081234567890" required>
                                            @error('phone')
                                                <div class="text-danger mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <button type="submit" class="btn mr-2">Pesan / Daftar Tiket</button>
                                        <a href="{{ route('event.index') }}" class="btn btn-black">Kembali</a>
                                    </form>
                                @else
                                    <div class="alert alert-warning mb-3">Pendaftaran untuk event ini sudah ditutup.</div>
                                    <a href="{{ route('event.index') }}" class="btn btn-black">Kembali</a>
                                @endif
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- shop-banner-area end -->

    <!-- product-desc-area start -->
    <section class="product-desc-area pb-80">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bakix-details-tab">
                        <ul class="nav text-center justify-content-center pb-30 mb-50" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="desc-tab" data-toggle="tab" href="#id-desc" role="tab" aria-controls="home" aria-selected="true">Deskripsi Acara</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="id-add-in" data-toggle="tab" href="#id-add" role="tab" aria-controls="profile" aria-selected="false">Rincian Informasi</a>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="id-desc" role="tabpanel" aria-labelledby="desc-tab">
                            <div class="event-text mb-40">
                                <p>{!! nl2br(e($event->description)) !!}</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="id-add" role="tabpanel" aria-labelledby="id-add-in">
                            <div class="additional-info">
                                <div class="table-responsive">
                                    <h4>Informasi Lengkap Event</h4>
                                    <table class="table">
                                        <tbody>
                                            <tr>
                                                <th>Penyelenggara / Pemateri</th>
                                                <td>{{ $event->organizer ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Tipe Pelaksanaan</th>
                                                <td>{{ $event->event_type ?? 'Offline' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Kategori</th>
                                                <td>{{ $event->category->name ?? 'Event' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Tanggal & Waktu</th>
                                                <td>{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }} | {{ substr($event->event_time, 0, 5) }} - {{ $event->end_time ? substr($event->end_time, 0, 5) : 'Selesai' }} WIB</td>
                                            </tr>
                                            <tr>
                                                <th>Lokasi / Platform</th>
                                                <td>{{ $event->location }}</td>
                                            </tr>
                                            <tr>
                                                <th>Tiket Reguler</th>
                                                <td>{{ $event->price == 0 ? 'GRATIS' : 'Rp ' . number_format($event->price, 0, ',', '.') }} (Kuota: {{ $event->quota }} Kursi)</td>
                                            </tr>
                                            @if ($event->vip_price !== null || $event->vip_quota !== null)
                                            <tr>
                                                <th>Tiket VIP</th>
                                                <td>Rp {{ number_format($event->vip_price ?? 0, 0, ',', '.') }} (Kuota: {{ $event->vip_quota ?? 0 }} Kursi)</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- product-desc-area end -->

@endsection