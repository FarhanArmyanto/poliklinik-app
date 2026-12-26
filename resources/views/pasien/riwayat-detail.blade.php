<x-layouts.app title="Detail Pemeriksaan">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Detail Pemeriksaan</h3>
        <a href="{{ route('pasien.riwayat') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">Informasi Pendaftaran</div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Tanggal Pendaftaran</dt>
                <dd class="col-sm-9">{{ $pendaftaran->created_at->format('d-m-Y') }}</dd>
                <dt class="col-sm-3">Poli</dt>
                <dd class="col-sm-9">{{ $pendaftaran->jadwalPeriksa->dokter->poli->nama_poli ?? '-' }}</dd>
                <dt class="col-sm-3">Dokter</dt>
                <dd class="col-sm-9">{{ $pendaftaran->jadwalPeriksa->dokter->nama_dokter ?? '-' }}</dd>
                <dt class="col-sm-3">Keluhan</dt>
                <dd class="col-sm-9">{{ $pendaftaran->keluhan }}</dd>
                <dt class="col-sm-3">Tanggal Pemeriksaan</dt>
                <dd class="col-sm-9">{{ $periksa->tgl_periksa->format('d-m-Y H:i') }}</dd>
                <dt class="col-sm-3">Catatan Dokter</dt>
                <dd class="col-sm-9">{{ $periksa->catatan ?: '-' }}</dd>
            </dl>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Obat dan Biaya</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Obat</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($periksa->detailPeriksas as $detail)
                            <tr>
                                <td>{{ $detail->obat->nama_obat ?? '-' }}</td>
                                <td>Rp {{ number_format($detail->obat->harga ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center">Tidak ada obat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total Biaya</th>
                            <th>Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
