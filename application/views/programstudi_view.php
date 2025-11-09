<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Program Studi oleh Muhammad Yunus - 2310010539</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        header h1 {
            text-align: center;
            color: #2c3e50;
            font-weight: 600;
            font-size: 2.5rem;
            margin: 2rem 0;
            text-shadow: none;
        }
        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }
        .tambah-btn {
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
        .tambah-btn:hover {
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
        .aksi a:first-child {
            background: #28a745;
            color: white;
        }
        .aksi a:first-child:hover {
            background: #218838;
            transform: translateY(-1px);
        }
        .aksi a:last-child {
            background: #dc3545;
            color: white;
        }
        .aksi a:last-child:hover {
            background: #c82333;
            transform: translateY(-1px);
        }
        .popup-overlay {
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
        .popup {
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
        .popup h2 {
            margin-bottom: 1rem;
            color: #333;
            font-weight: 600;
        }
        .popup p {
            margin-bottom: 2rem;
            color: #666;
        }
        .btn-group {
            display: flex;
            justify-content: space-around;
        }
        .btn-group button {
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .cancel-btn {
            background: #6c757d;
            color: white;
        }
        .cancel-btn:hover {
            background: #5a6268;
        }
        .confirm-btn {
            background: #dc3545;
            color: white;
        }
        .confirm-btn:hover {
            background: #c82333;
        }
        @media (max-width: 768px) {
            main {
                padding: 1rem;
            }
            header h1 {
                font-size: 2rem;
            }
            table {
                font-size: 0.9rem;
            }
            th, td {
                padding: 0.5rem;
            }
            .tambah-btn {
                display: block;
                margin: 0.5rem 0;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Daftar Program Studi - Muhammad Yunus</h1>
</header>

<main>
    <a href="<?php echo site_url('programstudi/tambah') ?>" class="tambah-btn">+ Tambah Program Studi</a>

    <table>
        <thead>
            <tr>
                <th>NO</th>
                <th>KODE PRODI</th>
                <th>NAMA PRODI</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($program_studi as $row) { ?>
                <tr>
                    <td><?php echo $no++ ?></td>
                    <td><?php echo $row->kode_prodi ?></td>
                    <td><?php echo $row->nama_prodi ?></td>
                    <td class="aksi">
                        <a href="<?php echo site_url('programstudi/edit/' . $row->id_prodi) ?>">Edit</a>
                        <a href="#" onclick="showPopup('<?php echo site_url('programstudi/hapus/' . $row->id_prodi) ?>')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>

<!-- Popup Konfirmasi -->
<div class="popup-overlay" id="popupOverlay">
    <div class="popup">
        <h2>Konfirmasi Hapus</h2>
        <p>Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
        <div class="btn-group">
            <button class="cancel-btn" onclick="closePopup()">Batal</button>
            <button class="confirm-btn" id="confirmDeleteBtn">Hapus</button>
        </div>
    </div>
</div>

<script>
    let deleteUrl = "";

    function showPopup(url) {
        deleteUrl = url;
        document.getElementById('popupOverlay').style.display = 'flex';
    }

    function closePopup() {
        document.getElementById('popupOverlay').style.display = 'none';
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        window.location.href = deleteUrl;
    });
</script>

</body>
</html>
