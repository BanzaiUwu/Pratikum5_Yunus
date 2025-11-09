<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Data Mahasiswa - Muhammad Yunus (2310010539)</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            color: #333;
            line-height: 1.6;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            font-weight: 600;
            font-size: 2.5rem;
            margin: 2rem 0;
        }
        .table-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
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
        footer {
            text-align: center;
            padding: 2rem;
            color: #2c3e50;
            font-size: 0.9rem;
            background: rgba(52, 152, 219, 0.1);
            margin-top: 2rem;
        }
        .btn {
            display: inline-block;
            text-align: center;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 500;
            font-size: 14px;
            padding: 12px 24px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-kembali {
            background: #6c757d;
            color: white;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.4);
        }
        .btn-kembali:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.6);
        }
        @media (max-width: 768px) {
            .table-container {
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
        }
    </style>
</head>

<body>
    <h2>Daftar Mahasiswa</h2>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID Mahasiswa</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($mahasiswa as $mhs): ?>
                <tr>
                    <td><?= $mhs->id_mahasiswa ?></td>
                    <td><?= $mhs->NIM ?></td>
                    <td><?= $mhs->nama_mhs ?></td>
                    <td><?= $mhs->nama_prodi ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div style="text-align: center; margin: 2rem 0;">
        <a href="<?php echo site_url('mahasiswa') ?>" class="btn btn-kembali">Kembali</a>
    </div>

    <footer>
        &copy; <?php echo date('Y'); ?> Muhammad Yunus • Print Data Mahasiswa
    </footer>
</body>
</html>
