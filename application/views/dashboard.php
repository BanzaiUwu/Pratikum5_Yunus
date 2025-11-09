<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard - Muhammad Yunus (2310010539)</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
        }
        .dashboard-container {
            max-width: 800px;
            width: 90%;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            padding: 3rem;
            text-align: center;
        }
        h1 {
            color: #2c3e50;
            font-weight: 600;
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: none;
        }
        p {
            color: #666;
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        .menu {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        .menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            text-decoration: none;
            color: #333;
            width: 200px;
        }
        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        .menu-item i {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 1rem;
        }
        .menu-item h3 {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .menu-item p {
            font-size: 0.9rem;
            color: #666;
        }
        footer {
            margin-top: 3rem;
            color: #2c3e50;
            font-size: 0.9rem;
        }
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 2rem;
            }
            h1 {
                font-size: 2.5rem;
            }
            .menu {
                gap: 1rem;
            }
            .menu-item {
                width: 150px;
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h1>Selamat Datang di Dashboard</h1>
        <p>Kelola data mahasiswa dan program studi dengan mudah</p>

        <div class="menu">
            <a href="<?php echo site_url('mahasiswa') ?>" class="menu-item">
                
                <h3>Data Mahasiswa</h3>
            </a>
            <a href="<?php echo site_url('programstudi') ?>" class="menu-item">
                <h3>Program Studi</h3>
            </a>
        </div>

        <footer>
            © 2025 Muhammad Yunus — Sistem Informasi Akademik
        </footer>
    </div>
</body>
</html>
