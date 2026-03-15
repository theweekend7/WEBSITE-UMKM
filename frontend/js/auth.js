const BASE_URL = "http://localhost/buisjajan_v2/backend";
const btnLogin = document.getElementById("btn-login");
if (btnLogin) {
  btnLogin.addEventListener("click", async () => {
    const email    = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();
    const errorMsg = document.getElementById("error-msg");

    // Valid
    if (!email || !password) {
      showError(errorMsg, "Email dan password tidak boleh kosong.");
      return;
    }

    try {
      const res  = await fetch(`${BASE_URL}/routes/auth.php?action=login`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({ email, password }),
      });
      const data = await res.json();

      if (data.status === "success") {
        // Redirect berdasarkan role
        const role = data.data.role;
        if      (role === "admin")    window.location.href = "../admin/dashboard.html";
        else if (role === "kasir")    window.location.href = "../kasir/dashboard.html";
        else if (role === "customer") window.location.href = "../customer/home.html";
      } else {
        showError(errorMsg, data.message || "Email atau password salah.");
      }
    } catch (err) {
      showError(errorMsg, "Terjadi kesalahan. Coba lagi.");
    }
  });
}

// ============================================================
//  REGISTER
// ============================================================
const btnRegister = document.getElementById("btn-register");
if (btnRegister) {
  btnRegister.addEventListener("click", async () => {
    const username        = document.getElementById("username").value.trim();
    const email           = document.getElementById("email").value.trim();
    const password        = document.getElementById("password").value.trim();
    const confirmPassword = document.getElementById("confirm-password").value.trim();
    const errorMsg        = document.getElementById("error-msg");
    const successMsg      = document.getElementById("success-msg");

    // Sembunyikan pesan lama
    errorMsg.style.display   = "none";
    successMsg.style.display = "none";

    // Validasi
    if (!username || !email || !password || !confirmPassword) {
      showError(errorMsg, "Semua field wajib diisi.");
      return;
    }
    if (username.length < 3) {
      showError(errorMsg, "Username minimal 3 karakter.");
      return;
    }
    if (!isValidEmail(email)) {
      showError(errorMsg, "Format email tidak valid.");
      return;
    }
    if (password.length < 6) {
      showError(errorMsg, "Password minimal 6 karakter.");
      return;
    }
    if (password !== confirmPassword) {
      showError(errorMsg, "Password dan konfirmasi password tidak cocok.");
      return;
    }

    // Disable tombol saat proses
    btnRegister.disabled    = true;
    btnRegister.textContent = "Mendaftar...";

    try {
      const res  = await fetch(`${BASE_URL}/routes/auth.php?action=register`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({ username, email, password }),
      });
      const data = await res.json();

      if (data.status === "success") {
        successMsg.textContent  = "Akun berhasil dibuat! Mengarahkan ke halaman login...";
        successMsg.style.display = "block";
        setTimeout(() => {
          window.location.href = "login.html";
        }, 2000);
      } else {
        showError(errorMsg, data.message || "Pendaftaran gagal. Coba lagi.");
      }
    } catch (err) {
      showError(errorMsg, "Terjadi kesalahan. Coba lagi.");
    } finally {
      btnRegister.disabled    = false;
      btnRegister.textContent = "Daftar Sekarang";
    }
  });
}
function showError(el, msg) {
  el.textContent  = msg;
  el.style.display = "block";
}

function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}