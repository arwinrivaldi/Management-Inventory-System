@extends('admin.layout')

@section('title', 'Profil Saya')

@php
    $namaRole = [
        'ADMIN' => 'Admin Gudang',
        'STAFF' => 'Staff / Pemohon',
        'SUPERVISOR' => 'Kepala Seksi Pemohon',
        'SUPERVISORPPIC' => 'Kepala Seksi PPIC',
        'MANAGER' => 'Manager',
    ][strtoupper((string) $user->role)] ?? $user->role;

    $inisial = collect(preg_split('/\s+/', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');
@endphp

@section('content')
    <div class="row g-4">
        {{-- Kartu ringkasan akun --}}
        <div class="col-lg-4">
            <div class="card profil-ringkas">
                <div class="card-body text-center">
                    <span class="profil-ringkas__avatar">{{ $inisial }}</span>
                    <h4 class="mt-3 mb-1 fw-bold">{{ $user->name }}</h4>
                    <span class="badge profil-ringkas__role">{{ $namaRole }}</span>

                    <ul class="profil-ringkas__info list-unstyled text-start mt-4 mb-0">
                        <li>
                            <i class="mdi mdi-email-outline"></i>
                            <div><small>Email</small><span>{{ $user->email }}</span></div>
                        </li>
                        <li>
                            <i class="mdi mdi-briefcase-outline"></i>
                            <div><small>Jabatan</small><span>{{ $user->jabatan ?: '-' }}</span></div>
                        </li>
                        <li>
                            <i class="mdi mdi-calendar-check-outline"></i>
                            <div><small>Terdaftar sejak</small><span>{{ $user->created_at?->translatedFormat('d M Y') ?? '-' }}</span></div>
                        </li>
                    </ul>

                    <p class="text-muted small mt-4 mb-0">
                        Role dan jabatan diatur oleh Admin melalui menu Pegawai.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            @include('profile.partials.update-profile-information-form')
            @include('profile.partials.update-password-form')
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Tombol tampilkan / sembunyikan password
        document.querySelectorAll('[data-toggle-password]').forEach((tombol) => {
            tombol.addEventListener('click', () => {
                const input = document.getElementById(tombol.dataset.togglePassword);
                const tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                tombol.querySelector('i').className = tampil ? 'mdi mdi-eye-off-outline' : 'mdi mdi-eye-outline';
                tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
            });
        });
    </script>

    @if (session('status') === 'profile-updated')
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Profil berhasil diperbarui.', confirmButtonColor: '#1f9e8f' });
        </script>
    @elseif (session('status') === 'password-updated')
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Password berhasil diganti.', confirmButtonColor: '#1f9e8f' });
        </script>
    @endif
@endpush
