<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login HMIT</title>
    <style>
        :root {
            --soft-pink: #ffc0cb;
            --deep-pink: #ff69b4;
            --glass-white: rgba(255, 255, 255, 0.8);
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--soft-pink) 0%, #fce4ec 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: var(--glass-white);
            backdrop-filter: blur(10px);
            width: 400px;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            text-align: center;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .tab-nav {
            display: flex;
            background: rgba(0,0,0,0.05);
            border-radius: 12px;
            margin-bottom: 25px;
            padding: 5px;
        }

        .tab-btn {
            flex: 1;
            padding: 10px;
            border: none;
            background: none;
            cursor: pointer;
            font-weight: 600;
            color: #666;
            transition: 0.3s;
            border-radius: 10px;
        }

        .tab-btn.active {
            background: white;
            color: var(--deep-pink);
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .form-content { display: none; }
        .form-content.active { display: block; animation: fadeIn 0.5s; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        input {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }

        input:focus { border-color: var(--deep-pink); box-shadow: 0 0 8px rgba(255, 105, 180, 0.2); }

        .btn-submit {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(to right, var(--deep-pink), #ff1493);
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255, 105, 180, 0.4); }

        .error-box { background: #ffebee; color: #c62828; padding: 10px; border-radius: 8px; margin-bottom: 10px; font-size: 0.9em; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="tab-nav">
        <button class="tab-btn active" onclick="switchForm('mahasiswa', this)">Mahasiswa</button>
        <button class="tab-btn" onclick="switchForm('admin', this)">Admin</button>
    </div>

    <div id="mahasiswa" class="form-content active">
        <h3>Login Mahasiswa</h3>
        <p style="font-size: 0.8em; color: #888;">Metode Cookie</p>
        <form action="{{ url('/login-mahasiswa') }}" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Email Mahasiswa" required>
            <input type="password" name="password" placeholder="Kata Sandi" required>
            <button type="submit" class="btn-submit">Masuk Sekarang</button>
        </form>
    </div>

    <div id="admin" class="form-content">
        <h3>Login Admin</h3>
        <p style="font-size: 0.8em; color: #888;">Metode Session</p>

        @if(session('error'))
            <div class="error-box">{{ session('error') }}</div>
        @endif

        <form action="{{ url('/login-admin') }}" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Email Admin" required>
            <input type="password" name="password" placeholder="Kata Sandi" required>
            <button type="submit" class="btn-submit" style="background: linear-gradient(to right, #6a11cb, #2575fc);">Masuk Admin</button>
        </form>
    </div>
</div>

<script>
    function switchForm(type, element) {
        document.querySelectorAll('.form-content').forEach(f => f.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(type).classList.add('active');
        element.classList.add('active');
    }
</script>

</body>
</html>