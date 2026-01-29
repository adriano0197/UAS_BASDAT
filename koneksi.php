<?php
// koneksi.php
require 'vendor/autoload.php';

try {
    // Sesuaikan string koneksi jika database Kakak punya password
    $client = new MongoDB\Client("mongodb://localhost:27017");
    
    // Nama Database Kakak
    $db = $client->UAS_BASISDATA;
    
    // Definisi Koleksi (Tabel)
    $productsCol = $db->products;
    $usersCol    = $db->users;
    $ordersCol   = $db->orders;
    $topupCol    = $db->topup_requests;

} catch (Exception $e) {
    // Jika gagal konek, tampilkan pesan error
    die("Gagal terhubung ke MongoDB: " . $e->getMessage());
}
?>