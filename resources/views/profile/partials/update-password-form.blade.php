@php
    $kolomPassword = [
        ['id' => 'update_password_current_password', 'name' => 'current_password', 'label' => 'Password Saat Ini', 'auto' => 'current-password'],
        ['id' => 'update_password_password', 'name' => 'password', 'label' => 'Password Baru', 'auto' => 'new-password'],
        ['id' => 'update_password_password_confirmation', 'name' => 'password_confirmation', 'label' => 'Ulangi Password Baru', 'auto' => 'new-password'],
    ];
@endphp

<div class="card grid-margin">
    <div class="card-body">
        <h4 class="card-title mb-1">Ganti Password</h4>
        <p class="text-muted small mb-4">Gunakan password minimal 8 karakter yang sulit ditebak.</p>

        <form method="post" action="{{ route('password.update') }}">
            @csrf
            @method('put')

            <div class="row g-3">
                @foreach ($kolomPassword as $k)
                    <div class="{{ $loop->first ? 'col-12' : 'col-md-6' }}">
                        <label for="{{ $k['id'] }}" class="form-label">{{ $k['label'] }}</label>
                        <div class="input-group has-validation">
                            <input id="{{ $k['id'] }}" name="{{ $k['name'] }}" type="password"
                                class="form-control @if ($errors->updatePassword->has($k['name'])) is-invalid @endif"
                                autocomplete="{{ $k['auto'] }}" required>
                            <button type="button" class="btn btn-outline-secondary profil-toggle-password"
                                data-toggle-password="{{ $k['id'] }}" aria-label="Tampilkan password">
                                <i class="mdi mdi-eye-outline"></i>
                            </button>
                            @if ($errors->updatePassword->has($k['name']))
                                <div class="invalid-feedback">{{ $errors->updatePassword->first($k['name']) }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="mdi mdi-lock-reset me-1"></i> Ganti Password
                </button>
            </div>
        </form>
    </div>
</div>
