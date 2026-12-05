document.addEventListener('DOMContentLoaded', function () {
    let cart = [];

    const searchInput    = document.getElementById('searchProduct');
    const categoryFilter = document.getElementById('filterCategory');
    const productItems   = document.querySelectorAll('.product-item-col');
    const cartTableBody  = document.getElementById('cartTableBody');
    const totalDisplay   = document.getElementById('totalHargaDisplay');
    const bayarInput     = document.getElementById('inputBayar');
    const kembalianDisp  = document.getElementById('kembalianDisplay');
    const btnCheckout    = document.getElementById('btnCheckout');
    const btnClearCart   = document.getElementById('btnClearCart');

    function formatRupiah(angka) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
    }

    // Filter Produk berdasarkan Nama/Kode dan Kategori
    function filterProducts() {
        const keyword = searchInput.value.toLowerCase().trim();
        const catId   = categoryFilter.value;

        productItems.forEach(col => {
            const name = col.dataset.name.toLowerCase();
            const code = col.dataset.code.toLowerCase();
            const cat  = col.dataset.category;

            const matchText = name.includes(keyword) || code.includes(keyword);
            const matchCat  = catId === '' || cat === catId;

            col.style.display = (matchText && matchCat) ? '' : 'none';
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterProducts);
    if (categoryFilter) categoryFilter.addEventListener('change', filterProducts);

    // Tambah Produk ke Keranjang
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', function () {
            const id    = parseInt(this.dataset.id);
            const name  = this.dataset.name;
            const price = parseFloat(this.dataset.price);
            const stock = parseInt(this.dataset.stock);

            const existing = cart.find(item => item.id === id);

            if (existing) {
                if (existing.qty + 1 > stock) {
                    alert(`Stok "${name}" maksimal ${stock}!`);
                    return;
                }
                existing.qty += 1;
            } else {
                if (stock < 1) {
                    alert(`Stok "${name}" habis!`);
                    return;
                }
                cart.push({ id, name, price, stock, qty: 1 });
            }

            renderCart();
        });
    });

    // Render Keranjang & Hitung Total
    function renderCart() {
        cartTableBody.innerHTML = '';
        let total = 0;

        if (cart.length === 0) {
            cartTableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Belum ada produk dipilih. Klik produk di sebelah kiri.
                    </td>
                </tr>`;
        } else {
            cart.forEach((item, index) => {
                const subtotal = item.price * item.qty;
                total += subtotal;

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>
                        <div class="fw-semibold small">${item.name}</div>
                        <small class="text-muted">${formatRupiah(item.price)}</small>
                    </td>
                    <td style="width: 105px;">
                        <div class="input-group input-group-sm">
                            <button class="btn btn-outline-secondary btn-dec" data-index="${index}" type="button">-</button>
                            <input type="text" class="form-control text-center px-1" value="${item.qty}" readonly>
                            <button class="btn btn-outline-secondary btn-inc" data-index="${index}" type="button">+</button>
                        </div>
                    </td>
                    <td class="text-end fw-semibold small">${formatRupiah(subtotal)}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-link text-danger p-0 btn-del" data-index="${index}" title="Hapus">
                            &times;
                        </button>
                    </td>
                `;
                cartTableBody.appendChild(row);
            });
        }

        totalDisplay.dataset.total = total;
        totalDisplay.textContent = formatRupiah(total);
        hitungKembalian();
        attachCartEvents();
    }

    function attachCartEvents() {
        document.querySelectorAll('.btn-inc').forEach(btn => {
            btn.addEventListener('click', function () {
                const idx = parseInt(this.dataset.index);
                if (cart[idx].qty < cart[idx].stock) {
                    cart[idx].qty += 1;
                    renderCart();
                } else {
                    alert('Jumlah melebihi stok tersedia!');
                }
            });
        });

        document.querySelectorAll('.btn-dec').forEach(btn => {
            btn.addEventListener('click', function () {
                const idx = parseInt(this.dataset.index);
                if (cart[idx].qty > 1) {
                    cart[idx].qty -= 1;
                } else {
                    cart.splice(idx, 1);
                }
                renderCart();
            });
        });

        document.querySelectorAll('.btn-del').forEach(btn => {
            btn.addEventListener('click', function () {
                const idx = parseInt(this.dataset.index);
                cart.splice(idx, 1);
                renderCart();
            });
        });
    }

    // Hitung Kembalian Otomatis
    function hitungKembalian() {
        const total = parseFloat(totalDisplay.dataset.total || 0);
        const bayar = parseFloat(bayarInput.value || 0);
        const kembalian = bayar - total;

        if (kembalian >= 0 && total > 0) {
            kembalianDisp.textContent = formatRupiah(kembalian);
            kembalianDisp.classList.remove('text-danger');
            kembalianDisp.classList.add('text-success');
        } else {
            kembalianDisp.textContent = bayar > 0 ? 'Kurang ' + formatRupiah(Math.abs(kembalian)) : 'Rp 0';
            kembalianDisp.classList.remove('text-success');
            kembalianDisp.classList.add('text-danger');
        }
    }

    if (bayarInput) {
        bayarInput.addEventListener('input', hitungKembalian);
    }

    // Tombol Uang Pas
    const btnUangPas = document.getElementById('btnUangPas');
    if (btnUangPas) {
        btnUangPas.addEventListener('click', function () {
            const total = parseFloat(totalDisplay.dataset.total || 0);
            bayarInput.value = total;
            hitungKembalian();
        });
    }

    // Kosongkan Keranjang
    if (btnClearCart) {
        btnClearCart.addEventListener('click', function () {
            cart = [];
            bayarInput.value = '';
            renderCart();
        });
    }

    // Proses Simpan Transaksi ke Backend Laravel
    if (btnCheckout) {
        btnCheckout.addEventListener('click', async function () {
            const total  = parseFloat(totalDisplay.dataset.total || 0);
            const bayar  = parseFloat(bayarInput.value || 0);
            const metode = document.getElementById('metodePembayaran').value;

            if (cart.length === 0) {
                alert('Keranjang belanja masih kosong!');
                return;
            }

            if (bayar < total) {
                alert('Jumlah uang bayar kurang dari total belanja!');
                bayarInput.focus();
                return;
            }

            btnCheckout.disabled = true;
            btnCheckout.textContent = 'Memproses...';

            try {
                const response = await fetch(btnCheckout.dataset.url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        items: cart.map(i => ({ id: i.id, qty: i.qty })),
                        bayar: bayar,
                        metode_pembayaran: metode
                    })
                });

                const result = await response.json();

                if (response.ok && result.status === 'success') {
                    window.location.href = result.redirect_url;
                } else {
                    alert(result.message || 'Gagal menyimpan transaksi.');
                    btnCheckout.disabled = false;
                    btnCheckout.textContent = 'Proses & Cetak Struk';
                }
            } catch (error) {
                alert('Terjadi kesalahan jaringan saat memproses transaksi.');
                btnCheckout.disabled = false;
                btnCheckout.textContent = 'Proses & Cetak Struk';
            }
        });
    }
});