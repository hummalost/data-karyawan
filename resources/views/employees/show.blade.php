@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Detail Karyawan</div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr><th width="200">NIK</th><td>: {{ $employee->nik }}</td></tr>
            <tr><th>Nama</th><td>: {{ $employee->nama }}</td></tr>
            <tr><th>Jabatan</th><td>: {{ $employee->jabatan }}</td></tr>
            <tr><th>Departemen</th><td>: {{ $employee->departemen }}</td></tr>
            <tr><th>Tanggal Masuk</th><td>: {{ \Carbon\Carbon::parse($employee->tanggal_masuk)->format('d F Y') }}</td></tr>
            <tr><th>Gaji</th><td>: Rp {{ number_format($employee->gaji, 0, ',', '.') }}</td></tr>
        </table>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection