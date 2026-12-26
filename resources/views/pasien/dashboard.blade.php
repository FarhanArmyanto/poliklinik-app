<x-layouts.app title="Pasien">
    <h1 class="mb-4">Halo, {{ auth()->user()->nama }}</h1>
    <p>Silakan lakukan pendaftaran poli atau lihat riwayat pemeriksaan Anda.</p>
    <a href="{{ route('pasien.daftar') }}" class="btn btn-primary">Daftar Poli</a>
    <a href="{{ route('pasien.riwayat') }}" class="btn btn-outline-primary">Riwayat Pendaftaran</a>
</x-layouts.app>
