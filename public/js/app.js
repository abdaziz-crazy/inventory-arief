(function () {
    'use strict';

    // Tombol menu (tampilan ponsel)
    document.addEventListener('click', function (e) {
        if (e.target.closest && e.target.closest('[data-toggle-menu]')) {
            document.body.classList.toggle('menu-open');
        }
    });

    // Konfirmasi sebelum form dikirim
    document.addEventListener('submit', function (e) {
        var pesan = e.target.getAttribute && e.target.getAttribute('data-confirm');
        if (pesan && !window.confirm(pesan)) {
            e.preventDefault();
        }
    });

    // Kirim form otomatis saat pilihan berubah
    document.addEventListener('change', function (e) {
        var el = e.target;
        if (el.hasAttribute && el.hasAttribute('data-autosubmit') && el.form) {
            el.form.submit();
        }
    });

    // Ctrl+K memfokuskan kotak pencarian
    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            var cari = document.getElementById('cari-global');
            if (cari) {
                e.preventDefault();
                cari.focus();
            }
        }
    });

    // Logout otomatis saat tidak aktif
    function mulaiIdle(form) {
        var batas = Number(form.dataset.menit) * 60 * 1000;
        var kunci = 'kios_last_activity';
        var meta  = document.querySelector('meta[name="csrf-token"]');
        var token = meta ? meta.content : '';
        var terakhir = Date.now();
        var sudahPing = Date.now();
        var keluar = false;

        function tandai() {
            var sekarang = Date.now();
            if (sekarang - terakhir < 1000) { return; }
            terakhir = sekarang;
            try { localStorage.setItem(kunci, String(sekarang)); } catch (err) {}
        }
        ['mousemove', 'keydown', 'click', 'scroll', 'touchstart'].forEach(function (ev) {
            window.addEventListener(ev, tandai, { passive: true });
        });

        function aktifTerakhir() {
            var t = terakhir;
            try { t = Math.max(t, Number(localStorage.getItem(kunci)) || 0); } catch (err) {}
            return t;
        }

        setInterval(function () {
            if (keluar) { return; }
            var t = aktifTerakhir();

            if (Date.now() - t >= batas) {
                keluar = true;
                form.submit();
                return;
            }
            // selama pengguna aktif, jaga sesi server tetap hidup (setiap 4 menit)
            if (t > sudahPing && Date.now() - sudahPing >= 4 * 60 * 1000) {
                sudahPing = Date.now();
                fetch(form.dataset.ping, {
                    method: 'POST', credentials: 'same-origin',
                    headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' }
                }).catch(function () {});
            }
        }, 5000);
    }

    var idleForm = document.getElementById('form-idle');
    if (idleForm) { mulaiIdle(idleForm); }
})();