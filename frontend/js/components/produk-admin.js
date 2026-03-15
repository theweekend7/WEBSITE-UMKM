const BASE_URL = "http://localhost/buisjajan_v2/backend";
let selectedProdukId = null;

async function renderProduk() {
  const tbody = document.getElementById("tbody-produk");
  const data  = await fetchAPI("routes/produk.php");

  if (!data || data.status !== "success") {
    tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; color:red;">Gagal memuat data produk.</td></tr>`;
    return;
  }

  if (data.data.length === 0) {
    tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;">Belum ada produk. Tambahkan sekarang!</td></tr>`;
    return;
  }

  tbody.innerHTML = "";
  data.data.forEach((p, i) => {
    const gambarSrc = p.gambar
      ? `${BASE_URL}/public/uploads/images/${p.gambar}`
      : "../../assets/images/placeholder.png";

    tbody.innerHTML += `
      <tr>
        <td>${i + 1}</td>
        <td>
          <img src="${gambarSrc}" alt="${p.nama}"
            style="width:56px; height:56px; object-fit:cover; border-radius:8px; background:#f0f0f0;" />
        </td>
        <td><strong>${p.nama}</strong></td>
        <td style="max-width:200px; color:#888; font-size:13px;">${p.deskripsi || '-'}</td>
        <td>${formatRupiah(p.harga)}</td>
        <td>
          <span style="font-weight:600; color:${p.stok < 5 ? '#e74c3c' : '#27ae60'}">
            ${p.stok} ${p.stok < 5 ? '⚠️' : ''}
          </span>
        </td>
        <td>
          <button class="btn-edit"   onclick="bukaModalEdit(${p.id}, '${p.nama}', '${p.deskripsi || ''}', ${p.harga}, ${p.stok})">✏️ Edit</button>
          <button class="btn-delete" onclick="konfirmasiHapus(${p.id}, '${p.nama}')">🗑️ Hapus</button>
        </td>
      </tr>
    `;
  });
}
function bukaModalTambah() {
  selectedProdukId = null;
  document.getElementById("modal-title").textContent    = "Tambah Produk";
  document.getElementById("btn-simpan-produk").textContent = "Simpan";
  document.getElementById("produk-id").value  = "";
  document.getElementById("nama").value       = "";
  document.getElementById("deskripsi").value  = "";
  document.getElementById("harga").value      = "";
  document.getElementById("stok").value       = "";
  document.getElementById("gambar").value     = "";
  document.getElementById("preview-gambar").style.display = "none";
  document.getElementById("modal-error").style.display   = "none";
  document.getElementById("modal-produk").style.display  = "flex";
}

function bukaModalEdit(id, nama, deskripsi, harga, stok) {
  selectedProdukId = id;
  document.getElementById("modal-title").textContent       = "Edit Produk";
  document.getElementById("btn-simpan-produk").textContent = "Update";
  document.getElementById("produk-id").value  = id;
  document.getElementById("nama").value       = nama;
  document.getElementById("deskripsi").value  = deskripsi;
  document.getElementById("harga").value      = harga;
  document.getElementById("stok").value       = stok;
  document.getElementById("gambar").value     = "";
  document.getElementById("preview-gambar").style.display = "none";
  document.getElementById("modal-error").style.display   = "none";
  document.getElementById("modal-produk").style.display  = "flex";
}

function tutupModal() {
  document.getElementById("modal-produk").style.display = "none";
  selectedProdukId = null;
}
document.getElementById("gambar").addEventListener("change", function () {
  const file    = this.files[0];
  const preview = document.getElementById("preview-gambar");
  if (file) {
    preview.src          = URL.createObjectURL(file);
    preview.style.display = "block";
  }
});

// ============================================================
//  SIMPAN (TAMBAH / EDIT)
// ============================================================
document.getElementById("btn-simpan-produk").addEventListener("click", async () => {
  const nama      = document.getElementById("nama").value.trim();
  const deskripsi = document.getElementById("deskripsi").value.trim();
  const harga     = document.getElementById("harga").value;
  const stok      = document.getElementById("stok").value;
  const gambarFile = document.getElementById("gambar").files[0];
  const errorEl   = document.getElementById("modal-error");

  // Validasi
  if (!nama) {
    errorEl.textContent   = "Nama produk wajib diisi.";
    errorEl.style.display = "block";
    return;
  }
  if (!harga || harga <= 0) {
    errorEl.textContent   = "Harga produk wajib diisi dan harus lebih dari 0.";
    errorEl.style.display = "block";
    return;
  }
  if (stok === "" || stok < 0) {
    errorEl.textContent   = "Stok produk wajib diisi.";
    errorEl.style.display = "block";
    return;
  }

  errorEl.style.display = "none";

  // Gunakan FormData agar bisa kirim file gambar
  const formData = new FormData();
  formData.append("nama",      nama);
  formData.append("deskripsi", deskripsi);
  formData.append("harga",     harga);
  formData.append("stok",      stok);
  if (gambarFile) formData.append("gambar", gambarFile);

  try {
    let url, method;

    if (selectedProdukId) {
      // Mode EDIT
      url    = `${BASE_URL}/routes/produk.php?id=${selectedProdukId}`;
      method = "POST"; // pakai POST + _method override karena FormData tidak support PUT native
      formData.append("_method", "PUT");
    } else {
      // Mode TAMBAH
      url    = `${BASE_URL}/routes/produk.php`;
      method = "POST";
    }

    const res  = await fetch(url, { method, credentials: "include", body: formData });
    const data = await res.json();

    if (data.status === "success") {
      tutupModal();
      renderProduk();
    } else {
      errorEl.textContent   = data.message || "Gagal menyimpan produk.";
      errorEl.style.display = "block";
    }
  } catch (err) {
    errorEl.textContent   = "Terjadi kesalahan. Coba lagi.";
    errorEl.style.display = "block";
  }
});

// ============================================================
//  HAPUS
// ============================================================
function konfirmasiHapus(id, nama) {
  selectedProdukId = id;
  document.getElementById("nama-hapus").textContent    = nama;
  document.getElementById("modal-hapus").style.display = "flex";
}

document.getElementById("btn-konfirm-hapus").addEventListener("click", async () => {
  if (!selectedProdukId) return;

  const data = await fetchAPI(`routes/produk.php?id=${selectedProdukId}`, { method: "DELETE" });

  if (data && data.status === "success") {
    document.getElementById("modal-hapus").style.display = "none";
    selectedProdukId = null;
    renderProduk();
  } else {
    alert(data?.message || "Gagal menghapus produk.");
  }
});

// ============================================================
//  INIT
// ============================================================
renderProduk();