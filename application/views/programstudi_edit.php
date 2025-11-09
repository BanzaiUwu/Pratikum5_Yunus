<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Program Studi oleh Muhammad Yunus - 2310010539</title>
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
        input[type="text"] {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus {
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
        }
        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }
        .button-group input, .button-group a {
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
        .button-group input {
            background: #3498db;
            color: white;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
        }
        .button-group input:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.6);
        }
        .back-btn {
            background: #6c757d;
            color: white;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.4);
        }
        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.6);
        }
        @media (max-width: 768px) {
            main {
                padding: 1rem;
            }
            header h1 {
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
    <header>
        <h1>🌙 Form Edit Program Studi</h1>
    </header>

    <main>
        <form action="<?php echo site_url('programstudi/perbaharui/' . $programstudi->id_prodi) ?>" method="post">
            <div>
                <label for="kode_prodi">KODE PRODI</label>
                <input type="text" name="kode_prodi" value="<?php echo $programstudi->kode_prodi ?>" required>
            </div>

            <div>
                <label for="nama_prodi">NAMA PRODI</label>
                <input type="text" name="nama_prodi" value="<?php echo $programstudi->nama_prodi ?>" required>
            </div>

            <div class="button-group">
                <a href="<?= site_url('programstudi') ?>" class="back-btn">Kembali</a>
                <input type="submit" value="Perbaharui">
            </div>
        </form>
    </main>
</body>

</html>
