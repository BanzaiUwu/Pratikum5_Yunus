<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - Muhammad Yunus (2310010539)</title>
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
        h1 {
            text-align: center;
            color: #2c3e50;
            font-weight: 600;
            font-size: 2.5rem;
            margin: 2rem 0;
            text-shadow: none;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            font-weight: 500;
            margin-bottom: 5px;
        }
        input[type="text"], select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus, select:focus {
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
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
        .btn-update {
            background: #3498db;
            color: white;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
        }
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.6);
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
        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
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
            h1 {
                font-size: 2rem;
            }
            .button-group {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>

<body>
    <h1>Form Edit Mahasiswa</h1>

    <div class="container">
        <form action="<?php echo site_url('mahasiswa/perbaharui/' . $mahasiswa->id_mahasiswa) ?>" method="post">
            <label for="nim">NIM</label>
            <input type="text" name="nim" id="nim" value="<?php echo $mahasiswa->NIM ?>" required>

            <label for="nama_mhs">Nama Mahasiswa</label>
            <input type="text" name="nama_mhs" id="nama_mhs" value="<?php echo $mahasiswa->nama_mhs ?>" required>

            <label for="id_prodi">Program Studi</label>
            <select name="id_prodi" id="id_prodi" required>
                <option value="" disabled>Pilih Program Studi</option>
                <?php foreach($program_studi as $prodi): ?>
                    <option value="<?= $prodi->id_prodi ?>" <?= $mahasiswa->id_prodi == $prodi->id_prodi ? 'selected' : '' ?>>
                        <?= $prodi->nama_prodi ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div class="button-group">
                <input type="submit" value="Perbaharui" class="btn btn-update">
                <a href="<?php echo site_url('mahasiswa') ?>" class="btn btn-kembali">Kembali</a>
            </div>
        </form>
    </div>

    <footer>
        &copy; <?php echo date('Y'); ?> Muhammad Yunus • Edit Mahasiswa
    </footer>
</body>
</html>
