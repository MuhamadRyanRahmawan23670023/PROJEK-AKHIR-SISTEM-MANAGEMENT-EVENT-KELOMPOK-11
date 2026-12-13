@extends('admin.layout.app')

@section('content')

                <div class="container-fluid">
                                        <div class="row">
                        <div class="col-lg-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="text-uppercase font-size-12 text-muted mb-3">Total Event</h6>
                                            <span class="h3 mb-0"> {{ $totalEvents }} Event </span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge badge-soft-primary"><i class="feather-calendar"></i></span>
                                        </div>
                                    </div> <!-- end row -->

                                    <div id="sparkline1" class="mt-3" style="pointer-events: none;"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->
                        
                        <div class="col-lg-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="text-uppercase font-size-12 text-muted mb-3">Kategori Event</h6>
                                            <span class="h3 mb-0"> {{ $totalCategories }} Kategori </span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge badge-soft-info"><i class="feather-tag"></i></span>
                                        </div>
                                    </div> <!-- end row -->

                                    <div id="sparkline2" class="mt-3" style="pointer-events: none;"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-lg-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="text-uppercase font-size-12 text-muted mb-3">Event Aktif</h6>
                                            <span class="h3 mb-0"> {{ $activeEvents }} Aktif </span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge badge-soft-success"><i class="feather-check-circle"></i></span>
                                        </div>
                                    </div> <!-- end row -->

                                    <div id="sparkline3" class="mt-3" style="pointer-events: none;"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-lg-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="text-uppercase font-size-12 text-muted mb-3">Total Kuota Tiket</h6>
                                            <span class="h3 mb-0"> {{ number_format($totalQuota, 0, ',', '.') }} Kursi </span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge badge-soft-warning"><i class="feather-users"></i></span>
                                        </div>
                                    </div> <!-- end row -->

                                    <div id="sparkline4" class="mt-3" style="pointer-events: none;"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->
                    </div>
                    <!-- end row-->
                                        <div class="row">
                        <div class="col-xl-4 col-lg-5">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Distribusi Kategori</h4>
                                    <p class="card-subtitle mb-4">Statistik perbandingan kategori acara</p>

                                    <div id="event-donut-chart" class="morris-chart"></div>
                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col-->

                        <div class="col-xl-8 col-lg-7">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Kapasitas Kuota Event Terbaru</h4>
                                    <p class="card-subtitle mb-4">Perbandingan total kuota kursi (Reguler & VIP) pada 5 event terbaru</p>

                                    <div id="event-bar-chart" class="morris-chart"></div>
                                </div>
                            </div>
                        </div> <!-- end col-->
                    </div>
                    <!-- end row-->

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Event Terbaru</h4>
                                    <p class="card-subtitle mb-4">Daftar event terbaru yang dipublikasikan</p>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-centered table-striped table-nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Nama Event</th>
                                                    <th>Kategori & Tipe</th>
                                                    <th>Lokasi</th>
                                                    <th>Harga Tiket</th>
                                                    <th>Jadwal Acara</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($latestEvents as $item)
                                                <tr>
                                                    <td class="table-user">
                                                        <img src="{{ asset('storage/eventposter/' . $item->poster) }}" onerror="this.onerror=null;this.src='{{ asset('landing/img/placeholder_event.jpg') }}';" alt="table-user" class="mr-2 avatar-xs rounded-circle" style="object-fit: cover;">
                                                        <a href="{{ route('admin-events.show', $item->id) }}" class="text-body font-weight-semibold">{{ $item->title }}</a>
                                                    </td>
                                                    <td>{{ $item->category->name ?? 'Umum' }} ({{ $item->event_type ?? 'Offline' }})</td>
                                                    <td>{{ $item->location }}</td>
                                                    <td>
                                                        {{ $item->price == 0 ? 'Gratis' : 'Rp ' . number_format($item->price, 0, ',', '.') }}
                                                        @if ($item->vip_price !== null)
                                                            / VIP Rp {{ number_format($item->vip_price, 0, ',', '.') }}
                                                        @endif
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($item->event_date)->translatedFormat('d M Y') }} ({{ substr($item->event_time, 0, 5) }} - {{ $item->end_time ? substr($item->end_time, 0, 5) : 'Selesai' }})</td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="5" class="text-center">Data masih kosong</td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                </div> <!-- end card-body-->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    </div>
                    <!-- end row-->
                </div> <!-- container-fluid -->

<script>
    window.addEventListener('load', function() {
        if ($("#event-donut-chart").length) {
            Morris.Donut({
                element: 'event-donut-chart',
                resize: true,
                colors: ['#2e7ce4', '#00c2b2', '#df3554', '#f1bf43'],
                data: [
                    @foreach ($categoriesChart as $cat)
                        { label: "{{ $cat->name }}", value: {{ $cat->events_count }} },
                    @endforeach
                ]
            });
        }

        if ($("#event-bar-chart").length) {
            Morris.Bar({
                element: 'event-bar-chart',
                barColors: ['#2e7ce4'],
                data: [
                    @forelse ($latestEvents as $ev)
                        { y: "{{ \Illuminate\Support\Str::limit($ev->title, 15) }}", a: {{ $ev->quota + ($ev->vip_quota ?? 0) }} },
                    @empty
                        { y: "Belum Ada Event", a: 0 }
                    @endforelse
                ],
                xkey: 'y',
                ykeys: ['a'],
                hideHover: 'auto',
                gridLineColor: '#eef0f2',
                resize: true,
                barSizeRatio: 0.4,
                labels: ['Kuota Kursi']
            });
        }
    });
</script>
@endsection