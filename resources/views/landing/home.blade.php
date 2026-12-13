@extends('landing.layout.app')

@section('content')

    <!-- slider-area -->
    <section id="parallax" class="slider-area slider-bg slider-bg4 d-flex align-items-center justify-content-center fix" style="background-image:url({{ asset('landing/img/header1_bg_img.jpg?v=2') }}); min-height: 100vh !important;">
        <div class="slider-shape ss-one layer" data-depth="0.10"><img src="{{ asset('landing/img/shape/slider_shape01.png') }}" alt="shape"></div>
        <div class="slider-shape ss-two layer" data-depth="0.30"><img src="{{ asset('landing/img/shape/slider_shape02.png') }}" alt="shape"></div>
        <div class="slider-shape ss-three layer" data-depth="0.40"><img src="{{ asset('landing/img/shape/slider_shape03.png') }}" alt="shape"></div>
        <div class="slider-shape ss-four layer" data-depth="0.60"><img src="{{ asset('landing/img/shape/slider_shape04.png') }}" alt="shape"></div>
        <div class="slider-shape ss-five layer" data-depth="0.20"><img src="{{ asset('landing/img/shape/slider_shape05.png') }}" alt="shape"></div>
        <div class="slider-shape ss-six layer" data-depth="0.15"><img src="{{ asset('landing/img/shape/slider_shape06.png') }}" alt="shape"></div>
        <div class="slider-active">
            <div class="single-slider">
                <div class="container">
                    <div class="row">
                        <div class="col-8">
                            <div class="slider-content second-slider-content">
                                <ul data-animation="fadeInUp animated" data-delay=".2s">
                                    <li><i class="fas fa-map-marker-alt"></i> {{ $featuredEvent->location ?? 'Grand Ballroom & Convention Hall' }}</li>
                                    <li><i class="far fa-clock"></i> {{ $featuredEvent ? \Carbon\Carbon::parse($featuredEvent->event_date)->translatedFormat('d F Y') . ' | ' . substr($featuredEvent->event_time, 0, 5) . ' WIB' : '31 Desember 2026' }}</li>
                                </ul>
                                <h2 data-animation="fadeInUp animated" data-delay=".4s" style="font-size: 66px; line-height: 1.15;">{{ $featuredEvent->title ?? 'National Tech Summit 2026' }}</h2>
                                <div countdown class="conterdown wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s" data-date="{{ $featuredEvent ? \Carbon\Carbon::parse($featuredEvent->event_date)->format('M d Y') . ' ' . $featuredEvent->event_time : 'Dec 31 2026 23:59:59' }}">
                                    <div class="timer">
                                        <div class="timer-outer bdr1">
                                            <span class="days" data-days>0</span>
                                            <div class="smalltext">Days</div>
                                            <div class="value-bar"></div>
                                        </div>
                                        <div class="timer-outer bdr2">
                                            <span class="hours" data-hours>0</span>
                                            <div class="smalltext">Hours</div>
                                        </div>
                                        <div class="timer-outer bdr3">
                                            <span class="minutes" data-minutes>0</span>
                                            <div class="smalltext">Minutes</div>
                                        </div>
                                        <div class="timer-outer bdr4">
                                            <span class="seconds" data-seconds>0</span>
                                            <div class="smalltext">Seconds</div>
                                        </div>
                                        <p id="time-up"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- slider-area-end -->

    <!-- about-area -->
    <section id="about" class="about-area about-p pt-120 pb-120 p-relative">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="feature-box wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                        <div class="crl mb-30">
                            <img src="{{ asset('landing/img/icon_1.png') }}" alt="icon">
                            <span>1</span>
                        </div>
                        <h4>Relasi Baru</h4>
                    </div>
                    <div class="feature-box wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                        <div class="crl mb-30">
                            <img src="{{ asset('landing/img/icon_2.png') }}" alt="icon">
                            <span>2</span>
                        </div>
                        <h4>Pemateri Ahli</h4>
                    </div>
                    <div class="feature-box wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                        <div class="crl mb-30">
                            <img src="{{ asset('landing/img/icon_3.png') }}" alt="icon">
                            <span>3</span>
                        </div>
                        <h4>E-Sertifikat</h4>
                    </div>
                    <div class="feature-box wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                        <div class="crl mb-30">
                            <img src="{{ asset('landing/img/icon_4.png') }}" alt="icon">
                            <span>4</span>
                        </div>
                        <h4>Ilmu Praktis</h4>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content s-about-content pl-30">
                        <div class="about-title second-atitle">
                            <div class="text-outline wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                                <span>Event</span>
                            </div>
                            <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".3s">Tentang Eventify</span>
                            <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".4s">Kenapa Mengikuti Event di Eventify?</h2>
                            <h5 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".5s"><span></span>Tingkatkan wawasan dan kompetensi digitalmu</h5>
                        </div>
                        <div class="wow fadeInDown animated" data-animation="fadeInUp animated" data-delay=".2s">
                            <p>Eventify merupakan platform pusat informasi dan pendaftaran berbagai acara seminar, workshop, kompetisi, hingga bootcamp teknologi terbaik untuk mahasiswa dan umum.</p>
                            <p>Temukan jadwal kegiatan terbaru, pilih topik sesuai minatmu, dan dapatkan tiket resmi secara praktis, cepat, serta terintegrasi langsung secara online.</p>
                            <a href="#pricing" class="btn mt-20"><i class="far fa-ticket-alt"></i> Jelajahi Event</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about-area-end -->

    <!-- counter-area -->
    <div class="counter-area pt-120 pb-120" style="background-image:url({{ asset('landing/img/counter_bg.jpg') }});background-size: cover;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-6">
                    <div class="about-title second-atitle">
                        <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">Platform Event Terpadu</span>
                        <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">Temukan & Daftar Acara Terbaikmu.</h2>
                        <h5 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">Pendaftaran praktis dengan tiket resmi digital</h5>
                    </div>
                    <ul class="wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                        <li>
                            <img src="{{ asset('landing/img/calendar.png') }}" alt="img">
                            <span>Jadwal acara selalu diperbarui secara real-time lengkap dengan informasi lokasi, waktu pelaksanaan, dan sisa kuota peserta.</span>
                        </li>
                        <li>
                            <img src="{{ asset('landing/img/comments.png') }}" alt="img">
                            <span>Tersedia berbagai pilihan kategori kegiatan mulai dari event gratis hingga kelas workshop intensif bersertifikat.</span>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6 col-sm-6">
                    <div class="single-counter text-center mb-30 cr1">
                        <div class="counter p-relative">
                            <span class="count">{{ $totalEvents }}</span>
                            <small>+</small>
                        </div>
                        <p>Event Aktif</p>
                    </div>
                    <div class="single-counter text-center mb-30 cr2">
                        <div class="counter p-relative">
                            <span class="count">{{ $categories->count() }}</span>
                            <small>+</small>
                        </div>
                        <p>Kategori Topik</p>
                    </div>
                    <div class="single-counter text-center mb-30 cr3">
                        <div class="counter p-relative">
                            <span class="count">{{ $totalQuota }}</span>
                            <small>+</small>
                        </div>
                        <p>Kuota Kursi</p>
                    </div>
                    <div class="cr4"></div>
                    <div class="cr5"></div>
                    <div class="cr6"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- counter-area-end -->

    <!-- events-catalog-area -->
    <section id="pricing" class="shop-area pt-120 pb-90 p-relative wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
        <div class="section-t team-t paroller" data-paroller-factor="0.15" data-paroller-factor-lg="0.15" data-paroller-factor-md="0.15" data-paroller-factor-sm="0.15" data-paroller-type="foreground" data-paroller-direction="horizontal"><h2>Events</h2></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8">
                    <div class="section-title text-center mb-50">
                        <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">Daftar Acara</span>
                        <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".4s">Jelajahi Event Terbaru</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse ($events as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="product mb-40">
                            <div class="product__img">
                                <a href="{{ route('landing.event.show', $item->id) }}">
                                    <img src="{{ asset('storage/eventposter/' . $item->poster) }}" onerror="this.onerror=null;this.src='{{ asset('landing/img/placeholder_event.jpg') }}';" alt="{{ $item->title }}" style="width: 100%; height: 420px; object-fit: cover; border-radius: 6px;">
                                </a>
                                <div class="product-action text-center">
                                    <a href="{{ route('landing.event.show', $item->id) }}">Lihat Detail</a>
                                </div>
                            </div>
                            <div class="product__content text-center pt-30">
                                <span class="pro-cat">
                                    <a href="{{ route('event.index', ['category_id' => $item->category_id]) }}">{{ $item->category->name ?? 'Event' }}</a>
                                </span>
                                <h4 class="pro-title">
                                    <a href="{{ route('landing.event.show', $item->id) }}">{{ $item->title }}</a>
                                </h4>
                                <div class="price">
                                    <span>{{ $item->price == 0 ? 'GRATIS' : 'Rp ' . number_format($item->price, 0, ',', '.') }}</span>
                                    <span>| {{ \Carbon\Carbon::parse($item->event_date)->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>Belum ada event aktif pada kategori ini.</p>
                    </div>
                @endforelse
            </div>

            <div class="row">
                <div class="col-12 text-center mt-20">
                    <a href="{{ route('event.index') }}" class="btn"><i class="far fa-ticket-alt"></i> Lihat Semua Event</a>
                </div>
            </div>
        </div>
    </section>
    <!-- events-catalog-area-end -->

@endsection
