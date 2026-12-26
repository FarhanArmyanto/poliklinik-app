<x-layouts.app title="Riwayat Pendaftaran Poli">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Riwayat Pendaftaran Poli</h3>
        <a href="{{ route('pasien.daftar') }}" class="btn btn-primary">Daftar Poli</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Tanggal Pendaftaran</th>
                    <th>Poli</th>
                    <th>Dokter</th>
                    <th>Jadwal</th>
                    <th>No. Antrian</th>
                    <th>Status Pemeriksaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendaftarans as $pendaftaran)
                    <tr>
                        <td>{{ $pendaftaran->created_at->format('d-m-Y') }}</td>
                        <td>{{ $pendaftaran->jadwalPeriksa->dokter->poli->nama_poli ?? '-' }}</td>
                        <td>{{ $pendaftaran->jadwalPeriksa->dokter->nama_dokter ?? '-' }}</td>
                        <td>
                            {{ $pendaftaran->jadwalPeriksa->hari ?? '-' }},
                            {{ substr($pendaftaran->jadwalPeriksa->jam_mulai ?? '', 0, 5) }}
                            -
                            {{ substr($pendaftaran->jadwalPeriksa->jam_selesai ?? '', 0, 5) }}
                        </td>
                        <td>{{ $pendaftaran->no_antrian }}</td>
                        <td>
                            @if ($pendaftaran->periksas->isNotEmpty())
                                <span class="badge bg-success">Sudah diperiksa</span>
                            @else
                                <span class="badge bg-secondary">Belum diperiksa</span>
                            @endif
                        </td>
                        <td>
                            @if ($pendaftaran->periksas->isNotEmpty())
                                <a href="{{ route('pasien.riwayat.show', $pendaftaran) }}" class="btn btn-sm btn-info">
                                    Detail
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada riwayat pendaftaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $pendaftarans->links() }}
</x-layouts.app>
