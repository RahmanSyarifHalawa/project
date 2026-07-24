<?php
// 1. MEMULAI SESSION & PROTEKSI (Harus di baris pertama tanpa spasi di atasnya!)
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// 2. MENGHUBUNGKAN KONEKSI DATABASE
include 'koneksi.php';

// 3. PROSES TRANSAKSI MASUK / KELUAR
if (isset($_POST['proses_transaksi'])) {
    $id_barang = mysqli_real_escape_string($conn, $_POST['id_barang']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis_transaksi']);
    $jumlah = (int)$_POST['jumlah'];

    // Cek stok saat ini
    $cek_barang = mysqli_query($conn, "SELECT stok FROM barang WHERE id_barang = '$id_barang'");
    
    if (mysqli_num_rows($cek_barang) > 0) {
        $data_barang = mysqli_fetch_assoc($cek_barang);
        $stok_sekarang = (int)$data_barang['stok'];

        // Validasi jika barang keluar melebihi stok yang ada
        if ($jenis == 'keluar' && $stok_sekarang < $jumlah) {
            echo "<script>alert('Gagal! Stok tidak mencukupi untuk melakukan transaksi keluar.'); window.location='transaksi.php';</script>";
            exit;
        }

        // Simpan data transaksi ke log
        $query_transaksi = "INSERT INTO transaksi (id_barang, jenis_transaksi, jumlah) VALUES ('$id_barang', '$jenis', '$jumlah')";
        mysqli_query($conn, $query_transaksi);

        // Hitung stok baru
        if ($jenis == 'masuk') {
            $stok_baru = $stok_sekarang + $jumlah;
        } else {
            $stok_baru = $stok_sekarang - $jumlah;
        }

        // Update stok di tabel barang
        mysqli_query($conn, "UPDATE barang SET stok = '$stok_baru' WHERE id_barang = '$id_barang'");
        header("Location: transaksi.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Inventaris - Stockify</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-tr from-slate-50 via-orange-50/30 to-purple-50 min-h-screen text-slate-800">

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 pb-6 border-b border-orange-100">
            <div>
                <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-amber-600">
                    🔄 Mutasi Log
                </h1>
                <p class="text-slate-500 text-sm mt-1 font-medium">Kelola pergerakan barang masuk dan keluar dengan mudah</p>
            </div>
            <div class="mt-4 md:mt-0 flex gap-3">
                <a href="index.php" class="px-4 py-2.5 bg-white text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition font-semibold text-sm shadow-sm">
                    ⬅ Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- LAYOUT GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Input Transaksi -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-orange-50/50 h-fit">
                <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <span class="p-1.5 bg-orange-50 text-orange-600 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                    </span>
                    Input Mutasi Barang
                </h2>
                <form action="" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Pilih Barang</label>
                        <select name="id_barang" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition text-sm">
                            <option value="">-- Pilih Barang --</option>
                            <?php
                            $brg = mysqli_query($conn, "SELECT * FROM barang");
                            while($b = mysqli_fetch_assoc($brg)) {
                                echo "<option value='".$b['id_barang']."'>".$b['kode_barang']." - ".$b['nama_barang']." (Stok: ".$b['stok'].")</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Jenis Transaksi</label>
                        <select name="jenis_transaksi" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition text-sm">
                            <option value="masuk">Barang Masuk (Restock)</option>
                            <option value="keluar">Barang Keluar (Jual / Rusak)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Jumlah Unit</label>
                        <input type="number" name="jumlah" min="1" placeholder="Masukkan jumlah qty..." required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition text-sm">
                    </div>
                    <button type="submit" name="proses_transaksi" class="w-full py-3 bg-gradient-to-r from-orange-500 to-amber-500 text-white rounded-xl font-bold text-sm shadow-md shadow-orange-100 hover:opacity-95 transition">
                        Proses & Update Stok
                    </button>
                </form>
            </div>

            <!-- Tabel Histori Transaksi -->
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-orange-50/50">
                <h2 class="text-lg font-bold text-slate-800 mb-6">Histori Pergerakan Barang</h2>

                <div class="overflow-x-auto rounded-xl border border-slate-100">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/75 border-b border-slate-100 text-slate-500 text-xs font-bold uppercase tracking-wider">
                                <th class="p-4">Tanggal & Jam</th>
                                <th class="p-4">Kode Barang</th>
                                <th class="p-4">Nama Barang</th>
                                <th class="p-4 text-center">Tipe</th>
                                <th class="p-4 text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <?php
                            $sql_log = "SELECT transaksi.*, barang.kode_barang, barang.nama_barang FROM transaksi 
                                        JOIN barang ON transaksi.id_barang = barang.id_barang 
                                        ORDER BY transaksi.tanggal DESC";
                            $result_log = mysqli_query($conn, $sql_log);
                            
                            if (mysqli_num_rows($result_log) == 0) {
                                echo "<tr><td colspan='5' class='p-8 text-center text-slate-400'>Belum ada transaksi keluar masuk.</td></tr>";
                            }

                            while ($log = mysqli_fetch_assoc($result_log)) {
                                $is_masuk = $log['jenis_transaksi'] == 'masuk';
                            ?>
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="p-4 text-slate-400 text-xs font-medium"><?= date("d M Y, H:i", strtotime($log['tanggal'])); ?> WIB</td>
                                <td class="p-4 font-mono font-medium text-indigo-500 text-xs"><?= $log['kode_barang']; ?></td>
                                <td class="p-4 font-semibold text-slate-700"><?= $log['nama_barang']; ?></td>
                                <td class="p-4 text-center">
                                    <?php if ($is_masuk) : ?>
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                            MASUK
                                        </span>
                                    <?php else : ?>
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-rose-50 text-rose-600 border border-rose-100">
                                            KELUAR
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 text-right font-bold text-slate-700"><?= number_format($log['jumlah'], 0, ',', '.'); ?> Pcs</td>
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