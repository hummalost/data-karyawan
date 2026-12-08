@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h3 class="page-title mb-1">Halo, {{ auth()->user()->name }} 👋</h3>
    <p class="text-muted mb-4">Selamat datang di sistem data karyawan SPPG.</p>

    <div class="card">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="fw-bold mb-1">Total {{ \App\Models\Employee::count() }} karyawan terdaftar</h5>
                <p class="text-muted mb-0">Ringkasan per departemen akan tampil di sini.</p>
            </div>
            <a href="{{ route('employees.index') }}" class="btn btn-success rounded-pill px-4">
                <i class="bi bi-people me-1"></i> Lihat Data Karyawan
            </a>
        </div>
    </div>
@endsection