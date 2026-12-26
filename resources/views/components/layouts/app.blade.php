<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Dashboard Admin' }}</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="d-flex">

    {{-- SIDEBAR --}}
    <aside class="bg-dark text-white p-3" style="width: 240px; min-height: 100vh;">
        <h5 class="mb-4 fw-bold text-center">
            🏥 Poliklinik
        </h5>

        <ul class="nav flex-column gap-2">

            <li class="nav-item">
                <a href="{{ route(auth()->user()->role . '.dashboard') }}"
                   class="nav-link text-white {{ request()->routeIs(auth()->user()->role . '.dashboard') ? 'active fw-bold' : '' }}">
                    <i class="fas fa-chart-line me-2"></i> Dashboard {{ ucfirst(auth()->user()->role) }}
                </a>
            </li>

            @if (auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('admin.dokter.index') }}"
                       class="nav-link text-white {{ request()->routeIs('admin.dokter.*') ? 'active fw-bold' : '' }}">
                        <i class="fas fa-user-md me-2"></i> Manajemen Dokter
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.pasien.index') }}"
                       class="nav-link text-white {{ request()->routeIs('admin.pasien.*') ? 'active fw-bold' : '' }}">
                        <i class="fas fa-users me-2"></i> Manajemen Pasien
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.obat.index') }}"
                       class="nav-link text-white {{ request()->routeIs('admin.obat.*') ? 'active fw-bold' : '' }}">
                        <i class="fas fa-pills me-2"></i> Manajemen Obat
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.poli.index') }}"
                       class="nav-link text-white {{ request()->routeIs('admin.poli.*') ? 'active fw-bold' : '' }}">
                        <i class="fas fa-clinic-medical me-2"></i> Manajemen Poli
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.jadwal-periksa.index') }}"
                       class="nav-link text-white {{ request()->routeIs('admin.jadwal-periksa.*') ? 'active fw-bold' : '' }}">
                        <i class="fas fa-calendar-alt me-2"></i> Manajemen Jadwal Periksa
                    </a>
                </li>
            @elseif (auth()->user()->role === 'pasien')
                <li class="nav-item">
                    <a href="{{ route('pasien.daftar') }}"
                       class="nav-link text-white {{ request()->routeIs('pasien.daftar*') ? 'active fw-bold' : '' }}">
                        <i class="fas fa-notes-medical me-2"></i> Daftar Poli
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pasien.riwayat') }}"
                       class="nav-link text-white {{ request()->routeIs('pasien.riwayat*') ? 'active fw-bold' : '' }}">
                        <i class="fas fa-history me-2"></i> Riwayat Pendaftaran
                    </a>
                </li>
            @endif

            <li class="nav-item">
                <a href="{{ route(auth()->user()->role . '.profile.edit') }}" class="nav-link text-white {{ request()->routeIs(auth()->user()->role . '.profile.*') ? 'active fw-bold' : '' }}">
                    <i class="fas fa-key me-2"></i> Profil / Password
                </a>
            </li>

        </ul>
    </aside>

    {{-- CONTENT --}}
    <main class="flex-fill p-4 bg-light">
        {{ $slot }}
    </main>

</div>

</body>
</html>
