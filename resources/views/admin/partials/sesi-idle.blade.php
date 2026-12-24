{{--
    Auto-logout saat aplikasi tidak dipakai.
    - Aktivitas (mouse, keyboard, scroll, sentuh) dicatat di localStorage, jadi semua tab ikut tersinkron.
    - X detik sebelum batas: popup peringatan + hitung mundur ("Tetap Login" / "Logout Sekarang").
    - Waktu habis: logout otomatis, lalu halaman login menampilkan popup "Sesi berakhir".
    - Server juga mengecek (App\Http\Middleware\CekSesiIdle), jadi tetap aman walau tab ditutup / laptop tidur.
    Atur di .env: SESSION_IDLE_TIMEOUT (menit, 0 = nonaktif), SESSION_IDLE_WARNING (detik).
--}}
@php
    $idleMenit = (int) config('session.idle_timeout');
    $idleWarning = (int) config('session.idle_warning');
@endphp

@if ($idleMenit > 0)
    <form id="formLogoutIdle" method="POST" action="{{ route('logout') }}" class="d-none">
        @csrf
        <input type="hidden" name="alasan" value="idle">
    </form>

    <script>
        (function () {
            const MENIT = {{ $idleMenit }};
            const BATAS = MENIT * 60 * 1000;
            const PERINGATAN = Math.min({{ max($idleWarning, 10) }} * 1000, BATAS / 2);
            const JEDA_PING = Math.min(5 * 60 * 1000, BATAS / 3); // jaga sesi server tetap hidup selama user aktif
            const UID = @json((string) auth()->id());
            const K_AKTIF = 'sesi:aktif:' + UID;
            const K_KELUAR = 'sesi:keluar:' + UID;
            const URL_PING = @json(route('sesi.perpanjang'));
            const URL_LOGIN = @json(route('login')) + '?sesi=habis';
            const TOKEN = @json(csrf_token());
            const form = document.getElementById('formLogoutIdle');

            let terakhir = Date.now();
            let terakhirSimpan = 0;
            let terakhirPing = Date.now(); // memuat halaman = request ke server
            let popupTerbuka = false;
            let selesai = false;

            const simpan = (k, v) => { try { localStorage.setItem(k, String(v)); } catch (e) {} };
            const baca = (k) => { try { return Number(localStorage.getItem(k)) || 0; } catch (e) { return 0; } };
            const aktifTerakhir = () => Math.max(terakhir, baca(K_AKTIF));

            simpan(K_AKTIF, terakhir);

            function ping() {
                terakhirPing = Date.now();
                return fetch(URL_PING, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': TOKEN, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                }).then((res) => {
                    // 401/419 = server sudah mengakhiri sesi
                    if (res.status === 401 || res.status === 419) keLogin();
                }).catch(() => {});
            }

            function tandaiAktif() {
                if (popupTerbuka || selesai) return; // saat popup tampil, hanya tombol yang dihitung
                const now = Date.now();
                terakhir = now;
                if (now - terakhirSimpan > 1000) {
                    terakhirSimpan = now;
                    simpan(K_AKTIF, now);
                }
                if (now - terakhirPing > JEDA_PING) ping();
            }

            function perpanjang() {
                popupTerbuka = false;
                terakhir = Date.now();
                simpan(K_AKTIF, terakhir);
                ping();
            }

            function keLogin() {
                if (selesai) return;
                selesai = true;
                window.location.href = URL_LOGIN;
            }

            function logout(otomatis) {
                if (selesai) return;
                selesai = true;
                simpan(K_KELUAR, Date.now());
                if (!otomatis) form.querySelector('[name="alasan"]').value = '';
                if (window.Swal) {
                    Swal.fire({
                        title: otomatis ? 'Sesi berakhir' : 'Keluar...',
                        text: otomatis ? 'Anda tidak aktif terlalu lama. Mengeluarkan akun...' : 'Mengeluarkan akun...',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => Swal.showLoading(),
                    });
                }
                HTMLFormElement.prototype.submit.call(form);
            }

            function tampilPeringatan(sisaMs) {
                if (!window.Swal) return; // tanpa SweetAlert tetap logout saat waktu habis
                popupTerbuka = true;
                let interval;

                Swal.fire({
                    icon: 'warning',
                    title: 'Sesi akan berakhir',
                    html:
                        '<div>Anda tidak melakukan aktivitas selama beberapa waktu.</div>' +
                        '<div class="mt-2">Demi keamanan, Anda akan <b>logout otomatis</b> dalam</div>' +
                        '<div class="sesi-idle__hitung"><span id="sesiIdleHitung">' + Math.ceil(sisaMs / 1000) + '</span> detik</div>' +
                        '<div class="small text-muted">Batas tidak aktif: ' + MENIT + ' menit.</div>',
                    showCancelButton: true,
                    confirmButtonText: '<i class="mdi mdi-account-check-outline"></i> Tetap Login',
                    cancelButtonText: '<i class="mdi mdi-logout"></i> Logout Sekarang',
                    confirmButtonColor: '#1f9e8f',
                    cancelButtonColor: '#8a98a8',
                    reverseButtons: true,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    timer: sisaMs,
                    timerProgressBar: true,
                    didOpen: () => {
                        const el = document.getElementById('sesiIdleHitung');
                        interval = setInterval(() => {
                            const sisa = Swal.getTimerLeft();
                            if (el && sisa !== undefined) el.textContent = Math.max(0, Math.ceil(sisa / 1000));
                        }, 250);
                    },
                    willClose: () => clearInterval(interval),
                }).then((r) => {
                    if (selesai) return;
                    if (r.isConfirmed) return perpanjang();
                    if (r.dismiss === Swal.DismissReason.cancel) return logout(false);
                    if (r.dismiss === Swal.DismissReason.timer) return logout(true);
                    popupTerbuka = false; // ditutup dari tab lain
                });
            }

            function cek() {
                if (selesai) return;
                const diam = Date.now() - aktifTerakhir();

                if (diam >= BATAS) {
                    if (popupTerbuka && window.Swal) Swal.close();
                    return logout(true);
                }

                if (diam >= BATAS - PERINGATAN) {
                    if (!popupTerbuka) tampilPeringatan(BATAS - diam);
                } else if (popupTerbuka && window.Swal) {
                    // user aktif / klik "Tetap Login" di tab lain
                    popupTerbuka = false;
                    Swal.close();
                }
            }

            ['mousedown', 'keydown', 'touchstart', 'wheel', 'input'].forEach((ev) =>
                document.addEventListener(ev, tandaiAktif, { passive: true, capture: true }));
            let gerak = 0;
            document.addEventListener('mousemove', () => {
                const now = Date.now();
                if (now - gerak > 1000) { gerak = now; tandaiAktif(); }
            }, { passive: true });
            window.addEventListener('scroll', tandaiAktif, { passive: true, capture: true });

            // Sinkron antar tab
            window.addEventListener('storage', (e) => {
                if (e.key === K_KELUAR && e.newValue && !selesai) {
                    selesai = true;
                    setTimeout(() => (window.location.href = URL_LOGIN), 1500); // tunggu tab lain selesai logout
                } else if (e.key === K_AKTIF) {
                    cek();
                }
            });

            // Laptop bangun dari sleep / tab kembali dibuka -> langsung cek
            document.addEventListener('visibilitychange', () => { if (!document.hidden) cek(); });

            setInterval(cek, 1000);

            // Request AJAX (mis. Asisten) yang mendapat 401 karena sesi habis -> ke login
            window.sesiBerakhir = keLogin;
        })();
    </script>
@endif
