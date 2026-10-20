
<x-layouts.app title="Edit Jadwal Periksa">
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Edit Jadwal Periksa</h3>

            <a href="{{ route('admin.jadwal-periksa.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.jadwal-periksa.update', $jadwal->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="id_dokter" class="form-label">Dokter</label>

                        <select name="id_dokter" id="id_dokter"
                                class="form-select @error('id_dokter') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Dokter --</option>

                            @foreach ($dokters as $dokter)
                                <option value="{{ $dokter->id }}"
                                    {{ old('id_dokter', $jadwal->id_dokter) == $dokter->id ? 'selected' : '' }}>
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

                        <select name="hari" id="hari"
                                class="form-select @error('hari') is-invalid @enderror"
                                required>
                            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                <option value="{{ $hari }}"
                                    {{ old('hari', $jadwal->hari) == $hari ? 'selected' : '' }}>
                                    {{ $hari }}
                                </option>
                            @endforeach
                        </select>

                        @error('hari')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jam_mulai" class="form-label">Jam Mulai</label>

                        <input type="time" name="jam_mulai" id="jam_mulai"
                               class="form-control @error('jam_mulai') is-invalid @enderror"
                               value="{{ old('jam_mulai', substr($jadwal->jam_mulai, 0, 5)) }}"
                               required>

                        @error('jam_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jam_selesai" class="form-label">Jam Selesai</label>

                        <input type="time" name="jam_selesai" id="jam_selesai"
                               class="form-control @error('jam_selesai') is-invalid @enderror"
                               value="{{ old('jam_selesai', substr($jadwal->jam_selesai, 0, 5)) }}"
                               required>

                        @error('jam_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="aktif" class="form-label">Status Jadwal</label>

                        <select name="aktif" id="aktif" class="form-select" required>
                            <option value="1"
                                {{ (string) old('aktif', (int) $jadwal->aktif) === '1' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="0"
                                {{ (string) old('aktif', (int) $jadwal->aktif) === '0' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.jadwal-periksa.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
