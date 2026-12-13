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
                            <h2>Daftar Event</h2>
                        </div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Daftar Event</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb-area-end -->

    <!-- shop-area -->
    <section class="shop-area pt-120 pb-120 p-relative wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-6">
                    <h6 class="mt-20 mb-30">Menampilkan {{ $events->count() }} dari {{ $events->total() }} event</h6>
                </div>
                <div class="col-lg-6 col-sm-6 text-right">
                    <form action="{{ route('event.index') }}" method="GET">
                        <select name="category_id" class="orderby" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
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
                        <p>Belum ada event aktif.</p>
                    </div>
                @endforelse
            </div>

            @if ($events->hasPages())
            <div class="row">
                <div class="col-12">
                    <div class="pagination-wrap mt-50 text-center">
                        <nav>
                            <ul class="pagination">
                                <li class="page-item">
                                    <a href="{{ $events->withQueryString()->previousPageUrl() ?? '#' }}"><i class="fas fa-angle-double-left"></i></a>
                                </li>
                                @for ($i = 1; $i <= $events->lastPage(); $i++)
                                    <li class="page-item {{ $events->currentPage() == $i ? 'active' : '' }}">
                                        <a href="{{ $events->withQueryString()->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor
                                <li class="page-item">
                                    <a href="{{ $events->withQueryString()->nextPageUrl() ?? '#' }}"><i class="fas fa-angle-double-right"></i></a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>
    <!-- shop-area-end -->

@endsection