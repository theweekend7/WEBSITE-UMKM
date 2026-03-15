// ===== KONFIGURASI =====
const BASE_URL = "http://localhost/buisjajan_v2/backend";

// ===== FETCH API WRAPPER =====
async function fetchAPI(endpoint, options = {}) {
  try {
    const res = await fetch(`${BASE_URL}/${endpoint}`, {
      headers: { "Content-Type": "application/json" },
      credentials: "include",
      ...options,
    });
    return await res.json();
  } catch (err) {
    console.error("Fetch error:", err);
    return null;
  }
}

// ===== FORMAT RUPIAH =====
function formatRupiah(angka) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0,
  }).format(angka);
}

// ===== FORMAT TANGGAL =====
function formatTanggal(dateStr) {
  return new Date(dateStr).toLocaleString("id-ID", {
    day: "2-digit", month: "short", year: "numeric",
    hour: "2-digit", minute: "2-digit",
  });
}

// ===== BADGE STATUS =====
function badgeStatus(status) {
  const map = {
    menunggu_pembayaran: ["warning", "Menunggu Bayar"],
    dibayar:             ["info",    "Dibayar"],
    diproses:            ["info",    "Diproses"],
    selesai:             ["success", "Selesai"],
    dibatalkan:          ["danger",  "Dibatalkan"],
    menunggu:            ["warning", "Menunggu"],
    verified:            ["success", "Verified"],
    ditolak:             ["danger",  "Ditolak"],
  };
  const [type, label] = map[status] || ["info", status];
  return `<span class="badge badge-${type}">${label}</span>`;
}

// ===== LOGOUT =====
const btnLogout = document.getElementById("btn-logout");
if (btnLogout) {
  btnLogout.addEventListener("click", async (e) => {
    e.preventDefault();
    await fetchAPI("routes/auth.php?action=logout");
    window.location.href = "/buisjajan_v2/frontend/pages/auth/login.html";
  });
}

// ===== UPDATE CART COUNT DI NAVBAR =====
async function updateCartCount() {
  const el = document.getElementById("cart-count");
  if (!el) return;
  const data = await fetchAPI("routes/keranjang.php");
  if (data && data.status === "success") {
    el.textContent = data.data.length;
  }
}
updateCartCount();
