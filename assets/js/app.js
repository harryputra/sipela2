// assets/js/app.js
document.addEventListener('DOMContentLoaded', () => {
  const setuju   = document.getElementById('setuju');
  const btnKirim = document.getElementById('btnKirim');
  const form     = document.getElementById('formDaftar');

  if (!form) return; // skrip hanya berjalan di halaman yang memiliki formulir

  // Tombol aktif hanya jika kotak persetujuan dicentang
  setuju.addEventListener('change', () => {
    btnKirim.disabled = !setuju.checked;
  });

  // Validasi sisi klien sebelum dikirim
  form.addEventListener('submit', (e) => {
    if (!form.checkValidity()) {
      e.preventDefault();
      form.classList.add('was-validated');
      return;
    }
    btnKirim.disabled = true;
    btnKirim.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengirim...';
  });
});

// Tombol "Kirim ke Email" berubah ke keadaan memuat setelah diklik (subbab 2.6)
document.addEventListener('DOMContentLoaded', () => {
  const btnEmail = document.getElementById('btnEmail');
  if (!btnEmail) return;

  btnEmail.addEventListener('click', () => {
    btnEmail.classList.add('disabled');
    btnEmail.setAttribute('aria-disabled', 'true');
    btnEmail.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengirim...';
  });
});
