@php $employee = $employee ?? null; @endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="nik" class="form-label">NIK</label>
        <input type="text" id="nik" name="nik"
               class="form-control @error('nik') is-invalid @enderror"
               value="{{ old('nik', $employee?->nik) }}" placeholder="Contoh: SPPG-0021">
        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="nama" class="form-label">Nama Lengkap</label>
        <input type="text" id="nama" name="nama"
               class="form-control @error('nama') is-invalid @enderror"
               value="{{ old('nama', $employee?->nama) }}" placeholder="Nama karyawan">
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="jabatan" class="form-label">Jabatan</label>
        <input type="text" id="jabatan" name="jabatan" list="jabatan-list"
               class="form-control @error('jabatan') is-invalid @enderror"
               value="{{ old('jabatan', $employee?->jabatan) }}" placeholder="Pilih atau ketik jabatan">
        <datalist id="jabatan-list">
            @foreach ($jabatanList as $jabatan)
                <option value="{{ $jabatan }}">
            @endforeach
        </datalist>
        @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="departemen" class="form-label">Departemen</label>
        <select id="departemen" name="departemen" class="form-select @error('departemen') is-invalid @enderror">
            <option value="">-- Pilih departemen --</option>
            @foreach ($departemenList as $dept)
                <option value="{{ $dept }}" @selected(old('departemen', $employee?->departemen) === $dept)>{{ $dept }}</option>
            @endforeach
        </select>
        @error('departemen') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
        <input type="date" id="tanggal_masuk" name="tanggal_masuk" max="{{ now()->toDateString() }}"
               class="form-control @error('tanggal_masuk') is-invalid @enderror"
               value="{{ old('tanggal_masuk', $employee?->tanggal_masuk?->format('Y-m-d')) }}">
        @error('tanggal_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="gaji" class="form-label">Gaji per Bulan</label>
        <div class="input-group has-validation">
            <span class="input-group-text">Rp</span>
            <input type="number" id="gaji" name="gaji" min="0" step="1000"
                   class="form-control @error('gaji') is-invalid @enderror"
                   value="{{ old('gaji', $employee?->gaji) }}" placeholder="3500000">
            @error('gaji') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>