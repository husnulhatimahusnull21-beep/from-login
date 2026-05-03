<!DOCTYPE html>
<html lang="id">
<head>
    <title>Panel Admin - HMIT</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #fef2f2; color: #991b1b; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); text-align: center; border: 1px solid #fecaca; }
        .badge { background: #fee2e2; color: #b91c1c; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .logout-btn { display: inline-block; margin-top: 20px; color: #444; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge">Akses Session</span>
        <h1>Panel Kendali Admin</h1>
        <p>Anda berhasil masuk menggunakan teknik <b>Session </b>.</p>
        <p>ID Sesi: <span style="font-family: monospace;">{{ session()->getId() }}</span></p>
        <a href="/logout" class="logout-btn">Log out Safe</a>
    </div>
</body>
</html>