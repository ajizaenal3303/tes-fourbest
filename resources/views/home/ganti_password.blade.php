@extends('layouts.app')

@section('page_title', 'Ganti Password')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-12">
                <h1 class="page-header">Ganti Password</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Ganti Password</li>
                </ol>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4">
                        <h4 class="mb-4 text-center">Form Ganti Password</h4>

                        @if (session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif

                        <form id="gantipassword">
                            @csrf
                            @method('PUT')
                            <div class="mb-3 position-relative">
                                <label for="current_password" class="form-label">Password Lama</label>
                                <input type="password" name="current_password" class="form-control pe-5"
                                    id="current_password" required>
                            </div>

                            <div class="mb-3 position-relative">
                                <label for="new_password" class="form-label">Password Baru</label>
                                <input type="password" name="new_password" class="form-control pe-5" id="new_password"
                                    required>
                            </div>

                            <div class="mb-3 position-relative">
                                <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="new_password_confirmation" class="form-control pe-5"
                                    id="new_password_confirmation" required oninput="checkPasswordMatch()">
                                <div id="matchMessage" class="form-text mt-1"></div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary">Ubah Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="{{ asset('css/ganti_password_styles.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ asset('js/ganti_password_script.js') }}"></script>
@endpush
