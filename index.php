<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tabungin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .hero {
            height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background: linear-gradient(rgba(255,255,255,0.8), rgba(255,255,255,0.8)), url('logo.png');
            background-size: cover;
        }
        .hero h1 { font-size: 3.5rem; color: var(--primary-red); margin-bottom: 10px; }
        .hero p { font-size: 1.2rem; color: var(--grey-text); max-width: 600px; margin-bottom: 30px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">TABUNGIN</div>
        <div>
            <a href="login.php" class="btn" style="color: white;">Masuk</a>
            <a href="register.php" class="btn btn-primary" style="background: white; color: var(--primary-red); margin-left: 10px;">Daftar</a>
        </div>
    </nav>

    <header class="hero">
        <h1>Nabung Gak Pake Tapi.</h1>
        <p>Kelola keuangan, buat target impian, dan pantau progress tabunganmu dengan cara yang paling tenang dan menyenangkan.</p>
        <div style="display: flex; gap: 15px;">
            <a href="register.php" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">Mulai Sekarang</a>
        </div>
    </header>

    <section class="container" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: -50px;">
        <div class="card" style="text-align: center;">
            <h3>🎯 Set Target</h3>
            <p>Tentukan nominal impianmu, mulai dari gadget hingga liburan.</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3>📊 Pantau Progress</h3>
            <p>Visualisasi persentase tabungan yang bikin kamu makin semangat.</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3>🔒 Aman & Privat</h3>
            <p>Data keuanganmu tersimpan rapi dengan enkripsi tingkat tinggi.</p>
        </div>
    </section>
</body>
</html>