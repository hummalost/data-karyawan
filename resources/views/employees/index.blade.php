@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">Data Karyawan</h3>
            <p class="text-muted mb-0">Kelola data seluruh karyawan SPPG.</p>
        </div>
        <a href="{{ route('employees.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> Tambah Karyawan
        </a>
    </div>

    <!-- Pencarian & filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('employees.index') }}" class="row g-2">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama karyawan...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="departemen" class="form-select">
                        <option value="">Semua Departemen</option>
                        @foreach ($departemenList as $dept)
                            <option value="{{ $dept }}" @selected(request('departemen') === $dept)>{{ $dept }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-fill">
                        <i class="bi bi-funnel me-1"></i> Terapkan
                    </button>
                    @if (request()->filled('q') || request()->filled('departemen'))
                        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Info hasil -->
    <p class="text-muted small mb-2">
        Ditemukan <strong>{{ $employees->total() }}</strong> karyawan
        @if (request()->filled('q')) dengan nama "<strong>{{ request('q') }}</strong>" @endif
        @if (request()->filled('departemen')) di departemen <strong>{{ request('departemen') }}</strong> @endif
    </p>

    <!-- Tabel -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Departemen</th>
                        <th>Tanggal Masuk</th>
                        <th class="text-end">Gaji</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td class="ps-4 text-muted">{{ $employees->firstItem() + $loop->index }}</td>
                            <td><code class="text-dark">{{ $employee->nik }}</code></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar">{{ $employee->inisial }}</span>
                                    <span class="fw-semibold text-nowrap">{{ $employee->nama }}</span>
                                </div>
                            </td>
                            <td class="text-nowrap">{{ $employee->jabatan }}</td>
                            <td>
                                <span class="badge rounded-pill text-bg-{{ $employee->warna_departemen }}">
                                    {{ $employee->departemen }}
                                </span>
                            </td>
                            <td class="text-nowrap">{{ $employee->tanggal_masuk->translatedFormat('d M Y') }}</td>
                            <td class="text-end text-nowrap">{{ $employee->gaji_rupiah }}</td>
                            <td class="text-center pe-4 text-nowrap">
                                <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-action="{{ route('employees.destroy', $employee) }}"
                                        data-nama="{{ $employee->nama }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Data karyawan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($employees->hasPages())
            <div class="card-footer bg-white border-0 rounded-bottom-4 px-4 py-3">
                {{ $employees->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    @include('employees._delete-modal')
@endsection