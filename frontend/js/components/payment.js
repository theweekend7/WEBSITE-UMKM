// ===== PAYMENT.JS =====
// Handles: checkout customer & verifikasi kasir

// ===== CHECKOUT: render ringkasan =====
async function renderRingkasanCheckout() {
  const container = document.getElementById("ringkasan-order");
  const totalEl   = document.getElementById("total-checkout");
  if (!container) return;

  const data = await fetchAPI("routes/keranjang.php");
  if (!data || data.status !== "success" || data.data.length === 0) {
    container.innerHTML = "<p>Keranjang kosong. <a href='keranjang.html'>Kembali</a></p>";
    return;
  }

  let total = 0;
  container.innerHTML = "";
  data.data.forEach((item) => {
    const sub = item.harga * item.jumlah;
    total += sub;
    container.innerHTML += `
      <div class="ringkasan-item">
        <span>${item.nama} x${item.jumlah}</span>
        <span>${formatRupiah(sub)}</span>
      </div>
    `;
  });
  if (totalEl) totalEl.textContent = formatRupiah(total);
}

// ===== CHECKOUT: preview bukti =====
const inputBukti = document.getElementById("bukti-transfer");
if (inputBukti) {
  inputBukti.addEventListener("change", () => {
    const file    = inputBukti.files[0];
    const preview = document.getElementById("preview-bukti");
    if (file && preview) {
      preview.src = URL.createObjectURL(file);
      preview.style.display = "block";
    }
  });
}

// ===== CHECKOUT: submit =====
const btnCheckout = document.getElementById("btn-submit-checkout");
if (btnCheckout) {
  btnCheckout.addEventListener("click", async () => {
    const metode       = document.getElementById("metode-bayar")?.value;
    const namaPengirim = document.getElementById("nama-pengirim")?.value.trim();
    const buktiFile    = document.getElementById("bukti-transfer")?.files[0];
    const catatan      = document.getElementById("catatan")?.value.trim();

    if (!namaPengirim || !buktiFile) {
      alert("Nama pengirim dan bukti transfer wajib diisi!");
      return;
    }

    const formData = new FormData();
    formData.append("metode",        metode);
    formData.append("nama_pengirim", namaPengirim);
    formData.append("bukti_transfer", buktiFile);
    formData.append("catatan",       catatan);

    try {
      const res  = await fetch(`${BASE_URL}/routes/order.php?action=checkout`, {
        method: "POST",
        credentials: "include",
        body: formData,
      });
      const data = await res.json();
      if (data.status === "success") {
        alert("Order berhasil! Menunggu verifikasi kasir.");
        window.location.href = "riwayat-order.html";
      } else {
        alert(data.message || "Checkout gagal.");
      }
    } catch (err) {
      alert("Terjadi kesalahan saat checkout.");
    }
  });
}

// ===== VERIFIKASI KASIR =====
let selectedPembayaranId = null;

async function renderVerifikasi() {
  const tbody = document.getElementById("tbody-verifikasi");
  if (!tbody) return;

  const data = await fetchAPI("routes/pembayaran.php?status=menunggu");
  if (!data || data.status !== "success") return;

  if (data.data.length === 0) {
    tbody.innerHTML = "<tr><td colspan='7' style='text-align:center;'>Tidak ada pembayaran menunggu verifikasi.</td></tr>";
    return;
  }

  tbody.innerHTML = "";
  data.data.forEach((p) => {
    tbody.innerHTML += `
      <tr>
        <td>${p.kode_order}</td>
        <td>${p.customer}</td>
        <td>${formatRupiah(p.total_harga)}</td>
        <td>${p.metode}</td>
        <td>${p.bank || "-"}</td>
        <td><button class="btn-detail" onclick="lihatBukti(${p.id}, '${p.nama_pengirim}', ${p.jumlah_bayar}, '${p.bukti_transfer}')">Lihat</button></td>
        <td></td>
      </tr>
    `;
  });
}

function lihatBukti(id, nama, jumlah, bukti) {
  selectedPembayaranId = id;
  document.getElementById("nama-pengirim").textContent = nama;
  document.getElementById("jumlah-bayar").textContent  = formatRupiah(jumlah);
  document.getElementById("img-bukti").src = `${BASE_URL}/public/uploads/bukti-transfer/${bukti}`;
  document.getElementById("modal-bukti").style.display = "flex";
}

function tutupModal() {
  document.getElementById("modal-bukti").style.display = "none";
  selectedPembayaranId = null;
}

const btnVerif = document.getElementById("btn-verif");
if (btnVerif) {
  btnVerif.addEventListener("click", async () => {
    if (!selectedPembayaranId) return;
    const data = await fetchAPI(`routes/pembayaran.php?id=${selectedPembayaranId}`, {
      method: "PUT",
      body: JSON.stringify({ status: "verified" }),
    });
    if (data?.status === "success") {
      tutupModal();
      renderVerifikasi();
    }
  });
}

const btnTolak = document.getElementById("btn-tolak");
if (btnTolak) {
  btnTolak.addEventListener("click", async () => {
    if (!selectedPembayaranId) return;
    const data = await fetchAPI(`routes/pembayaran.php?id=${selectedPembayaranId}`, {
      method: "PUT",
      body: JSON.stringify({ status: "ditolak" }),
    });
    if (data?.status === "success") {
      tutupModal();
      renderVerifikasi();
    }
  });
}

// Init
renderRingkasanCheckout();
renderVerifikasi();
