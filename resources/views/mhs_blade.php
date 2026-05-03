<!DOCTYPE html>
<html lang="id">
<head>
    <title>Mahasiswa - Informatika</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f9ff; color: #075985; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); text-align: center; border: 1px solid #bae6fd; }
        .badge { background: #e0f2fe; color: #0369a1; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .logout-btn { display: inline-block; margin-top: 20px; color: #ef4444; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge">Akses via Cookie</span>
        <h1>Halo, Mahasiswa Informatika Universitas Teknologi Sumbawa!</h1>
        <p>Anda berhasil masuk menggunakan teknik <b>Cookie</b>.</p>
        <p>Status: <span style="color: green;">● Aktif</span></p>
        <a href="/logout" class="logout-btn">Keluar dari Sistem</a>
    </div>
</body>
</html>