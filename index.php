<?php
include 'logic.php'; 
include 'header.php'; 

// ==========================================
// ROUTING HALAMAN (FRONTEND)
// ==========================================

// --- 1. HALAMAN LOGIN ---
if ($page == 'login'): ?>
    <div class="card" style="max-width:400px; margin: 60px auto;">
        <h2 style="margin-bottom:20px">Masuk ke Akun</h2>
        <form method="POST">
            <div class="form-group"><input type="text" name="login_user" placeholder="Username" required></div>
            <div class="form-group"><input type="password" name="login_pass" placeholder="Password" required></div>
            <button type="submit" name="login" class="btn btn-blue">Login</button>
        </form>
        <p style="margin-top:20px; font-size:14px">Belum punya akun? <a href="index.php?page=register" style="color:#3498db; text-decoration:none">Daftar Akun</a></p>
    </div>

<?php 
// --- 2. HALAMAN REGISTER ---
elseif ($page == 'register'): ?>
    <div class="card" style="max-width:400px; margin: 60px auto;">
        <h2 style="margin-bottom:20px">Daftar Member</h2>
        <form method="POST">
            <div class="form-group"><input type="text" name="reg_user" placeholder="Username Baru" required></div>
            <div class="form-group"><input type="password" name="reg_pass" placeholder="Password Baru" required></div>
            <button type="submit" name="register" class="btn btn-green">Buat Akun</button>
        </form>
        <p style="margin-top:20px; font-size:14px">Sudah punya akun? <a href="index.php?page=login" style="color:#3498db; text-decoration:none">Login</a></p>
    </div>

<?php 
// --- 3. HALAMAN KATALOG PRODUK ---
elseif ($page == 'menu'): ?>
    <div style="text-align:center; margin-bottom:40px">
        <h2>Katalog Produk</h2>
        <p style="color:#777">Pilih produk favorit Anda hari ini</p>
    </div>
    <div class="grid">
        <?php $products = $productsCol->find(); foreach ($products as $p): ?>
        <div class="p-card">
            <div class="product-image-container">
                <img src="<?= $p['image_url'] ?? 'assets/placeholder.png' ?>" class="product-image">
            </div>
            <h3><?= $p['name'] ?></h3>
            <span class="price-text">Rp <?= number_format($p['price']) ?></span>
            <p style="font-size:13px; color:#888; margin-bottom:15px">Stok: <?= $p['stock'] ?> pcs</p>
            
            <div style="display:flex; flex-direction:column; gap:8px">
                <a href="index.php?page=detail&id=<?= $p['product_id'] ?>" class="btn" style="background:#f1c40f; color:black; text-decoration:none; padding:10px; font-size:13px">🔍 Lihat Detail</a>
                
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 'admin'): ?>
                    <a href="index.php?page=edit_product&id=<?= $p['product_id'] ?>" class="btn btn-blue" style="text-decoration:none; padding:10px; font-size:13px; background:#2c3e50">✏️ Edit Produk</a>
                <?php else: ?>
                    <a href="index.php?add_to_cart=<?= $p['product_id'] ?>&name=<?= urlencode($p['name']) ?>&price=<?= $p['price'] ?>" 
                       class="btn btn-blue" style="text-decoration:none; font-size:13px">🛒 Tambah ke Keranjang</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

<?php 
// --- 4. HALAMAN DETAIL PRODUK ---
elseif ($page == 'detail'): 
    $id = (int)$_GET['id'];
    $product = $productsCol->findOne(['product_id' => $id]);
