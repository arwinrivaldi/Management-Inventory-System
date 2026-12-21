<div class="card grid-margin">
    <div class="card-body">
        <h4 class="card-title mb-1">Informasi Profil</h4>
        <p class="text-muted small mb-4">Perbarui nama dan alamat email akun Anda.</p>

        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Nama</label>
                    <input id="name" name="name" type="text"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $user->name) }}" required autocomplete="name">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $user->email) }}" required autocomplete="username">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="alert alert-info small mt-3 mb-0">
                <i class="mdi mdi-information-outline me-1"></i>
                Nama dipakai sebagai nama <strong>Pemohon</strong> di Bon Permintaan dan di alamat (URL) halaman.
                Jika masih ada Bon atas nama Anda yang menunggu persetujuan Pemohon, setujui dulu sebelum mengganti nama.
            </div>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="alert alert-warning small mt-3 mb-0">
                    Alamat email Anda belum terverifikasi.
                    <button form="send-verification" class="btn btn-link btn-sm p-0 align-baseline">
                        Kirim ulang email verifikasi
                    </button>
                    @if (session('status') === 'verification-link-sent')
                        <div class="mt-1 text-success fw-semibold">Link verifikasi baru sudah dikirim ke email Anda.</div>
                    @endif
                </div>
            @endif

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="mdi mdi-content-save-outline me-1"></i> Simpan Profil
                </button>
            </div>
        </form>
    </div>
</div>
