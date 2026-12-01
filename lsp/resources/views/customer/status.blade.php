@extends('layouts.app')

@section('title', 'Status Pendaftaran')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card shadow border-0">
            <div class="card-body p-5 text-center">

                <i class="bi bi-person-check fs-1 text-primary"></i>

                <h3 class="fw-bold mt-3">
                    Status Pendaftaran
                </h3>

                <p class="text-muted">
                    Halo, {{ Auth::user()->name }}.
                    Berikut status akun kamu.
                </p>

                @if(Auth::user()->registration_status === 'pending')

                    <div class="alert alert-warning mt-4">
                        <i class="bi bi-clock-history"></i>
                        Pendaftaran kamu sedang menunggu verifikasi admin.
                    </div>

                @elseif(Auth::user()->registration_status === 'approved')

                    <div class="alert alert-success mt-4">
                        <i class="bi bi-check-circle"></i>
                        Selamat! Akun kamu sudah disetujui.
                    </div>

                    <a href="{{ route('customer.dashboard') }}"
                       class="btn btn-success">
                        Masuk Dashboard
                    </a>

                @elseif(Auth::user()->registration_status === 'rejected')

                    <div class="alert alert-danger mt-4">
                        <i class="bi bi-x-circle"></i>
                        Pendaftaran akun kamu ditolak.
                        Silakan hubungi admin untuk informasi lebih lanjut.
                    </div>

                @endif

            </div>
        </div>

    </div>
</div>

@endsection
