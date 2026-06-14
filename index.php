<?php
include 'koneksi.php';
session_start();

// Atur zona waktu
date_default_timezone_set('Asia/Jakarta');

// Handler AJAX untuk Simpan TTD dan Ubah Status
if (isset($_POST['aksi']) && $_POST['aksi'] == 'simpan_ttd') {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $ttd = mysqli_real_escape_string($koneksi, $_POST['ttd']);
    
    $query = "UPDATE kontrak SET status='Selesai', ttd='$ttd' WHERE id='$id'";
    if (mysqli_query($koneksi, $query)) {
        echo "sukses";
    } else {
        echo "gagal";
    }
    exit;
}

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Proses Hapus Data Kontrak
if (isset($_GET['hapus'])) {
    $id_hapus = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    
    $cek_file = mysqli_query($koneksi, "SELECT file_dokumen FROM kontrak WHERE id='$id_hapus'");
    if ($row_file = mysqli_fetch_assoc($cek_file)) {
        if (!empty($row_file['file_dokumen']) && file_exists("uploads/" . $row_file['file_dokumen'])) {
            unlink("uploads/" . $row_file['file_dokumen']);
        }
    }

    $query_hapus = "DELETE FROM kontrak WHERE id='$id_hapus'";
    if (mysqli_query($koneksi, $query_hapus)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='index.php';</script>";
    }
    exit;
}

// Proses Edit Data Kontrak
if (isset($_POST['edit_kontrak'])) {
    $id_edit = mysqli_real_escape_string($koneksi, $_POST['id_edit']);
    $nama_klien_edit = mysqli_real_escape_string($koneksi, $_POST['nama_klien_edit']);
    
    // Cek apakah ada file dokumen baru yang diunggah
    if (isset($_FILES['dokumen_edit']) && $_FILES['dokumen_edit']['error'] == 0) {
        // Hapus file lama terlebih dahulu
        $cek_file = mysqli_query($koneksi, "SELECT file_dokumen FROM kontrak WHERE id='$id_edit'");
        if ($row_file = mysqli_fetch_assoc($cek_file)) {
            if (!empty($row_file['file_dokumen']) && file_exists("uploads/" . $row_file['file_dokumen'])) {
                unlink("uploads/" . $row_file['file_dokumen']);
            }
        }

        // Upload file baru
        $folder_tujuan = "uploads/";
        if (!is_dir($folder_tujuan)) {
            mkdir($folder_tujuan, 0777, true);
        }
        $nama_file_asli = basename($_FILES["dokumen_edit"]["name"]);
        $nama_file_baru = time() . "_" . str_replace(" ", "_", $nama_file_asli);
        $path_file = $folder_tujuan . $nama_file_baru;
        
        move_uploaded_file($_FILES["dokumen_edit"]["tmp_name"], $path_file);
        
        // Update query dengan file baru
        $query_edit = "UPDATE kontrak SET nama_klien='$nama_klien_edit', file_dokumen='$nama_file_baru' WHERE id='$id_edit'";
    } else {
        // Update query tanpa mengubah file
        $query_edit = "UPDATE kontrak SET nama_klien='$nama_klien_edit' WHERE id='$id_edit'";
    }

    if (mysqli_query($koneksi, $query_edit)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!'); window.location='index.php';</script>";
    }
    exit;
}