?>
    <div class="card" style="max-width:900px; margin:auto; text-align:left">
        <a href="index.php?page=menu" style="text-decoration:none; color:#3498db; margin-bottom:20px; display:inline-block">← Kembali ke Katalog</a>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:40px; align-items:start">
            <div style="background:#f8f9fa; border-radius:15px; padding:20px; text-align:center; border:1px solid #eee">
                <img src="<?= $product['image_url'] ?? 'assets/placeholder.png' ?>" style="max-width:100%; border-radius:10px">
            </div>
            <div>
                <h1 style="font-size:32px; margin-bottom:10px"><?= $product['name'] ?></h1>
                <h2 style="color:#2ecc71; margin-bottom:20px">Rp <?= number_format($product['price']) ?></h2>
                <div style="background:#f4f4f4; padding:15px; border-radius:10px; margin-bottom:20px">
                    <p style="font-size:14px; color:#666">Status Stok:</p>
                    <p style="font-weight:600"><?= $product['stock'] ?> unit tersedia</p>
                </div>
                <p style="color:#555; line-height:1.8; margin-bottom:30px">
                    <?= $product['description'] ?? 'Belum ada deskripsi untuk produk ini.' ?>
                </p>
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] != 'admin'): ?>
                <a href="index.php?add_to_cart=<?= $product['product_id'] ?>&name=<?= urlencode($product['name']) ?>&price=<?= $product['price'] ?>" 
                   class="btn btn-green" style="text-decoration:none; padding:15px 30px; display:inline-block; width:auto">🛒 Masukkan Keranjang</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php 
// --- 5. HALAMAN EDIT PRODUK (KHUSUS ADMIN) ---
elseif ($page == 'edit_product' && $_SESSION['user']['role'] == 'admin'): 
    $id = (int)$_GET['id'];
    $product = $productsCol->findOne(['product_id' => $id]);
?>
    <div class="card" style="max-width:600px; margin:auto; text-align:left">
        <h2 style="margin-bottom:20px">Edit Informasi Produk</h2>
        <form method="POST">
            <input type="hidden" name="p_id" value="<?= $product['product_id'] ?>">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="name" value="<?= $product['name'] ?>" required>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="price" value="<?= $product['price'] ?>" required>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stock" value="<?= $product['stock'] ?>" required>
            </div>
            <div class="form-group">
                <label>URL Gambar</label>
                <input type="text" name="image_url" value="<?= $product['image_url'] ?>">
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" style="width:100%; height:120px; padding:12px; border-radius:12px; border:2px solid #eee;"><?= $product['description'] ?? '' ?></textarea>
            </div>
            <button type="submit" name="update_full_product" class="btn btn-green">Update Produk</button>
            <a href="index.php?page=menu" style="display:block; text-align:center; margin-top:15px; text-decoration:none; color:#777">Batal</a>
        </form>
    </div>

<?php 
// --- 6. HALAMAN KERANJANG ---
elseif ($page == 'cart'): ?>
    <div class="card" style="max-width:900px; margin:auto">
        <h2 style="text-align:left; margin-bottom:20px">Keranjang Saya</h2>
        <table class="modern-table">
            <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $total = 0; if(!empty($_SESSION['cart'])): foreach($_SESSION['cart'] as $i => $item): $sub = $item['price']*$item['qty']; $total+=$sub; ?>
                <tr>
                    <td style="text-align:left"><b><?= $item['name'] ?></b></td>
                    <td>Rp <?= number_format($item['price']) ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>Rp <?= number_format($sub) ?></td>
                    <td><a href="index.php?remove_cart=<?= $i ?>" style="color:#e74c3c; font-weight:bold; text-decoration:none;">Hapus</a></td>
                </tr>
                <?php endforeach; else: echo "<tr><td colspan='5' style='padding:40px; color:#999'>Keranjang kosong.</td></tr>"; endif; ?>
            </tbody>
        </table>
        <?php if($total > 0): ?>
            <div style="text-align:right; margin-top:30px">
                <h2 style="color:#2ecc71; margin-bottom:20px">Total: Rp <?= number_format($total) ?></h2>
                <form method="POST"><input type="hidden" name="total_price" value="<?= $total ?>"><button type="submit" name="checkout" class="btn btn-green" style="width:auto; padding:15px 50px">Bayar Sekarang</button></form>
            </div>
        <?php endif; ?>
    </div>

