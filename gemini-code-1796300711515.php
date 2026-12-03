<?php
require 'config.php';

$pesan_sukses = "";
$pesan_error = "";
$hasil_cek = null;

// Fungsi helper untuk upload file
function uploadBerkas($inputName, $nim, $prefix) {
    $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
    $fileName = $_FILES[$inputName]['name'];
    $fileSize = $_FILES[$inputName]['size'];
    $tmpName  = $_FILES[$inputName]['tmp_name'];
    $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return ["status" => false, "msg" => "Format $prefix harus PDF, JPG, atau PNG."];
    }
    if ($fileSize > 2 * 1024 * 1024) {
        return ["status" => false, "msg" => "Ukuran file $prefix maksimal 2 MB."];
    }

    $newName = $prefix . "_" . preg_replace('/[^a-zA-Z0-9]/', '', $nim) . "_" . time() . "." . $ext;
    $dest    = "uploads/" . $newName;

    if (move_uploaded_file($tmpName, $dest)) {
        return ["status" => true, "file" => $newName];
    }
    return ["status" => false, "msg" => "Gagal mengunggah $prefix."];
}

// Proses Form Pendaftaran
if (isset($_POST['daftar'])) {
    $nama       = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $nim        = mysqli_real_escape_string($conn, $_POST['nim']);
    $prodi      = mysqli_real_escape_string($conn, $_POST['prodi']);
    $semester   = mysqli_real_escape_string($conn, $_POST['semester']);
    $ipk        = mysqli_real_escape_string($conn, $_POST['ipk']);
    $no_telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $nama_bank  = mysqli_real_escape_string($conn, $_POST['nama_bank']);
    $no_rek     = mysqli_real_escape_string($conn, $_POST['no_rekening']);

    $berkasList = [
        'file_khs'            => '1_KHS',
        'file_aktif_kuliah'   => '2_AKTIF_KULIAH',
        'file_ktp'            => '3_KTP',
        'file_kk'             => '4_KK',
        'file_rekening'       => '5_REKENING',
        'file_ktm'            => '6_KTM',
        'file_surat_beasiswa' => '7_SURAT_BEASISWA'
    ];

    $uploaded = [];
    $isValid = true;

    foreach ($berkasList as $field => $prefix) {
        $res = uploadBerkas($field, $nim, $prefix);
        if (!$res['status']) {
            $pesan_error = $res['msg'];
            $isValid = false;
            break;
        }
        $uploaded[$field] = $res['file'];
    }

    if ($isValid) {
        $no_reg = "BEA-" . date("Y") . "-" . rand(1000, 9999);
        $sql = "INSERT INTO pendaftar_beasiswa 
                (no_registrasi, nama_lengkap, nim, prodi, semester, ipk, no_telepon, nama_bank, no_rekening,
                 file_khs, file_aktif_kuliah, file_ktp, file_kk, file_rekening, file_ktm, file_surat_beasiswa)
                VALUES 
                ('$no_reg', '$nama', '$nim', '$prodi', '$semester', '$ipk', '$no_telepon', '$nama_bank', '$no_rek',
                 '{$uploaded['file_khs']}', '{$uploaded['file_aktif_kuliah']}', '{$uploaded['file_ktp']}',
                 '{$uploaded['file_kk']}', '{$uploaded['file_rekening']}', '{$uploaded['file_ktm']}', '{$uploaded['file_surat_beasiswa']}')";

        if (mysqli_query($conn, $sql)) {
            $pesan_sukses = "Pendaftaran berhasil! Nomor Registrasi Anda: <strong>$no_reg</strong>";
        } else {
            $pesan_error = "Terjadi kesalahan database: " . mysqli_error($conn);
        }
    }
}

