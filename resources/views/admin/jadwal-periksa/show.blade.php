<x-layouts.app title="Detail Jadwal Periksa">
    <h3 class="mb-4">Detail Jadwal Periksa</h3>

    <dl class="row">
        <dt class="col-sm-3">Dokter</dt>
        <dd class="col-sm-9">{{ $jadwal->dokter->nama_dokter }}</dd>

        <dt class="col-sm-3">Hari</dt>
        <dd class="col-sm-9">{{ $jadwal->hari }}</dd>

        <dt class="col-sm-3">Jam</dt>
        <dd class="col-sm-9">{{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}</dd>

        <dt class="col-sm-3">Status</dt>
        <dd class="col-sm-9">{{ $jadwal->aktif ? 'Aktif' : 'Tidak aktif' }}</dd>
    </dl>

    <a href="{{ route('admin.jadwal-periksa.edit', $jadwal->id) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('admin.jadwal-periksa.index') }}" class="btn btn-secondary">Kembali</a>
</x-layouts.app>
