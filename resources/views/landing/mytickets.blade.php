@extends('landing.layout.app')

@section('content')

    <section id="parallax" class="slider-area breadcrumb-area d-flex align-items-center justify-content-center fix" style="background-image:url({{ asset('landing/img/innerpage_bg_img.jpg') }})">
        <div class="slider-shape ss-one layer" data-depth="0.10"><img src="{{ asset('landing/img/doddle_6.png') }}" alt="shape"></div>
        <div class="slider-shape ss-three layer" data-depth="0.40"><img src="{{ asset('landing/img/doddle_9.png') }}" alt="shape"></div>
        <div class="slider-shape ss-four layer" data-depth="0.60"><img src="{{ asset('landing/img/doddle_7.png') }}" alt="shape"></div>
        <div class="container">
            <div class="row">
                <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2">
                    <div class="breadcrumb-wrap text-center">
                        <div class="breadcrumb-title mb-30">
                            <h2>Tiket Saya</h2>
                        </div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Tiket Saya</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="shop-area pt-120 pb-120">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>NO</th>
                            <th>KODE TIKET</th>
                            <th>NAMA EVENT</th>
                            <th>JENIS TIKET</th>
                            <th>TOTAL BAYAR</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registrations as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $item->ticket_code }}</strong></td>
                                <td>
                                    <a href="{{ route('landing.event.show', $item->event_id) }}" class="font-weight-bold text-dark">
                                        {{ $item->event->title ?? '-' }}
                                    </a><br>
                                    <small class="text-muted">{{ $item->event ? \Carbon\Carbon::parse($item->event->event_date)->translatedFormat('d M Y') : '' }}</small>
                                </td>
                                <td><span class="badge badge-info">{{ $item->ticket_type }}</span></td>
                                <td>{{ $item->amount == 0 ? 'GRATIS' : 'Rp ' . number_format($item->amount, 0, ',', '.') }}</td>
                                <td>
                                    @if ($item->event && $item->event->event_date < now()->toDateString())
                                        @if ($item->status == 'paid')
                                            <span class="badge badge-secondary">SELESAI</span>
                                        @else
                                            <span class="badge badge-danger">KADALUARSA</span>
                                        @endif
                                    @elseif ($item->status == 'paid')
                                        <span class="badge badge-success">LUNAS / AKTIF</span>
                                    @else
                                        <span class="badge badge-warning mb-2 d-inline-block">MENUNGGU PEMBAYARAN</span>
                                        @if ($item->snap_token)
                                            <br>
                                            <button type="button" class="btn btn-sm" onclick="payNow('{{ $item->snap_token }}', {{ $item->id }})">
                                                Bayar Sekarang
                                            </button>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    Anda belum memesan tiket event apa pun. <a href="{{ route('event.index') }}" class="text-primary font-weight-bold">Cari Event Sekarang</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    <script>
        function payNow(snapToken, registrationId) {
            window.snap.pay(snapToken, {
                onSuccess: function(result) {
                    fetch('/my-tickets/' + registrationId + '/pay-success', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    }).then(() => {
                        window.location.reload();
                    });
                },
                onPending: function(result) {
                    window.location.reload();
                },
                onError: function(result) {
                    alert('Pembayaran gagal, silakan coba lagi.');
                }
            });
        }
    </script>

@endsection