// Proses Cek Status
if (isset($_GET['cek_status']) && !empty($_GET['keyword'])) {
    $kw = mysqli_real_escape_string($conn, trim($_GET['keyword']));
    $qCek = mysqli_query($conn, "SELECT * FROM pendaftar_beasiswa WHERE no_registrasi = '$kw' OR nim = '$kw' ORDER BY id DESC LIMIT 1");
    $hasil_cek = mysqli_fetch_assoc($qCek);
    if (!$hasil_cek) {
        $pesan_error = "Data dengan Nomor Registrasi / NIM '$kw' tidak ditemukan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Bantuan Beasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">

    <!-- Header -->
    <div class="bg-blue-900 text-white py-8 px-4 shadow">
        <div class="max-w-5xl mx-auto flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold">Sistem Pendaftaran Bantuan Beasiswa</h1>
                <p class="text-blue-200 text-sm mt-1">Lengkapi data diri, rekening, nomor telepon aktif, dan 7 berkas persyaratan wajib.</p>
            </div>
            <a href="admin.php" class="bg-blue-700 hover:bg-blue-600 px-4 py-2 rounded-lg text-sm font-semibold border border-blue-500">
                Panel Admin Verifikasi →
            </a>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 py-8 space-y-6">

        <!-- Notifikasi -->
        <?php if ($pesan_sukses): ?>
            <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl text-sm">
                <?= $pesan_sukses ?>
            </div>
        <?php endif; ?>

        <?php if ($pesan_error): ?>
            <div class="p-4 bg-red-100 border border-red-300 text-red-800 rounded-xl text-sm">
                <?= $pesan_error ?>
            </div>
        <?php endif; ?>

        <!-- Cek Status Pendaftaran -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <h2 class="font-bold text-slate-800 mb-3">Cek Status Pengajuan Beasiswa</h2>
            <form method="GET" class="flex flex-col sm:flex-row gap-2">
                <input type="text" name="keyword" placeholder="Masukkan Nomor Registrasi (BEA-2026-XXXX) atau NIM" required
                    class="flex-1 px-4 py-2 border border-slate-300 rounded-lg text-sm">
                <button type="submit" name="cek_status" value="1" class="bg-slate-800 hover:bg-slate-900 text-white px-5 py-2 rounded-lg text-sm font-semibold">
                    Cek Status
                </button>
            </form>

            <?php if ($hasil_cek): ?>
                <div class="mt-4 p-4 bg-slate-50 border border-slate-200 rounded-lg text-sm grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <div><strong>No. Registrasi:</strong> <?= htmlspecialchars($hasil_cek['no_registrasi']) ?></div>
                    <div><strong>Nama / NIM:</strong> <?= htmlspecialchars($hasil_cek['nama_lengkap']) ?> (<?= htmlspecialchars($hasil_cek['nim']) ?>)</div>
                    <div><strong>No. Telepon / WA:</strong> <?= htmlspecialchars($hasil_cek['no_telepon']) ?></div>
                    <div><strong>Rekening:</strong> <?= htmlspecialchars($hasil_cek['nama_bank']) ?> - <?= htmlspecialchars($hasil_cek['no_rekening']) ?></div>
                    <div class="sm:col-span-2 pt-2 border-t">
                        <strong>Status Verifikasi:</strong>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                            <?= htmlspecialchars($hasil_cek['status_verifikasi']) ?>
                        </span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Form Pendaftaran -->
        <form method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 space-y-6">
            <h2 class="text-lg font-bold border-b pb-3 text-blue-900">1. Data Mahasiswa, Nomor Telepon & Rekening</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <label class="block font-semibold mb-1">Nama Lengkap (Sesuai KTP & Rekening) *</label>
                    <input type="text" name="nama_lengkap" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Nomor Induk Mahasiswa (NIM) *</label>
                    <input type="text" name="nim" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Program Studi / Fakultas *</label>
                    <input type="text" name="prodi" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Semester *</label>
                        <input type="number" name="semester" min="1" max="14" required class="w-full px-3 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">IPK Terakhir *</label>
                        <input type="number" step="0.01" min="0" max="4" name="ipk" required class="w-full px-3 py-2 border rounded-lg">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Nomor Telepon / WhatsApp Aktif *</label>
                    <input type="tel" name="no_telepon" placeholder="081234567890" required class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold mb-1">Nama Bank *</label>
                        <select name="nama_bank" required class="w-full px-3 py-2 border rounded-lg bg-white">
                            <option value="">Pilih Bank</option>
                            <option value="BRI">BRI</option>
                            <option value="BNI">BNI</option>
                            <option value="Mandiri">Mandiri</option>
                            <option value="BTN">BTN</option>
                            <option value="BSI">BSI</option>
                            <option value="BCA">BCA</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Nomor Rekening *</label>
                        <input type="text" name="no_rekening" required class="w-full px-3 py-2 border rounded-lg">
                    </div>
                </div>
            </div>

            <h2 class="text-lg font-bold border-b pb-3 pt-2 text-blue-900">2. Unggah 7 Berkas Persyaratan (PDF/JPG/PNG, Maks. 2MB)</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="p-3 bg-slate-50 border rounded-lg">
                    <label class="block font-semibold mb-1">1. Kartu Hasil Studi (KHS) *</label>
                    <input type="file" name="file_khs" accept=".pdf,.jpg,.jpeg,.png" required class="w-full text-xs">
                </div>
                <div class="p-3 bg-slate-50 border rounded-lg">
                    <label class="block font-semibold mb-1">2. Kartu / Surat Aktif Kuliah *</label>
                    <input type="file" name="file_aktif_kuliah" accept=".pdf,.jpg,.jpeg,.png" required class="w-full text-xs">
                </div>
                <div class="p-3 bg-slate-50 border rounded-lg">
                    <label class="block font-semibold mb-1">3. Kartu Tanda Penduduk (KTP) *</label>
                    <input type="file" name="file_ktp" accept=".pdf,.jpg,.jpeg,.png" required class="w-full text-xs">
                </div>
                <div class="p-3 bg-slate-50 border rounded-lg">
                    <label class="block font-semibold mb-1">4. Kartu Keluarga (KK) *</label>
                    <input type="file" name="file_kk" accept=".pdf,.jpg,.jpeg,.png" required class="w-full text-xs">
                </div>
                <div class="p-3 bg-slate-50 border rounded-lg">
                    <label class="block font-semibold mb-1">5. Halaman Depan Buku Rekening *</label>
                    <input type="file" name="file_rekening" accept=".pdf,.jpg,.jpeg,.png" required class="w-full text-xs">
                </div>
                <div class="p-3 bg-slate-50 border rounded-lg">
                    <label class="block font-semibold mb-1">6. Kartu Tanda Mahasiswa (KTM) *</label>
                    <input type="file" name="file_ktm" accept=".pdf,.jpg,.jpeg,.png" required class="w-full text-xs">
                </div>
                <div class="p-3 bg-slate-50 border rounded-lg md:col-span-2">
                    <label class="block font-semibold mb-1">7. Surat Pernyataan Tidak Menerima Beasiswa di Tempat Lain *</label>
                    <input type="file" name="file_surat_beasiswa" accept=".pdf,.jpg,.jpeg,.png" required class="w-full text-xs">
                </div>
            </div>

            <div class="pt-3 flex justify-end">
                <button type="submit" name="daftar" class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-3 rounded-xl shadow">
                    Kirim Pendaftaran Beasiswa
                </button>
            </div>
        </form>
    </div>

</body>
</html>