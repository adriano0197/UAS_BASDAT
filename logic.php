<?php
// logic.php - Pusat Proses Data
include 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- 1. LOGIKA LOGOUT ---
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php?page=login&msg=✅ Berhasil Logout!");
    exit();
}

// --- 2. LOGIKA KERANJANG ---
if (isset($_GET['add_to_cart'])) {
    $id = $_GET['add_to_cart'];
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty']++;
    } else {
        $_SESSION['cart'][$id] = ['id' => $id, 'name' => $_GET['name'], 'price' => (int)$_GET['price'], 'qty' => 1];
    }
    header("Location: index.php?page=menu&msg=🛒 Berhasil masuk keranjang!");
    exit();
}

if (isset($_GET['remove_cart'])) {
    unset($_SESSION['cart'][$_GET['remove_cart']]);
    header("Location: index.php?page=cart&msg=🗑️ Produk dihapus.");
    exit();
}

// --- 3. LOGIKA ADMIN: EDIT & UPDATE PRODUK (FITUR BARU) ---
if (isset($_POST['update_full_product'])) {
    $p_id = (int)$_POST['p_id'];
    $name = $_POST['name'];
    $price = (int)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $image = $_POST['image_url'];
    $desc = $_POST['description'];

    $productsCol->updateOne(
        ['product_id' => $p_id],
        ['$set' => [
            'name' => $name,
            'price' => $price,
            'stock' => $stock,
            'image_url' => $image,
            'description' => $desc
        ]]
    );
    header("Location: index.php?page=menu&msg=✅ Data produk berhasil diupdate!");
    exit();
}

// --- 4. LOGIKA TRANSAKSI ---
if (isset($_POST['checkout'])) {
    $total = (int)$_POST['total_price'];
    $u = $usersCol->findOne(['username' => $_SESSION['user']['username']]);
    
    if ($u['balance'] < $total) {
        header("Location: index.php?page=history&msg=❌ Saldo Kurang!");
    } else {
        $usersCol->updateOne(['username' => $u['username']], ['$inc' => ['balance' => -$total]]);
        foreach ($_SESSION['cart'] as $item) {
            $productsCol->updateOne(['product_id' => (int)$item['id']], ['$inc' => ['stock' => -(int)$item['qty']]]);
        }
        $ordersCol->insertOne([
            'username' => $u['username'], 
            'date' => new MongoDB\BSON\UTCDateTime(), 
            'items' => array_values($_SESSION['cart']), 
            'total_price' => $total
        ]);
        unset($_SESSION['cart']);
        $_SESSION['user']['balance'] -= $total;
        header("Location: index.php?page=history&msg=✅ Pembayaran Berhasil!");
    }
    exit();
}

if (isset($_POST['request_topup'])) {
    $topupCol->insertOne(['username' => $_SESSION['user']['username'], 'amount' => (int)$_POST['amount'], 'status' => 'pending', 'date' => new MongoDB\BSON\UTCDateTime()]);
    header("Location: index.php?page=history&msg=⏳ Request terkirim!");
    exit();
}

if (isset($_POST['approve_topup'])) {
    $req = $topupCol->findOne(['_id' => new MongoDB\BSON\ObjectId($_POST['request_id'])]);
    $usersCol->updateOne(['username' => $req['username']], ['$inc' => ['balance' => $req['amount']]]);
    $topupCol->updateOne(['_id' => $req['_id']], ['$set' => ['status' => 'approved']]);
    header("Location: index.php?page=admin_panel&msg=✅ Top Up Disetujui!");
    exit();
}

// --- 5. LOGIKA AUTH ---
if (isset($_POST['login'])) {
    $user = $usersCol->findOne(['username' => $_POST['login_user'], 'password_hash' => $_POST['login_pass']]);
    if ($user) {
        $_SESSION['user'] = ['username' => $user['username'], 'role' => $user['role'], 'balance' => (int)$user['balance']];
        header("Location: index.php?page=menu"); exit();
    } else {
        header("Location: index.php?page=login&msg=❌ Akun salah!"); exit();
    }
}
if (isset($_POST['register'])) {
    $usersCol->insertOne(['username' => $_POST['reg_user'], 'password_hash' => $_POST['reg_pass'], 'role' => 'customer', 'balance' => 0]);
    header("Location: index.php?page=login&msg=✅ Berhasil Daftar!"); exit();
}
?>