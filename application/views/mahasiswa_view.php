<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Data Mahasiswa - Muhammad Yunus (2310010539)</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            min-height: 100vh;
            color: #333;
            line-height: 1.6;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            font-weight: 600;
            font-size: 2.5rem;
            margin: 2rem 0;
            text-shadow: none;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }
        .btn-tambah, .btn-cetak {
            display: inline-block;
            padding: 12px 24px;
            margin: 1rem 0.5rem 2rem 0;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
        }
        .btn-tambah:hover, .btn-cetak:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.6);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        thead {
            background: #3498db;
            color: white;
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }
        tbody tr {
            transition: all 0.3s ease;
        }
        tbody tr:hover {
            background: #f8f9ff;
            transform: scale(1.01);
        }
        .aksi a {
            display: inline-block;
            padding: 6px 12px;
            margin: 0 2px;
            text-decoration: none;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .edit {
            background: #28a745;
            color: white;
        }
        .edit:hover {
            background: #218838;
            transform: translateY(-1px);
        }
        .hapus {
            background: #dc3545;
            color: white;
        }
        .hapus:hover {
            background: #c82333;
            transform: translateY(-1px);
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 90%;
            text-align: center;
            animation: modalAppear 0.3s ease-out;
        }
        @keyframes modalAppear {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        .modal h3 {
            margin-bottom: 1rem;
            color: #333;
            font-weight: 600;
        }
        .modal p {
            margin-bottom: 2rem;
            color: #666;
        }
        .modal-btn {
            padding: 10px 20px;
            margin: 0 10px;
            border: none;
            border-radius: 25px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-batal {
            background: #6c757d;
            color: white;
        }
        .btn-batal:hover {
            background: #5a6268;
        }
        .btn-hapus {
            background: #dc3545;
            color: white;
            text-decoration: none;
        }
        .btn-hapus:hover {
            background: #c82333;
        }
        footer {
            text-align: center;
            padding: 2rem;
            color: #2c3e50;
            font-size: 0.9rem;
            background: rgba(52, 152, 219, 0.1);
            margin-top: 2rem;
        }
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            h2 {
                font-size: 2rem;
            }
            table {
                font-size: 0.9rem;
            }
            th, td {
                padding: 0.5rem;
            }
            .btn-tambah, .btn-cetak {
                display: block;
                margin: 0.5rem 0;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <h2>Selamat Datang di Web Muhammad Yunus</h2>

    <div class="container">
        <a href="<?php echo site_url('mahasiswa/tambah') ?>" class="btn-tambah">+ Tambah Mahasiswa</a>
        <a href="<?php echo site_url('mahasiswa/cetak') ?>" class="btn-cetak">🖨️ Cetak</a>

        <table>
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Program Studi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($mahasiswa as $row) { ?>
                <tr>
                    <td><?php echo $no++ ?></td>
                    <td><?php echo $row->NIM ?></td>
                    <td><?php echo $row->nama_mhs ?></td>
                    <td><?php echo $row->nama_prodi ?></td>
                    <td class="aksi">
                        <a href="<?php echo site_url('mahasiswa/edit/' . $row->id_mahasiswa) ?>" class="edit">Edit</a>
                        <a href="javascript:void(0)" class="hapus" onclick="showModal('<?php echo site_url('mahasiswa/hapus/' . $row->id_mahasiswa) ?>')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- 🪟 Modal Hapus -->
    <div class="modal" id="hapusModal">
        <div class="modal-content">
            <h3>Konfirmasi Hapus</h3>
            <p>Apakah Anda yakin ingin menghapus data mahasiswa ini?</p>
            <div>
                <button class="modal-btn btn-batal" onclick="closeModal()">Batal</button>
                <a id="btnHapusLink" href="#" class="modal-btn btn-hapus">Hapus</a>
            </div>
        </div>
    </div>
    <script>
        // Fungsi untuk menampilkan modal konfirmasi hapus
        function showModal(hapusUrl) {
            const modal = document.getElementById('hapusModal');
            const link = document.getElementById('btnHapusLink');
            modal.style.display = 'flex';  // Tampilkan modal
            link.href = hapusUrl;          // Set tautan hapus dinamis
        }

        // Fungsi untuk menutup modal
        function closeModal() {
            const modal = document.getElementById('hapusModal');
            modal.style.display = 'none';
        }

        // Tutup modal jika pengguna klik di luar kotak modal
        window.onclick = function(event) {
            const modal = document.getElementById('hapusModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>

    <footer>
        © 2025 Muhammad Yunus — Sistem Data Mahasiswa
    </footer>