<?php 
// --- 7. HALAMAN RIWAYAT ---
elseif ($page == 'history'): ?>
    <?php if (isset($_GET['detail_id'])): ?>
        <div class="card" style="max-width:700px; margin:auto; text-align:left">
            <a href="index.php?page=history" style="text-decoration:none; color:#3498db; margin-bottom:20px; display:inline-block">← Kembali</a>
            <h2>Nota Transaksi</h2>
            <?php $order = $ordersCol->findOne(['_id' => new MongoDB\BSON\ObjectId($_GET['detail_id'])]); ?>
            <div style="background:#f8f9fa; padding:15px; border-radius:10px; margin: 20px 0; border-left: 5px solid #1a1a2e">
                <p><b>Tanggal:</b> <?= $order['date']->toDateTime()->format('d F Y, H:i') ?></p>
            </div>
            <table class="modern-table">
                <thead><tr><th>Produk</th><th>Qty</th><th style="text-align:right">Subtotal</th></tr></thead>
                <tbody>
                    <?php foreach($order['items'] as $it): ?>
                    <tr><td><?= $it['name'] ?></td><td><?= $it['qty'] ?></td><td style="text-align:right">Rp <?= number_format($it['price']*$it['qty']) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <h3 style="text-align:right; margin-top:20px">Total: Rp <?= number_format($order['total_price']) ?></h3>
        </div>
    <?php else: ?>
        <div class="card" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); color:white; margin-bottom:40px; border:none; padding:40px">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:20px">
                <div style="text-align:left">
                    <p style="opacity:0.7">SALDO ANDA</p>
                    <h1 style="font-size:42px; margin:10px 0;">Rp <?= number_format($_SESSION['user']['balance'] ?? 0) ?></h1>
                </div>
                <div style="background: rgba(255,255,255,0.1); padding:20px; border-radius:15px">
                    <form method="POST" style="display:flex; gap:10px">
                        <input type="number" name="amount" placeholder="Nominal" required style="width:140px; padding:10px; border:none; border-radius:8px">
                        <button type="submit" name="request_topup" class="btn btn-green" style="width:auto; padding:10px 20px">Top Up</button>
                    </form>
                </div>
            </div>
        </div>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:25px; text-align:left">
            <div class="card">
                <h3>🛒 Riwayat Belanja</h3>
                <?php $orders = $ordersCol->find(['username' => $_SESSION['user']['username']], ['sort' => ['date' => -1]]);
                foreach($orders as $o): ?>
                <div style="padding:15px; border: 1px solid #eee; border-radius:12px; margin-top:10px; display:flex; justify-content:space-between; align-items:center">
                    <div><p style="font-weight:600">Rp <?= number_format($o['total_price']) ?></p></div>
                    <a href="index.php?page=history&detail_id=<?= $o['_id'] ?>" style="background:#3498db; color:white; padding:5px 12px; border-radius:6px; text-decoration:none; font-size:12px">Detail</a>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="card">
                <h3>💰 Status Top Up</h3>
                <?php $reqs = $topupCol->find(['username' => $_SESSION['user']['username']], ['sort' => ['date' => -1]]);
                foreach($reqs as $r): ?>
                <div style="padding:15px; border: 1px solid #eee; border-radius:12px; margin-top:10px; display:flex; justify-content:space-between; align-items:center">
                    <div><p style="font-weight:600">Rp <?= number_format($r['amount']) ?></p></div>
                    <span class="status-badge status-<?= $r['status'] ?>"><?= $r['status'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

<?php 
// --- 8. HALAMAN ADMIN PANEL (TOP UP) ---
elseif ($page == 'admin_panel' && $_SESSION['user']['role'] == 'admin'): ?>
    <div class="card" style="max-width:800px; margin:auto">
        <h2 style="margin-bottom:20px">Persetujuan Top Up</h2>
        <table class="modern-table">
            <thead><tr><th>Username</th><th>Nominal</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $pendings = $topupCol->find(['status' => 'pending']);
                foreach($pendings as $p): ?>
                <tr>
                    <td><b><?= $p['username'] ?></b></td>
                    <td style="color:#2ecc71; font-weight:bold">Rp <?= number_format($p['amount']) ?></td>
                    <td><form method="POST"><input type="hidden" name="request_id" value="<?= $p['_id'] ?>"><button type="submit" name="approve_topup" class="btn btn-green" style="padding:8px 20px; width:auto; font-size:12px">Approve</button></form></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

</div> </body>
</html>