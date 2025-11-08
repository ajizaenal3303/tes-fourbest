@extends('layouts.app')

@section('page_title', 'Monitoring')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-12">
                <h1 class="page-header">
                    <i class="fas fa-clipboard-check"></i> Monitoring Pesanan
                    <small class="text-muted">Manajemen Monitoring Pesanan</small>
                </h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Monitoring Pesanan</li>
                </ol>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <small class="text-muted">Memantau pesanan yang sedang berlangsung</small>
            </div>
        </div>
        <div class="row">
            @foreach ($bookings as $item)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm border-left-primary" style="border-radius: 15px;">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center mr-3"
                                    style="width: 50px; height: 50px; font-weight: bold; font-size: 18px;">
                                    {{ strtoupper(substr($item->user->name, 0, 2)) }}
                                </div>

                                <div>
                                    <h5 class="mb-0 font-weight-bold">{{ $item->user->name }}</h5>
                                    <small class="text-muted d-block">Rute: {{ $item->jadwal->rute->asal }} -
                                        {{ $item->jadwal->rute->tujuan }}</small>
                                    <small class="text-muted d-block">Pukul:
                                        {{ \Carbon\Carbon::parse($item->jadwal->tanggal)->format('d-m-Y') ?? '-' }}
                                        {{ $booking->jadwal->jam ?? '' }}</small>
                                    <small class="text-muted d-block">Kursi:
                                        {{ $item->kursi }}</small>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/monitoring_script.js') }}"></script>
@endpush