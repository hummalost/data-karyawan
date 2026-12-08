@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Data Karyawan</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-body p-4 p-md-5">
            <h3 class="page-title mb-1">Edit Karyawan</h3>
            <p class="text-muted mb-4">Perbarui data <strong>{{ $employee->nama }}</strong>.</p>

            <form method="POST" action="{{ route('employees.update', $employee) }}">
                @csrf
                @method('PUT')
                @include('employees._form')

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success rounded-pill px-4">
                        <i class="bi bi-check-lg me-1"></i> Perbarui
                    </button>
                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-light rounded-pill px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection