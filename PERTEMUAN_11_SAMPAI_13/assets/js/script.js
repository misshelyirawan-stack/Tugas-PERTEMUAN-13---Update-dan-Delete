// assets/js/script.js
// === VALIDASI FORM REGISTER ===
function validasiRegister() {
    const nama = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const alamat = document.getElementById('address').value.trim();
    
    if (nama === '') {
        tampilkanError('nameError', 'Nama tidak boleh kosong!');
        return false;
    }
    if (!validEmail(email)) {
        tampilkanError('emailError', 'Format email tidak valid!');
        return false;
    }
    if (alamat.length < 10) {
        tampilkanError('addressError', 'Alamat minimal 10 karakter!');
        return false;
    }
        return true; // form boleh dikirim
}

// === VALIDASI EMAIL ===
function validEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// === TAMPILKAN PESAN ERROR ===
function tampilkanError(idElemen, pesan) {
    const el = document.getElementById(idElemen);
    if (el) {
        el.textContent = pesan;
        el.style.display = 'block';
    }
}

// === BERSIHKAN SEMUA PESAN ERROR FIELD ===
function bersihkanError() {
    document.querySelectorAll('.field-error').forEach(function (el) {
        el.textContent = '';
        el.style.display = 'none';
    });
}
// === VALIDASI FORM EDIT (Latihan 3 + Latihan 1) ===
function validasiEdit() {
    bersihkanError();
    let valid = true;

    const nama     = document.getElementById('name').value.trim();
    const email    = document.getElementById('email').value.trim();
    const alamat   = document.getElementById('address').value.trim();
    const passBaru = document.getElementById('new_password').value;

    if (nama.length < 3 || nama.length > 100) {
        tampilkanError('nameError', 'Nama harus antara 3 sampai 100 karakter!');
        valid = false;
    }
    if (!validEmail(email)) {
        tampilkanError('emailError', 'Format email tidak valid!');
        valid = false;
    }
    if (alamat.length < 10) {
        tampilkanError('addressError', 'Alamat minimal 10 karakter!');
        valid = false;
    }
    // Password baru hanya dicek kalau diisi
    if (passBaru !== '' &&
        (passBaru.length < 8 || !/[A-Za-z]/.test(passBaru) || !/[0-9]/.test(passBaru))) {
        tampilkanError('passwordError', 'Password minimal 8 karakter, harus ada huruf dan angka!');
        valid = false;
    }
    return valid;
}

// === KONFIRMASI HAPUS ===
function konfirmasiHapus(id) {
    if (confirm('Yakin ingin menghapus data ini?')) {
        window.location.href = 'hapus.php?id=' + id;
    }
}

// === TOGGLE PASSWORD VISIBILITY ===
function togglePassword(idInput, idIcon) {
    const input = document.getElementById(idInput);
    const icon = document.getElementById(idIcon);
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = '🙈';
    } else {
        input.type = 'password';
        icon.textContent = '👁️';
    }
}

// === AUTO HILANGKAN ALERT SETELAH 4 DETIK ===
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
        setTimeout(() => alert.remove(), 500);
        }, 4000);
    });
});

// === VALIDASI FORM EDIT ===
function validasiEdit() {
const nama = document.getElementById('name').value.trim();
const email = document.getElementById('email').value.trim();
const alamat = document.getElementById('address').value.trim();
if (nama === '') {
alert('Nama tidak boleh kosong!');
document.getElementById('name').focus();
return false;
}
if (!validEmail(email)) {
alert('Format email tidak valid!');
document.getElementById('email').focus();
return false;
}
if (alamat.length < 5) {
alert('Alamat terlalu pendek!');
document.getElementById('address').focus();
return false;
}
return true;
}
// === VALIDASI FORMAT EMAIL ===
function validEmail(email) {
const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
return re.test(email);
}
// === HIGHLIGHT BARIS TABEL SAAT HOVER ===
document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('table tbody tr');
        rows.forEach(function(row) {
        row.addEventListener('mouseenter', function() {this.style.backgroundColor = '#e8f4fd';
});
        row.addEventListener('mouseleave', function() {this.style.backgroundColor = '';
});
    });
});