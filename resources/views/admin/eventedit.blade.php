@extends('admin.layout.app')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0 font-size-18 font-weight-bold">EDIT EVENT</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.event') }}">Data Event</a></li>
                        <li class="breadcrumb-item active">Edit Event</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title">Form Ubah Data Event</h4>
                    <p class="card-subtitle mb-4 text-muted">Perbarui informasi event di bawah ini. Kosongkan poster jika tidak ingin mengganti gambar.</p>

                    <form action="{{ route('admin-events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Upload Poster Event -->
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">POSTER EVENT</label>
                            <div class="mb-2">
                                <img src="{{ asset('storage/eventposter/' . $event->poster) }}" onerror="this.onerror=null;this.src='{{ asset('landing/img/placeholder_event.jpg') }}';" alt="Poster Lama" class="rounded shadow-sm" style="width: 140px; height: 85px; object-fit: cover;">
                            </div>
                            <input type="file" class="form-control @error('poster') is-invalid @enderror" name="poster">
                            <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah poster (JPG, JPEG, PNG maks 2MB).</small>
                            @error('poster')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Nama Event -->
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">NAMA EVENT</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $event->title) }}">
                                    @error('title')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Kategori Event -->
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">KATEGORI</label>
                                    <select class="form-control @error('category_id') is-invalid @enderror" name="category_id" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status Event -->
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">STATUS EVENT</label>
                                    <select class="form-control @error('status') is-invalid @enderror" name="status">
                                        <option value="active" {{ old('status', $event->status) == 'active' ? 'selected' : '' }}>Active (Dibuka)</option>
                                        <option value="closed" {{ old('status', $event->status) == 'closed' ? 'selected' : '' }}>Closed (Ditutup)</option>
                                    </select>
                                    @error('status')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Penyelenggara / Pemateri -->
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">PENYELENGGARA / PEMATERI</label>
                                    <input type="text" class="form-control @error('organizer') is-invalid @enderror" name="organizer" value="{{ old('organizer', $event->organizer) }}" placeholder="Contoh: HIMA Informatika / Dicoding">
                                    @error('organizer')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tipe Pelaksanaan -->
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">TIPE ACARA</label>
                                    <select class="form-control @error('event_type') is-invalid @enderror" name="event_type">
                                        <option value="Offline" {{ old('event_type', $event->event_type) == 'Offline' ? 'selected' : '' }}>Offline (Tatap Muka)</option>
                                        <option value="Online" {{ old('event_type', $event->event_type) == 'Online' ? 'selected' : '' }}>Online (Zoom / Meet)</option>
                                        <option value="Hybrid" {{ old('event_type', $event->event_type) == 'Hybrid' ? 'selected' : '' }}>Hybrid (Offline & Online)</option>
                                    </select>
                                    @error('event_type')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Lokasi Event -->
                            <div class="col-md-5">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">LOKASI / PLATFORM</label>
                                    <input type="text" class="form-control @error('location') is-invalid @enderror" name="location" value="{{ old('location', $event->location) }}">
                                    @error('location')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Tanggal Event -->
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">TANGGAL EVENT</label>
                                    <input type="date" class="form-control @error('event_date') is-invalid @enderror" name="event_date" value="{{ old('event_date', $event->event_date) }}">
                                    @error('event_date')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Jam Mulai -->
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">JAM MULAI</label>
                                    <input type="time" class="form-control @error('event_time') is-invalid @enderror" name="event_time" value="{{ old('event_time', substr($event->event_time, 0, 5)) }}">
                                    @error('event_time')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Jam Selesai -->
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">JAM SELESAI <small class="text-muted">(Opsional)</small></label>
                                    <input type="time" class="form-control @error('end_time') is-invalid @enderror" name="end_time" value="{{ old('end_time', $event->end_time ? substr($event->end_time, 0, 5) : '') }}">
                                    <small class="form-text text-muted">Kosongkan jika "Sampai Selesai".</small>
                                    @error('end_time')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h6 class="font-weight-bold text-primary mb-3">PENGATURAN TIKET & KUOTA</h6>

                        <!-- Baris Tiket Reguler -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">HARGA TIKET REGULER (RP)</label>
                                    <input type="number" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', $event->price) }}">
                                    @error('price')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">KUOTA TIKET REGULER</label>
                                    <input type="number" class="form-control @error('quota') is-invalid @enderror" name="quota" value="{{ old('quota', $event->quota) }}">
                                    @error('quota')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Baris Tiket VIP -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">HARGA TIKET VIP (RP) <small class="text-muted">(Opsional)</small></label>
                                    <input type="number" class="form-control @error('vip_price') is-invalid @enderror" name="vip_price" value="{{ old('vip_price', $event->vip_price) }}" placeholder="Kosongkan jika tidak ada tiket VIP">
                                    @error('vip_price')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">KUOTA TIKET VIP <small class="text-muted">(Opsional)</small></label>
                                    <input type="number" class="form-control @error('vip_quota') is-invalid @enderror" name="vip_quota" value="{{ old('vip_quota', $event->vip_quota) }}" placeholder="Kosongkan jika tidak ada tiket VIP">
                                    @error('vip_quota')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Deskripsi Event -->
                        <div class="form-group mb-4">
                            <label class="font-weight-bold">DESKRIPSI ACARA</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="5">{{ old('description', $event->description) }}</textarea>
                            @error('description')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="feather-save mr-1"></i> SIMPAN PERUBAHAN
                            </button>
                            <a href="{{ route('admin.event') }}" class="btn btn-secondary">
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