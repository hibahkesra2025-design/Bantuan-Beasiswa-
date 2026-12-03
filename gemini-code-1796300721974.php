<?php
require 'config.php';

// Update Status Verifikasi
if (isset($_POST['update_status'])) {
    $id     = (int) $_POST['id'];
    $status = mysqli_real_escape_string($conn, $_POST['status_verifikasi']);
    mysqli_query($conn, "UPDATE pendaftar_beasiswa SET status_verifikasi = '$status' WHERE id = $id");
    header("Location: admin.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM pendaftar_beasiswa ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Verifikasi Beasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 p-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Panel Verifikasi Berkas Beasiswa</h1>
                <p class="text-sm text-slate-500">Periksa kelengkapan 7 dokumen, rekening, dan nomor telepon pendaftar.</p>
            </div>
            <a href="index.php" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-semibold">← Form Pendaftaran</a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-blue-900 text-white">
                        <th class="p-3">No. Reg & Waktu</th>
                        <th class="p-3">Mahasiswa</th>
                        <th class="p-3">Kontak & Rekening</th>
                        <th class="p-3">7 Dokumen Persyaratan</th>
                        <th class="p-3">Status & Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php while ($row = mysqli_fetch_assoc($data)): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="p-3">
                            <div class="font-bold text-blue-800"><?= htmlspecialchars($row['no_registrasi']) ?></div>
                            <div class="text-slate-400"><?= $row['tanggal_daftar'] ?></div>
                        </td>
                        <td class="p-3">
                            <div class="font-bold"><?= htmlspecialchars($row['nama_lengkap']) ?></div>
                            <div>NIM: <?= htmlspecialchars($row['nim']) ?></div>
                            <div><?= htmlspecialchars($row['prodi']) ?> (Smt <?= $row['semester'] ?> | IPK <?= $row['ipk'] ?>)</div>
                        </td>
                        <td class="p-3">
                            <div>WA/Telp: <strong><?= htmlspecialchars($row['no_telepon']) ?></strong></div>
                            <div>Bank: <strong><?= htmlspecialchars($row['nama_bank']) ?> - <?= htmlspecialchars($row['no_rekening']) ?></strong></div>
                        </td>
                        <td class="p-3 space-x-1 space-y-1">
                            <a href="uploads/<?= $row['file_khs'] ?>" target="_blank" class="inline-block px-2 py-1 bg-blue-50 text-blue-700 rounded border">1. KHS</a>
                            <a href="uploads/<?= $row['file_aktif_kuliah'] ?>" target="_blank" class="inline-block px-2 py-1 bg-blue-50 text-blue-700 rounded border">2. Aktif Kuliah</a>
                            <a href="uploads/<?= $row['file_ktp'] ?>" target="_blank" class="inline-block px-2 py-1 bg-blue-50 text-blue-700 rounded border">3. KTP</a>
                            <a href="uploads/<?= $row['file_kk'] ?>" target="_blank" class="inline-block px-2 py-1 bg-blue-50 text-blue-700 rounded border">4. KK</a>
                            <a href="uploads/<?= $row['file_rekening'] ?>" target="_blank" class="inline-block px-2 py-1 bg-blue-50 text-blue-700 rounded border">5. Rekening</a>
                            <a href="uploads/<?= $row['file_ktm'] ?>" target="_blank" class="inline-block px-2 py-1 bg-blue-50 text-blue-700 rounded border">6. KTM</a>
                            <a href="uploads/<?= $row['file_surat_beasiswa'] ?>" target="_blank" class="inline-block px-2 py-1 bg-blue-50 text-blue-700 rounded border">7. Surat Bebas Beasiswa</a>
                        </td>
                        <td class="p-3">
                            <form method="POST" class="flex items-center gap-1">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <select name="status_verifikasi" class="border rounded px-2 py-1 bg-white">
                                    <option value="Menunggu Verifikasi" <?= $row['status_verifikasi'] == 'Menunggu Verifikasi' ? 'selected' : '' ?>>Menunggu</option>
                                    <option value="Diterima" <?= $row['status_verifikasi'] == 'Diterima' ? 'selected' : '' ?>>Diterima</option>
                                    <option value="Ditolak" <?= $row['status_verifikasi'] == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                                </select>
                                <button type="submit" name="update_status" class="bg-emerald-600 text-white px-2.5 py-1 rounded font-semibold">Simpan</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>