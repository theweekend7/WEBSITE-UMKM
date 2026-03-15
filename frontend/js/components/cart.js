// ===== CART.JS =====
// Handles: tambah ke keranjang, render katalog, render keranjang

const BASE_URL = "http://localhost/buisjajan_v2/backend";

// ===== RENDER KATALOG =====
async function renderKatalog() {
  const grid = document.getElementById("produk-grid");
  if (!grid) return;

  const data = await fetchAPI("routes/produk.php");
  if (!data || data.status !== "success") {
    grid.innerHTML = "<p>Gagal memuat produk.</p>";
    return;
  }

  grid.innerHTML = "";
  data.data.forEach((p) => {
    const card = document.createElement("div");
    card.className = "product-card";
    card.innerHTML = `
      <img src="${p.gambar ? BASE_URL + '/public/uploads/images/' + p.gambar : '../../assets/images/placeholder.png'}" alt="${p.nama}" />
      <div class="card-body">
        <h3>${p.nama}</h3>
        <p class="stok">Stok: ${p.stok}</p>
        <p class="price">${formatRupiah(p.harga)}</p>
        <button class="btn-add" data-id="${p.id}" ${p.stok < 1 ? "disabled" : ""}>
          ${p.stok < 1 ? "Habis" : "+ Keranjang"}
        </button>
      </div>
    `;
    grid.appendChild(card);
  });

  // Event: tambah ke keranjang
  document.querySelectorAll(".btn-add").forEach((btn) => {
    btn.addEventListener("click", () => tambahKeKeranjang(btn.dataset.id));
  });
}

// ===== TAMBAH KE KERANJANG =====
async function tambahKeKeranjang(produkId) {
  const data = await fetchAPI("routes/keranjang.php", {
    method: "POST",
    body: JSON.stringify({ produk_id: produkId, jumlah: 1 }),
  });

  const toast = document.getElementById("toast");
  if (data && data.status === "success") {
    if (toast) { toast.style.display = "block"; setTimeout(() => toast.style.display = "none", 2000); }
    updateCartCount();
  } else {
    alert(data?.message || "Gagal menambahkan ke keranjang.");
  }
}

// ===== RENDER KERANJANG =====
async function renderKeranjang() {
  const tbody = document.getElementById("tbody-keranjang");
  const totalEl = document.getElementById("grand-total");
  const kosongEl = document.getElementById("keranjang-kosong");
  const isiEl    = document.getElementById("keranjang-isi");
  if (!tbody) return;

  const data = await fetchAPI("routes/keranjang.php");
  if (!data || data.status !== "success" || data.data.length === 0) {
    if (kosongEl) kosongEl.style.display = "block";
    if (isiEl)    isiEl.style.display    = "none";
    return;
  }

  let grandTotal = 0;
  tbody.innerHTML = "";
  data.data.forEach((item) => {
    const subtotal = item.harga * item.jumlah;
    grandTotal += subtotal;
    tbody.innerHTML += `
      <tr>
        <td>${item.nama}</td>
        <td>${formatRupiah(item.harga)}</td>
        <td>
          <div class="qty-control">
            <button onclick="ubahJumlah(${item.id}, ${item.jumlah - 1})">−</button>
            <span>${item.jumlah}</span>
            <button onclick="ubahJumlah(${item.id}, ${item.jumlah + 1})">+</button>
          </div>
        </td>
        <td>${formatRupiah(subtotal)}</td>
        <td><button class="btn-delete" onclick="hapusDariKeranjang(${item.id})">🗑</button></td>
      </tr>
    `;
  });
  if (totalEl) totalEl.textContent = formatRupiah(grandTotal);
}

// ===== UBAH JUMLAH =====
async function ubahJumlah(keranjangId, jumlahBaru) {
  if (jumlahBaru < 1) { hapusDariKeranjang(keranjangId); return; }
  await fetchAPI(`routes/keranjang.php?id=${keranjangId}`, {
    method: "PUT",
    body: JSON.stringify({ jumlah: jumlahBaru }),
  });
  renderKeranjang();
  updateCartCount();
}

// ===== HAPUS DARI KERANJANG =====
async function hapusDariKeranjang(keranjangId) {
  await fetchAPI(`routes/keranjang.php?id=${keranjangId}`, { method: "DELETE" });
  renderKeranjang();
  updateCartCount();
}

// Init
renderKatalog();
renderKeranjang();
