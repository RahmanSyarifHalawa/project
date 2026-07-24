<?php 
// 1. MEMULAI SESSION & PROTEKSI HALAMAN
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// 2. MENGHUBUNGKAN KONEKSI DATABASE
include 'koneksi.php'; 

// 3. PROSES TAMBAH BARANG BARU (CRUD - CREATE)
if (isset($_POST['tambah_barang'])) {
    $kode = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori = $_POST['id_kategori'];
    $harga = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    $query = "INSERT INTO barang (kode_barang, nama_barang, id_kategori, harga_jual, stok) VALUES ('$kode', '$nama', '$kategori', '$harga', '$stok')";
    mysqli_query($conn, $query);
    header("Location: index.php");
    exit;
}

// 4. FITUR PENCARIAN BARANG
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// 5. MENGAMBIL DATA STATISTIK UNTUK WIDGET
$total_barang_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang");
$total_barang = mysqli_fetch_assoc($total_barang_query)['total'];

$stok_tipis_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang WHERE stok <= 5");
$stok_tipis = mysqli_fetch_assoc($stok_tipis_query)['total'];

$total_transaksi_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi");
$total_transaksi = mysqli_fetch_assoc($total_transaksi_query)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris Barang - Stockify</title>
    <!-- Tailwind CSS CDN untuk Desain Estetis -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Premium Modern -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-tr from-slate-50 via-indigo-50 to-purple-50 min-h-screen text-slate-800">

    <div class="max-w-7xl mx-auto px-4 py-8">
        
        <!-- HEADER & NAVIGASI -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 pb-6 border-b border-indigo-100">
            <div>
                <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">
                    📦 Stockify
                </h1>
                <p class="text-slate-500 text-sm mt-1">Halo, <span class="font-bold text-slate-700"><?= htmlspecialchars($_SESSION['username']); ?></span>! Selamat bekerja.</p>
            </div>
            <div class="mt-4 md:mt-0 flex flex-wrap gap-3">
                <a href="index.php" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl shadow-md shadow-indigo-100 hover:bg-indigo-700 transition font-medium text-sm">
                    Dashboard Barang
                </a>
                <a href="transaksi.php" class="px-4 py-2.5 bg-white text-indigo-600 border border-indigo-100 rounded-xl hover:bg-indigo-50 transition font-medium text-sm shadow-sm">
                    Keluar Masuk Barang
                </a>
                <a href="keluar.php" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?');" class="px-4 py-2.5 bg-rose-50 text-rose-600 rounded-xl border border-rose-100 hover:bg-rose-100 transition font-medium text-sm">
                    Keluar (Logout)
                </a>
            </div>
        </div>

        <!-- STATISTIK WIDGETS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Card 1: Total Barang -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-indigo-50 flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-400 font-medium">Total Jenis Barang</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-1"><?= $total_barang; ?> <span class="text-xs text-slate-400 font-normal">Item</span></h3>
                </div>
                <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>

            <!-- Card 2: Stok Tipis -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-red-50 flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-400 font-medium">Perlu Restock (Stok &le; 5)</p>
                    <h3 class="text-2xl font-bold text-red-600 mt-1"><?= $stok_tipis; ?> <span class="text-xs text-red-400 font-normal">Item</span></h3>
                </div>
                <div class="p-3 bg-red-50 text-red-500 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
            </div>

            <!-- Card 3: Total Log Mutasi -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-emerald-50 flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-400 font-medium">Total Mutasi Transaksi</p>
                    <h3 class="text-2xl font-bold text-emerald-600 mt-1"><?= $total_transaksi; ?> <span class="text-xs text-emerald-400 font-normal">Log</span></h3>
                </div>
                <div class="p-3 bg-emerald-50 text-emerald-500 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                </div>
            </div>
        </div>

        <!-- MAIN LAYOUT (GRID) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- SISI KIRI: FORM INPUT TAMBAH BARANG -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-indigo-50/50 h-fit">
                <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <span class="p-1.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </span>
                    Tambah Barang Baru
                </h2>
                <form action="" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Kode Barang</label>
                        <input type="text" name="kode_barang" placeholder="Contoh: BRG-001" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Nama Barang</label>
                        <input type="text" name="nama_barang" placeholder="Nama Produk" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Kategori</label>
                        <select name="id_kategori" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition text-sm">
                            <option value="">Pilih Kategori</option>
                            <?php
                            $kat = mysqli_query($conn, "SELECT * FROM kategori");
                            while($k = mysqli_fetch_assoc($kat)) {
                                echo "<option value='".$k['id_kategori']."'>".$k['nama_kategori']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Harga Jual</label>
                            <input type="number" name="harga_jual" placeholder="Rp" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Stok Awal</label>
                            <input type="number" name="stok" placeholder="Unit" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition text-sm">
                        </div>
                    </div>
                    <button type="submit" name="tambah_barang" class="w-full py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-semibold text-sm shadow-md shadow-indigo-100 hover:opacity-95 transition">
                        Simpan Barang
                    </button>
                </form>
            </div>

            <!-- SISI KANAN: TABEL DATA BARANG & PENCARIAN -->
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-indigo-50/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <h2 class="text-lg font-bold text-slate-800">Stok Gudang Saat Ini</h2>
                    
                    <!-- FITUR PENCARIAN -->
                    <form action="" method="GET" class="relative max-w-xs w-full">
                        <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" placeholder="Cari nama atau kode..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition text-sm">
                        <div class="absolute left-3.5 top-2.5 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </form>
                </div>

                <!-- TABEL DATA -->
                <div class="overflow-x-auto rounded-xl border border-slate-100">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/75 border-b border-slate-100 text-slate-500 text-xs font-bold uppercase tracking-wider">
                                <th class="p-4">Kode</th>
                                <th class="p-4">Nama Barang</th>
                                <th class="p-4">Kategori</th>
                                <th class="p-4 text-right">Harga</th>
                                <th class="p-4 text-center">Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <?php
                            $sql = "SELECT barang.*, kategori.nama_kategori FROM barang 
                                    LEFT JOIN kategori ON barang.id_kategori = kategori.id_kategori";
                            
                            // Jika user mengetikkan kata kunci pencarian
                            if ($search != "") {
                                $sql .= " WHERE barang.nama_barang LIKE '%$search%' OR barang.kode_barang LIKE '%$search%'";
                            }
                            
                            $sql .= " ORDER BY barang.id_barang DESC";
                            $result = mysqli_query($conn, $sql);
                            
                            if (mysqli_num_rows($result) == 0) {
                                echo "<tr><td colspan='5' class='p-8 text-center text-slate-400'>Tidak ada barang yang ditemukan.</td></tr>";
                            }

                            while ($row = mysqli_fetch_assoc($result)) {
                                $is_stok_low = $row['stok'] <= 5;
                            ?>
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="p-4 font-mono font-medium text-indigo-600"><?= $row['kode_barang']; ?></td>
                                <td class="p-4 font-semibold text-slate-700"><?= $row['nama_barang']; ?></td>
                                <td class="p-4 text-slate-500"><?= $row['nama_kategori'] ?? 'Tanpa Kategori'; ?></td>
                                <td class="p-4 text-right font-medium text-slate-600">Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                                <td class="p-4 text-center">
                                    <?php if ($is_stok_low) : ?>
                                        <!-- Badge warna merah jika stok tipis (<= 5) -->
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                            <?= $row['stok']; ?> (Menipis)
                                        </span>
                                    <?php else : ?>
                                        <!-- Badge warna hijau jika stok aman -->
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <?= $row['stok']; ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</body>
</html>