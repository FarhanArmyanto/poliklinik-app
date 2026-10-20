<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="id_dokter" class="form-label">Dokter</label>
        <select name="id_dokter" id="id_dokter" class="form-select @error('id_dokter') is-invalid @enderror" required>
            <option value="">Pilih dokter</option>
            @foreach ($dokters as $dokter)
                <option value="{{ $dokter->id }}" @selected((string) old('id_dokter', $jadwal->id_dokter ?? '') === (string) $dokter->id)>
                    {{ $dokter->nama_dokter }}
                </option>
            @endforeach
        </select>
        @error('id_dokter')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="hari" class="form-label">Hari</label>
        <select name="hari" id="hari" class="form-select @error('hari') is-invalid @enderror" required>
            <option value="">Pilih hari</option>
            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                <option value="{{ $hari }}" @selected(old('hari', $jadwal->hari ?? '') === $hari)>{{ $hari }}</option>
            @endforeach
        </select>
        @error('hari')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="jam_mulai" class="form-label">Jam Mulai</label>
        <input type="time" name="jam_mulai" id="jam_mulai" class="form-control @error('jam_mulai') is-invalid @enderror"
               value="{{ old('jam_mulai', isset($jadwal) ? substr($jadwal->jam_mulai, 0, 5) : '') }}" required>
        @error('jam_mulai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="jam_selesai" class="form-label">Jam Selesai</label>
        <input type="time" name="jam_selesai" id="jam_selesai" class="form-control @error('jam_selesai') is-invalid @enderror"
               value="{{ old('jam_selesai', isset($jadwal) ? substr($jadwal->jam_selesai, 0, 5) : '') }}" required>
        @error('jam_selesai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="aktif" class="form-label">Status</label>
        <select name="aktif" id="aktif" class="form-select @error('aktif') is-invalid @enderror" required>
            <option value="1" @selected((string) old('aktif', isset($jadwal) ? (int) $jadwal->aktif : 1) === '1')>Aktif</option>
            <option value="0" @selected((string) old('aktif', isset($jadwal) ? (int) $jadwal->aktif : 1) === '0')>Tidak aktif</option>
        </select>
        @error('aktif')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('admin.jadwal-periksa.index') }}" class="btn btn-secondary">Kembali</a>
</form>