// Proses Simpan Data & Upload File (Tambah Baru)
if (isset($_POST['simpan_kontrak'])) {
    $nama_klien = mysqli_real_escape_string($koneksi, $_POST['nama_klien']);
    
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $jam_sekarang = date('H:i:s');
    $tanggal_indo = date('d') . ' ' . $bulan[(int)date('m')] . ' ' . date('Y') . ' - ' . $jam_sekarang;

    $nama_file_baru = "";
    if (isset($_FILES['dokumen']) && $_FILES['dokumen']['error'] == 0) {
        $folder_tujuan = "uploads/";
        if (!is_dir($folder_tujuan)) {
            mkdir($folder_tujuan, 0777, true);
        }
        
        $nama_file_asli = basename($_FILES["dokumen"]["name"]);
        $nama_file_baru = time() . "_" . str_replace(" ", "_", $nama_file_asli);
        $path_file = $folder_tujuan . $nama_file_baru;
        
        move_uploaded_file($_FILES["dokumen"]["tmp_name"], $path_file);
    }

    $query = "INSERT INTO kontrak (nama_klien, tanggal, status, file_dokumen) VALUES ('$nama_klien', '$tanggal_indo', 'Menunggu TTD', '$nama_file_baru')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>window.location='index.php?success=1';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan data ke database!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Kontrak Digital</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-900 via-purple-900 to-gray-900 min-h-screen text-white font-sans p-6">

    <audio id="notif-sound" src="https://www.soundjay.com/buttons/sounds/button-09.mp3"></audio>

    <nav class="glass rounded-xl p-4 flex justify-between items-center mb-8 shadow-lg">
        <h1 class="text-2xl font-bold tracking-wider">DocuSign<span class="text-blue-400">Pro</span></h1>
        <div>
            <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-5 py-2 rounded-lg font-semibold transition-all">
                Logout
            </a>
        </div>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-1 space-y-8">
            <div class="glass p-5 rounded-xl shadow-lg">
                <h2 class="text-xl font-semibold mb-3">Panduan Penggunaan</h2>
                <iframe class="w-full aspect-video rounded-lg shadow-sm" src="https://www.youtube.com/embed/n7jIdXhMjis" title="Panduan Pengguna" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>

            <div class="glass p-5 rounded-xl shadow-lg">
                <h2 class="text-xl font-semibold mb-4">Buat Kontrak Baru</h2>
                <form id="formKontrak" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
                    <div>
                        <label class="block text-sm mb-1">Nama Klien</label>
                        <input type="text" name="nama_klien" class="w-full bg-transparent border border-gray-400 rounded p-2 text-white focus:outline-none focus:border-blue-400" placeholder="Masukkan nama..." required>
                    </div>
                    <div>
                        <label class="block text-sm mb-1">Lampiran Dokumen</label>
                        <input type="file" name="dokumen" class="w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    <button type="submit" name="simpan_kontrak" class="w-full bg-green-500 hover:bg-green-600 py-2 rounded-lg font-bold transition-all">
                        Simpan Data
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-8">
            <div class="glass p-6 rounded-xl shadow-lg">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold">Daftar Kontrak</h2>
                    <input type="text" id="searchInput" onkeyup="cariData()" class="bg-transparent border border-gray-400 rounded-full px-4 py-1 text-white focus:outline-none focus:border-blue-400" placeholder="Cari data...">
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="dataTable">
                        <thead>
                            <tr class="border-b border-gray-500">
                                <th class="p-3">ID</th>
                                <th class="p-3">Nama Klien</th>
                                <th class="p-3">Waktu Dibuat</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Tanda Tangan</th>
                                <th class="p-3 w-32 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php
                            $query = "SELECT * FROM kontrak ORDER BY id DESC";
                            $result = mysqli_query($koneksi, $query);
                            
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $isSelesai = ($row['status'] == 'Selesai');
                                    $badgeColor = $isSelesai ? 'bg-green-500/20 text-green-300' : 'bg-yellow-500/20 text-yellow-300';
                                    ?>
                                    <tr class="border-b border-gray-600 hover:bg-white/5 transition-all">
                                        <td class="p-3">#<?php echo sprintf("%03d", $row['id']); ?></td>
                                        <td class="p-3"><?php echo htmlspecialchars($row['nama_klien']); ?></td>
                                        <td class="p-3 text-sm"><?php echo htmlspecialchars($row['tanggal']); ?></td>
                                        <td class="p-3"><span class="<?php echo $badgeColor; ?> px-2 py-1 rounded text-xs"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                        <td class="p-3">
                                            <?php if (!empty($row['ttd'])): ?>
                                                <img src="<?php echo $row['ttd']; ?>" class="h-8 bg-white rounded p-0.5 inline-block align-middle" alt="TTD">
                                            <?php else: ?>
                                                <span class="text-gray-500 text-sm">Belum TTD</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="p-3 space-y-1">
                                            <?php if (!$isSelesai): ?>
                                                <button onclick="bukaModalTTD(<?php echo $row['id']; ?>)" class="bg-purple-500 hover:bg-purple-600 px-3 py-1 rounded text-sm block w-full text-center">Buka TTD</button>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($row['file_dokumen'])): ?>
                                                <a href="uploads/<?php echo $row['file_dokumen']; ?>" target="_blank" class="bg-blue-500 hover:bg-blue-600 px-3 py-1 rounded text-sm text-white block w-full text-center">Dokumen</a>
                                            <?php endif; ?>

                                            <button onclick="bukaModalEdit('<?php echo $row['id']; ?>', '<?php echo htmlspecialchars(addslashes($row['nama_klien'])); ?>')" class="bg-yellow-500 hover:bg-yellow-600 px-3 py-1 rounded text-sm text-black font-semibold block w-full text-center mt-1">Edit</button>

                                            <a href="?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini beserta filenya?')" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-sm text-white block w-full text-center mt-1">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='6' class='p-3 text-center text-gray-400'>Belum ada data kontrak.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex gap-2">
                    <button onclick="exportPDF()" class="bg-red-600 hover:bg-red-500 px-4 py-2 rounded text-sm font-bold">Export PDF</button>
                    <button onclick="exportExcel()" class="bg-green-700 hover:bg-green-600 px-4 py-2 rounded text-sm font-bold">Export Excel</button>
                </div>
            </div>
        </div>
    </div>

    <div id="editModal" class="fixed inset-0 bg-black/60 hidden justify-center items-center backdrop-blur-sm z-50">
        <div class="glass p-6 rounded-2xl w-[400px] relative">
            <button onclick="toggleModal('editModal')" class="absolute top-3 right-4 text-gray-300 hover:text-white text-xl">&times;</button>
            <h2 class="text-xl font-bold mb-4">Edit Data Kontrak</h2>
            
            <form method="POST" action="" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" id="id_edit" name="id_edit">
                
                <div>
                    <label class="block text-sm mb-1">Nama Klien</label>
                    <input type="text" id="nama_klien_edit" name="nama_klien_edit" class="w-full bg-black/30 border border-gray-400 rounded p-2 text-white focus:outline-none focus:border-blue-400" required>
                </div>
                
                <div>
                    <label class="block text-sm mb-1">Perbarui Dokumen (Opsional)</label>
                    <input type="file" name="dokumen_edit" class="w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah file dokumen sebelumnya.</p>
                </div>
                
                <button type="submit" name="edit_kontrak" class="w-full bg-yellow-500 hover:bg-yellow-600 py-2 rounded-lg font-bold text-black transition-all mt-4">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <div id="ttdModal" class="fixed inset-0 bg-black/60 hidden justify-center items-center backdrop-blur-sm z-50">
        <div class="glass p-6 rounded-2xl w-[500px] relative">
            <button onclick="toggleModal('ttdModal')" class="absolute top-3 right-4 text-gray-300 hover:text-white text-xl">&times;</button>
            <h2 class="text-xl font-bold mb-4">Tanda Tangan Digital</h2>
            <div class="bg-white rounded-lg p-1 mb-4">
                <canvas id="signatureCanvas" width="450" height="200" class="border border-gray-300 rounded cursor-crosshair w-full"></canvas>
            </div>
            <div class="flex gap-3 justify-end">
                <button onclick="clearCanvas()" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded text-sm">Hapus</button>
                <button onclick="saveSignature()" class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded text-sm">Simpan TTD</button>
            </div>
        </div>
    </div>

    <script>
        let IDKontrakAktif = null;

        <?php if (isset($_GET['success'])): ?>
        window.onload = function() {
            document.getElementById('notif-sound').play();
            alert("Data sukses ditambahkan ke Database!");
            window.history.replaceState({}, document.title, "index.php");
        }
        <?php endif; ?>

        function toggleModal(modalID) {
            const modal = document.getElementById(modalID);
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } else {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        // Fungsi Buka Modal Edit dan Isi Datanya
        function bukaModalEdit(id, namaKlien) {
            document.getElementById('id_edit').value = id;
            document.getElementById('nama_klien_edit').value = namaKlien;
            toggleModal('editModal');
        }

        function bukaModalTTD(id) {
            IDKontrakAktif = id;
            clearCanvas();
            toggleModal('ttdModal');
        }

        function cariData() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.getElementById('tableBody').getElementsByTagName('tr');
            
            for (let i = 0; i < rows.length; i++) {
                const namaKlien = rows[i].getElementsByTagName('td')[1];
                if (namaKlien) {
                    const teksNama = namaKlien.innerText.toLowerCase();
                    if (teksNama.includes(input)) {
                        rows[i].style.display = "";
                    } else {
                        rows[i].style.display = "none";
                    }
                }
            }
        }

        function exportExcel() {
            const table = document.getElementById('dataTable');
            const cloneTable = table.cloneNode(true);
            for (let i = 0; i < cloneTable.rows.length; i++) {
                cloneTable.rows[i].deleteCell(-1);
            }
            const ws = XLSX.utils.table_to_sheet(cloneTable);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Daftar_Kontrak");
            XLSX.writeFile(wb, "Data_Kontrak.xlsx");
        }

        function exportPDF() {
            const element = document.getElementById('dataTable').cloneNode(true);
            const rows = element.rows;
            for (let i = 0; i < rows.length; i++) {
                rows[i].deleteCell(-1); 
            }
            const opt = {
                margin:       0.5,
                filename:     'Data_Kontrak.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
            };
            element.style.color = 'black';
            element.style.backgroundColor = 'white';
            html2pdf().set(opt).from(element).save();
        }

        const canvas = document.getElementById('signatureCanvas');
        const ctx = canvas.getContext('2d');
        let isDrawing = false;

        canvas.addEventListener('mousedown', (e) => { isDrawing = true; draw(e); });
        canvas.addEventListener('mouseup', () => { isDrawing = false; ctx.beginPath(); });
        canvas.addEventListener('mousemove', draw);

        function draw(e) {
            if (!isDrawing) return;
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.strokeStyle = '#000'; 
            const rect = canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            ctx.lineTo(x, y);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(x, y);
        }

        function clearCanvas() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        }

        function saveSignature() {
            if (IDKontrakAktif === null) return;
            const dataURL = canvas.toDataURL(); 
            const formData = new FormData();
            formData.append('aksi', 'simpan_ttd');
            formData.append('id', IDKontrakAktif);
            formData.append('ttd', dataURL);

            fetch('index.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim() === 'sukses') {
                    alert("Tanda tangan disimpan, status berubah menjadi Selesai!");
                    toggleModal('ttdModal');
                    location.reload(); 
                } else {
                    alert("Gagal memperbarui database!");
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("Terjadi kesalahan koneksi sistem!");
            });
        }
    </script>
</body>
</html>