<?php
require 'vendor/autoload.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. KONEKSI DATABASE
try {
    $client = new MongoDB\Client("mongodb://localhost:27017");
    $db = $client->UAS_BASISDATA;
    $productsCol = $db->products;
    $usersCol = $db->users;
    $ordersCol = $db->orders;
    $topupCol = $db->topup_requests;
} catch (Exception $e) {
    die("Koneksi MongoDB Gagal: " . $e->getMessage());
}

// Penentuan halaman aktif untuk navigasi
$page = isset($_GET['page']) ? $_GET['page'] : (isset($_SESSION['user']) ? 'menu' : 'login');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UAS Toko Kita - Final</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* CSS RESET & BASE */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f0f2f5; color: #333; line-height: 1.6; }

        /* NAVBAR MODERN */
        nav { 
            background: #1a1a2e; 
            padding: 15px 8%; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.2); 
            position: sticky; 
            top: 0; 
            z-index: 9999; 
        }
        .logo { color: white; font-size: 24px; font-weight: 600; text-decoration: none; }
        nav ul { display: flex; list-style: none; gap: 12px; align-items: center; }
        nav ul li a { 
            color: rgba(255,255,255,0.8); 
            text-decoration: none; 
            padding: 10px 18px; 
            border-radius: 10px; 
            font-size: 14px; 
            transition: 0.3s; 
            background: rgba(255,255,255,0.05);
            display: inline-block;
        }
        nav ul li a:hover, .nav-active { background: #3498db !important; color: white !important; }
        .btn-logout { background: #e74c3c !important; color: white !important; }

        /* LAYOUT CONTAINER */
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; min-height: 80vh; }
        
        /* CARDS & FORMS */
        .card { background: white; padding: 35px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; text-align: left; }
        input { 
            width: 100%; padding: 15px; border: 2px solid #eee; border-radius: 12px; 
            font-size: 15px; transition: 0.3s; background: #fafafa;
        }
        input:focus { border-color: #3498db; outline: none; background: white; }

        /* BUTTONS */
        .btn { border: none; border-radius: 12px; cursor: pointer; font-weight: 600; transition: 0.3s; display: inline-block; text-align: center; }
        .btn-blue { background: #3498db; color: white; padding: 15px; width: 100%; }
        .btn-green { background: #2ecc71; color: white; padding: 15px; width: 100%; }
        .btn:hover { transform: translateY(-2px); filter: brightness(1.1); }

        /* PRODUCT GRID & IMAGES */
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 25px; }
        .p-card { background: white; padding: 20px; border-radius: 18px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; }
        
        .product-image-container {
            width: 100%; height: 200px; background: #f8f9fa; border-radius: 12px; 
            margin-bottom: 15px; display: flex; align-items: center; justify-content: center; 
            overflow: hidden; border: 1px solid #eee;
        }
        .product-image { max-width: 100%; max-height: 100%; object-fit: contain; padding: 10px; }
        .price-text { color: #2ecc71; font-size: 20px; font-weight: 600; display: block; margin: 10px 0; }

        /* MESSAGES & BADGES */
        .msg { background: #fff3cd; color: #856404; padding: 15px; border-radius: 12px; margin-bottom: 30px; text-align: center; border-left: 5px solid #ffc107; }
        .wallet-badge { background: #2ecc71; color: white; padding: 8px 15px; border-radius: 50px; font-weight: 600; font-size: 13px; }
        .status-badge { font-size: 11px; padding: 4px 10px; border-radius: 6px; font-weight: bold; text-transform: uppercase; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-approved { background: #d4edda; color: #155724; }

        /* TABLES */
        .modern-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .modern-table th { background: #f8f9fa; padding: 15px; text-align: left; font-size: 14px; color: #666; border-bottom: 2px solid #eee; }
        .modern-table td { padding: 15px; border-bottom: 1px solid #eee; font-size: 15px; }
    </style>
</head>
<body>

<nav>
    <a href="index.php?page=menu" class="logo">🛒 ToKo KiTa</a>
    <ul>
        <?php if (!isset($_SESSION['user'])): ?>
            <li><a href="index.php?page=login" class="<?= $page=='login'?'nav-active':'' ?>">Login</a></li>
            <li><a href="index.php?page=register" class="<?= $page=='register'?'nav-active':'' ?>">Register</a></li>
        <?php else: ?>
            <li><a href="index.php?page=menu" class="<?= $page=='menu'?'nav-active':'' ?>">Katalog</a></li>
            <?php if ($_SESSION['user']['role'] == 'customer'): ?>
                <li><a href="index.php?page=cart" class="<?= $page=='cart'?'nav-active':'' ?>">Keranjang</a></li>
                <li><a href="index.php?page=history" class="<?= $page=='history'?'nav-active':'' ?>">Riwayat</a></li>
                <li class="wallet-badge">Rp <?= number_format($_SESSION['user']['balance']) ?></li>
            <?php else: ?>
                <li><a href="index.php?page=admin_panel" class="<?= $page=='admin_panel'?'nav-active':'' ?>" style="background:#f1c40f; color:black">Panel Admin</a></li>
            <?php endif; ?>
            <li><a href="index.php?logout=1" class="btn-logout">Logout</a></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="container">
    <?php if (isset($_GET['msg'])) echo "<div class='msg'>".htmlspecialchars($_GET['msg'])."</div>"; ?>