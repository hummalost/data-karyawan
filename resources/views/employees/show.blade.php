@extends('layouts.app')

@section('title', 'Detail Karyawan')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Data Karyawan</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Profil singkat -->
        <div class="col-lg-4">
            <div class="card h-100 text-center">
                <div class="card-body p-4">
                    <span class="avatar avatar-lg mb-3">{{ $employee->inisial }}</span>
                    <h4 class="fw-bold mb-1">{{ $employee->nama }}</h4>
                    <p class="text-muted mb-2">{{ $employee->jabatan }}</p>
                    <span class="badge rounded-pill text-bg-{{ $employee->warna_departemen }}">{{ $employee->departemen }}</span>

                    <hr class="my-4">

                    <div class="row">
                        <div class="col">
                            <small class="text-muted d-block">Masa kerja</small>
                            <strong>{{ $employee->masa_kerja }}</strong>
                        </div>
                        <div class="col border-start">
                            <small class="text-muted d-block">Gaji</small>
                            <strong>{{ $employee->gaji_rupiah }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi lengkap -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-person-vcard me-2 text-success"></i>Informasi Karyawan</h5>
                    <table class="table table-borderless detail-table mb-0">
                        <tr><th>NIK</th><td><code class="text-dark">{{ $employee->nik }}</code></td></tr>
                        <tr><th>Nama Lengkap</th><td>{{ $employee->nama }}</td></tr>
                        <tr><th>Jabatan</th><td>{{ $employee->jabatan }}</td></tr>
                        <tr><th>Departemen</th><td>{{ $employee->departemen }}</td></tr>
                        <tr><th>Tanggal Masuk</th><td>{{ $employee->tanggal_masuk->translatedFormat('d F Y') }}</td></tr>
                        <tr><th>Masa Kerja</th><td>{{ $employee->masa_kerja }}</td></tr>
                        <tr><th>Gaji per Bulan</th><td>{{ $employee->gaji_rupiah }}</td></tr>
                        <tr><th>Terakhir Diperbarui</th><td>{{ $employee->updated_at->diffForHumans() }}</td></tr>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 rounded-bottom-4 p-4 pt-0 d-flex flex-wrap gap-2">
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning rounded-pill px-4">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <button type="button" class="btn btn-danger rounded-pill px-4"
                            data-bs-toggle="modal" data-bs-target="#deleteModal"
                            data-action="{{ route('employees.destroy', $employee) }}"
                            data-nama="{{ $employee->nama }}">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                    <a href="{{ route('employees.index') }}" class="btn btn-light rounded-pill px-4 ms-auto">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    @include('employees._delete-modal')
@endsection