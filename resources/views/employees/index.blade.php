@extends('layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Karyawan</h2>
    <a href="{{ route('employees.create') }}" class="btn btn-success">+ Tambah Karyawan</a>
</div>

<!-- Search & Filter -->
<form method="GET" action="{{ route('employees.index') }}" class="row g-3 mb-4">
    <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Cari nama karyawan..." value="{{ request('search') }}">
    </div>
    <div class="col-md-4">
        <select name="departemen" class="form-select">
            <option value="">Semua Departemen</option>
            @foreach($departemens as $dept)
                <option value="{{ $dept }}" {{ request('departemen') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100">Cari / Filter</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary w-100 mt-2">Reset</a>
    </div>
</form>

<!-- Table -->
<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>NIK</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Departemen</th>
            <th>Tanggal Masuk</th>
            <th>Gaji</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($employees as $emp)
        <tr>
            <td>{{ $emp->nik }}</td>
            <td>{{ $emp->nama }}</td>
            <td>{{ $emp->jabatan }}</td>
            <td>{{ $emp->departemen }}</td>
            <td>{{ \Carbon\Carbon::parse($emp->tanggal_masuk)->format('d/m/Y') }}</td>
            <td>Rp {{ number_format($emp->gaji, 0, ',', '.') }}</td>
            <td>
                <a href="{{ route('employees.show', $emp->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                <a href="{{ route('employees.edit', $emp->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $emp->id }}">Hapus</button>

                <!-- Modal Hapus -->
                <div class="modal fade" id="deleteModal{{ $emp->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Konfirmasi Hapus</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">Yakin ingin menghapus data {{ $emp->nama }}?</div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <form action="{{ route('employees.destroy', $emp->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $employees->links() }}
@endsection