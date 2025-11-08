@extends('layouts.app')

@section('page_title', 'Booking Tiket')

@push('styles')
    <link href="{{ asset('css/booking_styles.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-12">
                <h1 class="page-header">
                    <i class="fas fa-syringe"></i> Booking Tiket
                    <small class="text-muted">Manajemen Data Booking Tiket</small>
                </h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Data Booking</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="card">
                    <div class="card-header">Form Pemesanan Tiket</div>
                    <div class="card-body">
                        <form id="formbooking" action="{{ route('booking.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <!-- Pilih Rute -->
                            <div class="form-group mb-3">
                                <label for="rute">Rute</label>
                                <select name="jadwalbooking_id" id="jadwalbooking_id" class="form-control" required>
                                    <option value="">-- Pilih Rute & Jadwal --</option>
                                    @foreach($jadwals as $jadwal)
                                        <option value="{{ $jadwal->id }}">
                                            {{ $jadwal->rute->asal }} - {{ $jadwal->rute->tujuan }} |
                                            {{ $jadwal->tanggal->format('d-m-Y') }} {{ $jadwal->jam }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Pilih Kursi -->
                            <div class="form-group mb-3">
                                <label for="kursi">Kursi</label>
                                <input type="text" name="kursi" id="kursi" class="form-control"
                                    placeholder="Masukkan nomor kursi" required>
                                <small class="text-muted">Pisahkan jika lebih dari 1 kursi dengan koma, misal: 1,2,3</small>
                            </div>

                            <!-- Upload Bukti Pembayaran -->
                            <div class="form-group mb-3">
                                <label for="bukti_pembayaran">Bukti Pembayaran</label>
                                <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="form-control"
                                    accept="image/*,application/pdf" required>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-ticket-alt"></i> Pesan Tiket
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/booking_script.js') }}"></script>
@endpush