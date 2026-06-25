(function () {
    'use strict';

    var form = document.getElementById('ppdb-form');
    if (!form) return;

    var submitBtn = document.getElementById('ppdb-submit');
    var submitText = document.getElementById('ppdb-submit-text');
    var spinner = document.getElementById('ppdb-spinner');
    var messageEl = document.getElementById('ppdb-message');

    function showMessage(text, type) {
        messageEl.textContent = text;
        messageEl.className = 'px-lg py-sm rounded-full font-body text-body text-center ' +
            (type === 'success'
                ? 'bg-green-100 text-green-800'
                : 'bg-red-100 text-red-800');
        messageEl.classList.remove('hidden');
    }

    function clearMessage() {
        messageEl.className = 'hidden';
        messageEl.textContent = '';
    }

    function setLoading(loading) {
        submitBtn.disabled = loading;
        submitText.textContent = loading ? 'Mengirim...' : 'Daftar Sekarang';
        spinner.classList.toggle('hidden', !loading);
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearMessage();

        var namaLengkap = document.getElementById('nama_lengkap').value.trim();
        var nisn = document.getElementById('nisn').value.trim();
        var asalSekolah = document.getElementById('asal_sekolah').value.trim();
        var noTelepon = document.getElementById('no_telepon').value.trim();

        // Client-side validation.
        if (namaLengkap.length < 3) {
            showMessage('Nama lengkap minimal 3 karakter.', 'error');
            return;
        }
        if (!/^\d{10}$/.test(nisn)) {
            showMessage('NISN harus 10 digit angka.', 'error');
            return;
        }
        if (asalSekolah.length < 2) {
            showMessage('Asal sekolah wajib diisi.', 'error');
            return;
        }
        if (!/^0\d{8,12}$/.test(noTelepon)) {
            showMessage('Nomor HP harus diawali 0 (9-13 digit).', 'error');
            return;
        }

        setLoading(true);

        var nonceField = form.querySelector('input[name="ppdb_nonce"]');
        var nonce = nonceField ? nonceField.value : '';

        var body = new FormData();
        body.append('nama_lengkap', namaLengkap);
        body.append('nisn', nisn);
        body.append('asal_sekolah', asalSekolah);
        body.append('no_telepon', noTelepon);
        body.append('ppdb_nonce', nonce);

        fetch(PPDB.ajaxUrl, {
            method: 'POST',
            headers: {
                'X-WP-Nonce': PPDB.wpRestNonce
            },
            body: body
        })
        .then(function (res) {
            return res.json();
        })
        .then(function (data) {
            setLoading(false);
            if (data.success) {
                showMessage(data.message, 'success');
                form.reset();
            } else {
                showMessage(data.message || 'Terjadi kesalahan.', 'error');
            }
        })
        .catch(function () {
            setLoading(false);
            showMessage('Gagal terhubung ke server. Silakan coba lagi.', 'error');
        });
    });
})();
