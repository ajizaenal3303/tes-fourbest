@extends('layouts.app')

@section('page_title', 'Pasien')

@push('styles')
    <link href="{{ asset('css/pasien_styles.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-12">
                <h1 class="page-header">
                    <i class="fas fa-procedures"></i> Data Pemesan
                    <small class="text-muted">Manajemen Data Pemesan</small>
                </h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Data Pemesan</li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Daftar Pemesan</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="bookingTable" class="table table-bordered table-striped table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Customer</th>
                                        <th>Jadwal Booking</th>
                                        <th>Kursi</th>
                                        <th>Status</th>
                                        <th width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $index => $booking)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $booking->user->name }}</td> <!-- sesuaikan dengan nama field di DB -->
                                            <td>{{ \Carbon\Carbon::parse($booking->tanggal)->format('d-m-Y') }}
                                                {{ $booking->jam }}
                                            </td>
                                            <td>{{ $booking->kursi }}</td>
                                            <td>
                                                @if($booking->status == 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($booking->status == 'confirmed')
                                                    <span class="badge bg-success">Confirmed</span>
                                                @elseif($booking->status == 'cancelled')
                                                    <span class="badge bg-danger">Cancelled</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center" style="gap: 0.5rem;">
                                                    <a data-toggle="modal" data-target="#editBookingModal"
                                                        class="btn btn-warning btn-sm px-2 edit" title="Edit"
                                                        data-id="{{ $booking->id }}"
                                                        data-url="{{ route('konfirmasi.show', $booking->id) }}"
                                                        data-update-url="{{ route('konfirmasi.selesai', $booking->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editBookingModal" tabindex="-1" role="dialog" aria-labelledby="editBookingModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="editBookingModalLabel">
                        <i class="fas fa-user-edit mr-2"></i>Edit Data Booking
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" class="text-white">&times;</span>
                    </button>
                </div>
                <form id="formEditBooking">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_status" class="font-weight-bold">Status</label>
                                    <select class="form-control" id="edit_status" name="edit_status" required>
                                        <option value="pending" selected>Pending</option>
                                        <option value="confirmed">Konfirmasi</option>
                                        <option value="cancelled">Cancel</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i> Batal
                        </button>
                        <button type="submit" form="formEditBooking" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


@endsection

@push('scripts')
    <script src="{{ asset('js/konfirmasi_script.js') }}"></script>
@endpush