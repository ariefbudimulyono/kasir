<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Anime ULTRA PRO (Kawaii Edition)</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
    <style>
        :root {
            --primary: #ff9ff3;
            --secondary: #54a0ff;
            --bg-gradient: linear-gradient(135deg, #ff9ff3, #54a0ff);
            --accent: #feca57;
        }

        body { cursor: url('https://cur.cursors-4u.net/anime/ani-12/ani1159.cur'), auto !important; }

        body.dark-mode { background: #2c3e50; color: #ecf0f1; }
        body.dark-mode .sidebar, body.dark-mode header, body.dark-mode .stat-card, 
        body.dark-mode .table-container, body.dark-mode .transaksi-container,
        body.dark-mode #chatbot-box, body.dark-mode .history-container { background: #34495e; color: white; }

        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            margin: 0; padding: 0;
            background: var(--bg-gradient);
            background-attachment: fixed;
            color: #333; transition: 0.3s;
            overflow-x: hidden;
            
        }
        

        @keyframes floating {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        .mascot {
            position: fixed; bottom: 20px; left: 20px; width: 80px;
            z-index: 999; animation: floating 3s ease-in-out infinite; pointer-events: none;
        }

        .container { display: flex; min-height: 100vh; }
        header { background: rgba(255, 255, 255, 0.9); padding: 15px; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-bottom: 3px solid #ff9ff3; display: flex; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; color: #ff6b6b; font-size: 1.8em; text-shadow: 1px 1px #54a0ff; flex: 1; }
        
        #digital-clock { font-weight: bold; color: #54a0ff; background: white; padding: 5px 15px; border-radius: 20px; border: 1px solid #ddd; }

        .sidebar { width: 250px; background: rgba(255, 255, 255, 0.9); padding: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li a { text-decoration: none; color: inherit; font-size: 1.1em; display: flex; align-items: center; padding: 10px; border-radius: 10px; transition: 0.3s; }
        .sidebar ul li a:hover { background: #ff9ff3; transform: scale(1.05) rotate(-2deg); color: white; }
        
        .main { flex: 1; padding: 20px; overflow-y: auto; max-height: 90vh; }
        .stats { display: flex; justify-content: space-around; margin-bottom: 30px; gap: 10px; flex-wrap: wrap; }
        .stat-card { background: rgba(255, 255, 255, 0.9); padding: 20px; border-radius: 15px; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.1); flex: 1; min-width: 150px; position: relative; }
        
        .table-container, .transaksi-container, .history-container { background: rgba(255, 255, 255, 0.9); padding: 20px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }

        .search-box { margin-bottom: 15px; width: 100%; padding: 10px; border-radius: 8px; border: 2px solid #ff9ff3; outline: none; box-sizing: border-box; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #ff9ff3; color: white; }
        
        .stok-low { background-color: #fff0f0 !important; color: #e74c3c; font-weight: bold; animation: pulse 1.5s infinite; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.7; } 100% { opacity: 1; } }

        .prod-img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid var(--primary); }
        
        button { cursor: pointer; border: none; border-radius: 20px; padding: 8px 15px; font-weight: bold; transition: 0.2s; }
        .add-btn { background: #2ecc71; color: white; box-shadow: 0 4px #27ae60; }
        .edit-btn { background: #feca57; color: white; }
        .logout-btn { background: #e74c3c; color: white; width: 100%; margin-top: 10px; }
        
        .form-group { margin-bottom: 15px; display: flex; gap: 10px; flex-wrap: wrap; }
        .form-group input, .form-group select { padding: 10px; border: 2px solid #ddd; border-radius: 15px; flex: 1; min-width: 150px; outline: none; }

        #chatbot-box { position: fixed; bottom: 90px; right: 20px; width: 320px; background: white; border-radius: 20px; display: none; box-shadow: 0 5px 25px rgba(0,0,0,0.3); z-index: 1000; overflow: hidden; border: 3px solid var(--primary); }
        #chat-header { background: var(--primary); color: white; padding: 15px; font-weight: bold; display: flex; justify-content: space-between; }
        #chat-area { height: 200px; overflow-y: auto; padding: 15px; background: #fffaf0; }
        #chat-btn { position: fixed; bottom: 20px; right: 20px; background: var(--primary); color: white; border-radius: 50%; width: 65px; height: 65px; border: 4px solid white; font-size: 28px; z-index: 1000; }
        
        .suggestion-chip { display: inline-block; background: #ffeef8; padding: 5px 10px; border-radius: 15px; font-size: 0.8em; cursor: pointer; margin: 2px; border: 1px solid var(--primary); }

        /* Receipt Style */
        .receipt-pop { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border: 2px solid #333; box-shadow: 0 0 100px rgba(0,0,0,0.5); z-index: 2000; display: none; width: 350px; color: #333 !important; border-radius: 5px; }
        .receipt-pop h4 { text-align: center; border-bottom: 2px dashed #333; margin-top: 0; padding-bottom: 10px; }
        .receipt-footer { border-top: 2px dashed #333; margin-top: 15px; padding-top: 10px; text-align: center; }

       

        /* CSS KHUSUS PRINT */
        @media print {
            body * { visibility: hidden; }
            #receiptBox, #receiptBox * { visibility: visible; }
            #receiptBox { position: absolute; left: 0; top: 0; transform: none; box-shadow: none; border: none; width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <img src="https://api.dicebear.com/7.x/adventurer/svg?seed=Felix" class="mascot" title="Halo Senpai!">

    <header>
        <div id="digital-clock">00:00:00</div>
        <h1><i class="fas fa-cat"></i> FIGURE SHOP <i class="fas fa-heart"></i></h1>
        <div style="width:100px"></div>
    </header>

    <div class="container">
        <aside class="sidebar">
            <button onclick="toggleDarkMode()" style="width:100%; margin-bottom:15px; background: #34495e; color:white"><i class="fas fa-moon"></i> Mode Malam</button>
            <ul>
                <li><a href="#" onclick="playSound()"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="#produk" onclick="playSound()"><i class="fas fa-box-open"></i> Produk</a></li>
                <li><a href="#transaksi" onclick="playSound()"><i class="fas fa-shopping-cart"></i> Kasir Penjualan</a></li>
                <li><a href="#riwayat" onclick="playSound()"><i class="fas fa-history"></i> Riwayat</a></li>
                <li><a href="#" onclick="exportToCSV()"><i class="fas fa-cloud-download-alt"></i> Backup Data</a></li>
            </ul>
            <button class="logout-btn" onclick="logout()"><i class="fas fa-door-open"></i> Kabur (Logout)</button>
        </aside>

        <main class="main">
            <section class="stats">
                <div class="stat-card">
                    
                    <h3>💰 Omzet Senpai</h3>
                    <p id="displayTotalPenjualan" style="font-size: 1.5em; font-weight: bold; color: #2ecc71;">Rp 0</p>
                </div>
                <div class="stat-card">
                    <h3>📦 Total Figure</h3>
                    <p id="displayTotalStok" style="font-size: 1.5em; font-weight: bold; color: #54a0ff;">0</p>
                </div>
                <div class="stat-card">
                    <h3>✨ Diskon Spesial</h3>
                    <p id="active-promo" style="font-size: 1.2em; color: #e67e22;">-</p>
                </div>
            </section>

            <section class="table-container" id="produk">
                <h2><i class="fas fa-magic"></i> Tambahkan Item</h2>
                
                
                <div class="form-group" style="background: rgba(255,255,255,0.5); padding: 15px; border-radius: 15px;">
                    <input type="text" id="newProdName" placeholder="Nama Item">
                    <select id="newProdCat">
                        <option value="Figure">Figure</option>
                        <option value="Boneka">Boneka</option>
                        <option value="Gantungan Kunci">Gantungan Kunci</option>
                    </select>
                    <input type="number" id="newProdPrice" placeholder="Harga (Rp)">
                    <input type="number" id="newProdStock" placeholder="Stok">
                    <input type="text" id="newProdImg" placeholder="URL Foto" oninput="previewImg(this.value)">
                    <div id="imgPrevBox" style="display: flex; align-items: center; gap: 10px;">
                        <button class="add-btn" onclick="addProduct()"><i class="fas fa-plus"></i> Summon!</button>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr><th>Avatar</th><th>Nama Figure</th><th>Harga Satuan</th><th>Sisa Stok</th><th>Opsi</th></tr>
                        </thead>
                        <tbody id="produkTbody"></tbody>
                    </table>
                </div>
            </section>

            <section class="transaksi-container" id="transaksi">
                <h2><i class="fas fa-cash-register"></i> Kasir Pembayaran</h2>
                <form id="formTransaksi">
                    <div class="form-group">
                        <select id="selectProduk" onchange="fillHarga()"></select>
                        <input type="number" id="jumlah" placeholder="Berapa banyak?" oninput="hitungTotal()">
                        <input type="text" id="promoCode" placeholder="Kode Rahasia (DISKON10)" oninput="hitungTotal()">
                    </div>
                    
                    <div style="background: #fff9e6; padding: 15px; border-radius: 20px; border: 2px dashed #feca57;">
                        <h3 id="displayGrandTotal" style="color:#e67e22">Total: Rp 0</h3>
                        <div class="form-group">
                            <input type="number" id="bayar" placeholder="Uang Masuk" oninput="hitungKembalian()">
                            <input type="text" id="kembalian" placeholder="Uang Kembali" readonly style="background:#eee">
                        </div>
                        <button type="submit" class="add-btn" style="width:100%; font-size:1.2em"><i class="fas fa-check-double"></i> Bayar & Cetak Struk!</button>
                    </div>
                </form>
            </section>

            <section class="history-container" id="riwayat">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h2><i class="fas fa-history"></i> Riwayat Penjualan</h2>
                    <button onclick="clearAllHistory()" style="background: #ff7675; color: white; font-size: 0.8em;">
                        <i class="fas fa-trash-alt"></i> Hapus Semua
                    </button>
                </div>
                <div style="max-height: 300px; overflow-y: auto; border: 1px solid #eee; border-radius: 10px;">
                    <table style="font-size: 0.9em;">
                        <thead>
                            <tr>
                                <th>Waktu & Tanggal</th>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="historyTbody"></tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <div id="receiptBox" class="receipt-pop">
        <h4>--- KAWAII RECEIPT ---</h4>
        <p id="receiptDate" style="font-size: 0.9em; text-align: center; margin-bottom: 20px;"></p>
        <div id="receiptContent" style="font-family: 'Courier New', Courier, monospace; line-height: 1.6;"></div>
        <div style="margin-top: 20px; border-top: 2px solid #333; padding-top: 10px;">
            <p id="receiptTotal" style="font-weight: bold; font-size: 1.2em; text-align: right; margin: 0;"></p>
        </div>
        <div class="receipt-footer">
            <p style="font-size: 0.8em; margin: 0;">Terima kasih sudah belanja, Senpai!</p>
            <p style="font-size: 0.7em; color: #666;">Silahkan simpan struk ini sebagai bukti.</p>
        </div>
        <div class="no-print" style="margin-top: 20px; display: flex; gap: 10px;">
            <button onclick="window.print()" style="flex: 1; background: #2ecc71; color: white;"><i class="fas fa-print"></i> Cetak/Simpan</button>
            <button onclick="closeReceipt()" style="flex: 1; background: #333; color: white;">Tutup</button>
        </div>
    </div>

    <button id="chat-btn" onclick="toggleChat()">💬</button>
    <div id="chatbot-box">
        <div id="chat-header"><span>✨ AI-Chan Assistant</span><span onclick="toggleChat()" style="cursor:pointer">✖</span></div>
        <div style="padding:10px; background:#fff">
            <div class="suggestion-chip" onclick="askBot('Halo')">Halo</div>
            <div class="suggestion-chip" onclick="askBot('Cek stok low')">Cek Stok Tipis</div>
        </div>
        <div id="chat-area"></div>
        <div style="padding:10px; display:flex">
            <input id="chat-input" style="flex:1; padding:5px; border-radius:10px; border:1px solid #ddd" placeholder="Tanya AI-Chan...">
            <button onclick="sendChat()" style="background:var(--primary); color:white; margin-left:5px">Kirim</button>
        </div>
    </div>

    <audio id="sndPop" src="https://assets.mixkit.co/active_storage/sfx/2571/2571-preview.mp3"></audio>
    <audio id="sndSuccess" src="https://assets.mixkit.co/active_storage/sfx/2013/2013-preview.mp3"></audio>

    <script>
        let products = JSON.parse(localStorage.getItem('koleksi_produk')) || [
            { id: 1, name: "Takanashi Hoshino", cat: "Figure", price: 1500000, stock: 20, img: "https://api.dicebear.com/7.x/bottts/svg?seed=hoshino" },
            { id: 2, name: "Sorasaki Hina", cat: "Figure", price: 850000, stock: 3, img: "https://api.dicebear.com/7.x/bottts/svg?seed=hina" }
        ];

        let totalOmzet = parseInt(localStorage.getItem('omzet_toko')) || 0;
        let historySales = JSON.parse(localStorage.getItem('riwayat_jual')) || [];

        function updateStorage() {
            localStorage.setItem('koleksi_produk', JSON.stringify(products));
            localStorage.setItem('omzet_toko', totalOmzet);
            localStorage.setItem('riwayat_jual', JSON.stringify(historySales));
        }

        function playSound() { document.getElementById('sndPop').play(); }
        function playSuccess() { document.getElementById('sndSuccess').play(); }

        setInterval(() => {
            document.getElementById('digital-clock').textContent = new Date().toLocaleTimeString();
        }, 1000);

        function previewImg(url) {
            // Optional preview logic if needed
        }

        function renderProducts() {
            const tbody = document.getElementById('produkTbody');
            const selectP = document.getElementById('selectProduk');
            tbody.innerHTML = '';
            selectP.innerHTML = '<option value="">-- Pilih Produk --</option>';
            
            let totalStok = 0;
            products.forEach((p, index) => {
                totalStok += p.stock;
                const isLow = p.stock < 5 ? 'stok-low' : '';
                tbody.innerHTML += `
                    <tr class="${isLow}">
                        <td><img src="${p.img}" class="prod-img"></td>
                        <td><b>${p.name}</b><br><small>${p.cat}</small></td>
                        <td>Rp ${p.price.toLocaleString()}</td>
                        <td>${p.stock} Pcs</td>
                        <td>
                            <button class="edit-btn" onclick="editProduct(${index})">📝</button>
                            <button onclick="deleteProduct(${index})" style="background:#ff7675; color:white">🗑️</button>
                        </td>
                    </tr>`;
                selectP.innerHTML += `<option value="${index}">${p.name}</option>`;
            });
            document.getElementById('displayTotalStok').textContent = totalStok;
            document.getElementById('displayTotalPenjualan').textContent = "Rp " + totalOmzet.toLocaleString();
            renderHistory();
        }

        function renderHistory() {
            const hBody = document.getElementById('historyTbody');
            hBody.innerHTML = '';
            
            historySales.slice().reverse().forEach((h, index) => {
                const originalIndex = historySales.length - 1 - index;
                hBody.innerHTML += `<tr>
                    <td><small>${h.time}</small></td>
                    <td>${h.item}</td>
                    <td>${h.qty}</td>
                    <td>Rp ${h.total.toLocaleString()}</td>
                    <td>
                        <button onclick="deleteHistoryItem(${originalIndex})" 
                                style="background:none; color:#ff7675; padding:0; cursor:pointer;">
                            <i class="fas fa-times-circle"></i>
                        </button>
                    </td>
                </tr>`;
            });
        }

        function addProduct() {
            const name = document.getElementById('newProdName').value;
            const cat = document.getElementById('newProdCat').value;
            const price = parseInt(document.getElementById('newProdPrice').value);
            const stock = parseInt(document.getElementById('newProdStock').value);
            const img = document.getElementById('newProdImg').value || `https://api.dicebear.com/7.x/identicon/svg?seed=${name}`;

            if(!name || isNaN(price)) return alert("Isi Nama & Harga!");

            products.push({ id: Date.now(), name, cat, price, stock: stock || 0, img });
            updateStorage();
            renderProducts();
            confetti({ particleCount: 100, spread: 70 });
            document.getElementById('newProdName').value = '';
            document.getElementById('newProdPrice').value = '';
            document.getElementById('newProdStock').value = '';
            document.getElementById('newProdImg').value = '';
        }

        function editProduct(index) {
            let p = products[index];
            let newName = prompt("Ubah Nama Figure:", p.name);
            if (newName === null) return; 
            let newPrice = prompt("Ubah Harga (Rp):", p.price);
            if (newPrice === null) return;
            let newStock = prompt("Ubah Stok:", p.stock);
            if (newStock === null) return;

            products[index].name = newName;
            products[index].price = parseInt(newPrice) || 0;
            products[index].stock = parseInt(newStock) || 0;
            
            updateStorage();
            renderProducts();
            alert("Data berhasil diperbarui! ✨");
        }

        function deleteProduct(index) {
            if(confirm("Hapus waifu ini? 😢")) {
                products.splice(index, 1);
                updateStorage();
                renderProducts();
            }
        }

        function deleteHistoryItem(index) {
            if(confirm("Hapus catatan penjualan ini?")) {
                historySales.splice(index, 1);
                updateStorage();
                renderHistory();
            }
        }

        function clearAllHistory() {
            if(confirm("Kosongkan semua riwayat penjualan?")) {
                historySales = [];
                updateStorage();
                renderHistory();
                alert("Riwayat telah dibersihkan! ✨");
            }
        }

        function hitungTotal() {
            const idx = document.getElementById('selectProduk').value;
            const qty = document.getElementById('jumlah').value || 0;
            const promo = document.getElementById('promoCode').value;
            if(idx === "") return;
            let total = products[idx].price * qty;
            if(promo === "DISKON10") {
                total *= 0.9;
                document.getElementById('active-promo').textContent = "DISKON 10% Aktif!";
            } else {
                document.getElementById('active-promo').textContent = "-";
            }
            document.getElementById('displayGrandTotal').textContent = "Total: Rp " + total.toLocaleString();
            hitungKembalian();
        }

        function hitungKembalian() {
            const totalText = document.getElementById('displayGrandTotal').textContent.replace(/\D/g,'');
            const total = parseInt(totalText) || 0;
            const bayar = parseInt(document.getElementById('bayar').value) || 0;
            const kembalian = bayar - total;
            document.getElementById('kembalian').value = kembalian >= 0 ? "Rp " + kembalian.toLocaleString() : "Kurang!";
        }

        document.getElementById('formTransaksi').onsubmit = function(e) {
            e.preventDefault();
            const idx = document.getElementById('selectProduk').value;
            const qty = parseInt(document.getElementById('jumlah').value);
            const total = parseInt(document.getElementById('displayGrandTotal').textContent.replace(/\D/g,''));
            const bayar = parseInt(document.getElementById('bayar').value);

            if(idx === "" || isNaN(qty)) return alert("Pilih produk!");
            if(products[idx].stock < qty) return alert("Stok kurang!");
            if(bayar < total) return alert("Uang kurang!");

            products[idx].stock -= qty;
            totalOmzet += total;
            
            // Format Waktu Real-Time (Tgl/Bln/Thn Jam:Menit)
            const now = new Date();
            const timeStr = now.toLocaleDateString('id-ID', {
                day: '2-digit', month: '2-digit', year: 'numeric'
            }) + " " + now.getHours().toString().padStart(2, '0') + ":" + now.getMinutes().toString().padStart(2, '0');

            historySales.push({ time: timeStr, item: products[idx].name, qty: qty, total: total });

            updateStorage();
            showReceipt(products[idx].name, qty, products[idx].price, total, bayar, (bayar-total), timeStr);
            
            playSuccess();
            renderProducts();
            this.reset();
            document.getElementById('displayGrandTotal').textContent = "Total: Rp 0";
            confetti({ particleCount: 150, origin: { y: 0.6 } });
        };

        function showReceipt(name, qty, price, total, pay, change, time) {
            document.getElementById('receiptDate').innerText = time;
            document.getElementById('receiptContent').innerHTML = `
                <b>ITEM:</b> ${name}<br>
                <b>QTY :</b> ${qty} Pcs<br>
                <b>PRCE:</b> Rp ${price.toLocaleString()}<br>
                <div style="border-bottom: 1px dashed #999; margin: 10px 0;"></div>
                <b>BAYAR:</b> Rp ${pay.toLocaleString()}<br>
                <b>KEMBALIAN:</b> Rp ${change.toLocaleString()}
            `;
            document.getElementById('receiptTotal').innerText = "GRAND TOTAL: Rp " + total.toLocaleString();
            document.getElementById('receiptBox').style.display = 'block';
        }

        function closeReceipt() { document.getElementById('receiptBox').style.display = 'none'; }

        function toggleChat() { 
            const box = document.getElementById('chatbot-box');
            box.style.display = box.style.display === 'block' ? 'none' : 'block';
        }

        function sendChat() {
            const input = document.getElementById('chat-input');
            const area = document.getElementById('chat-area');
            if(!input.value) return;
            area.innerHTML += `<div><b>Anda:</b> ${input.value}</div>`;
            let res = "Coba tanya 'Stok' ya Senpai!";
            const val = input.value.toLowerCase();
            if(val.includes("stok")) {
                const low = products.filter(p => p.stock < 5).map(p => p.name).join(", ");
                res = low ? "Stok tipis: " + low : "Semua stok aman kok!";
            }
            if(val.includes("halo")) res = "Halo Senpai! Semangat jualannya ya! (✿◕‿◕)";

            setTimeout(() => {
                area.innerHTML += `<div style="color:var(--primary)"><b>AI-Chan:</b> ${res}</div>`;
                area.scrollTop = area.scrollHeight;
            }, 500);
            input.value = '';
        }

        function askBot(t) { document.getElementById('chat-input').value = t; sendChat(); }
        function toggleDarkMode() { document.body.classList.toggle('dark-mode'); }
        function logout() { if(confirm("Senpai mau pergi?")) window.location.reload(); }
        function resetOmzet() { if(confirm("Reset omzet jadi 0?")) { totalOmzet = 0; updateStorage(); renderProducts(); } }

        function exportToCSV() {
            let csv = "Nama,Harga,Stok\n" + products.map(p => `${p.name},${p.price},${p.stock}`).join("\n");
            let blob = new Blob([csv], {type: 'text/csv'});
            let a = document.createElement('a');
            a.href = window.URL.createObjectURL(blob);
            a.download = 'koleksi_anime.csv';
            a.click();
        }

        function filterProducts() {
            let input = document.getElementById('searchProduct').value.toLowerCase();
            let rows = document.querySelectorAll('#produkTbody tr');
            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(input) ? '' : 'none';
            });
        }

        renderProducts();
    function logout() {
            if (confirm("Senpai mau pergi? Jangan lupa balik lagi ya! 😭")) {
                window.location.href = "login";
            }
        }
        
    
    </script>


    
</body>
</html>