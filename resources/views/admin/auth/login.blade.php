<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Artha Wangsa Sentosa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --forest: #2A4A1E; --green-main: #3E6B2A; --sage: #C5DBA8; --sage-pale: #E8F3DA;
            --cream: #F5F7F0; --ivory: #FDFDF8; --dark: #1C2E14; --mid: #5A6651; --border: #D4E4C0;
            --radius: 10px; --radius-sm: 8px; --shadow-md: 0 10px 32px rgba(30,60,20,.14);
            --danger: #B4413A; --danger-soft: rgba(180,65,58,.1);
        }
        body {
            font-family: 'Inter', sans-serif; color: var(--dark); background: var(--forest);
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem;
            background-image: radial-gradient(circle at 15% 20%, rgba(94,143,62,.35), transparent 45%),
                               radial-gradient(circle at 85% 85%, rgba(200,168,75,.25), transparent 45%);
        }
        .login-box {
            width: 100%; max-width: 400px; background: var(--ivory); border-radius: var(--radius);
            box-shadow: var(--shadow-md); padding: 2.5rem 2.25rem;
        }
        .brand { text-align: center; margin-bottom: 2rem; }
        .brand .name { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1.35rem; color: var(--forest); }
        .brand .desc { font-size: .82rem; color: var(--mid); margin-top: .3rem; }
        .form-group { margin-bottom: 1.15rem; }
        .form-group label { display: block; font-size: .82rem; font-weight: 600; margin-bottom: .4rem; }
        .form-control {
            width: 100%; padding: .7rem .95rem; border: 1.5px solid var(--border); border-radius: var(--radius-sm);
            font-family: inherit; font-size: .9rem; background: var(--ivory); color: var(--dark);
        }
        .form-control:focus { outline: none; border-color: var(--green-main); }
        .checkbox-row { display: flex; align-items: center; gap: .5rem; margin-bottom: 1.5rem; font-size: .85rem; color: var(--mid); }
        .btn-submit {
            width: 100%; padding: .8rem; border: none; border-radius: var(--radius-sm);
            background: var(--green-main); color: var(--ivory); font-family: inherit; font-size: .9rem; font-weight: 700;
            cursor: pointer; transition: background .15s;
        }
        .btn-submit:hover { background: var(--forest); }
        .alert-error {
            background: var(--danger-soft); color: var(--danger); border: 1px solid rgba(180,65,58,.25);
            padding: .75rem 1rem; border-radius: var(--radius-sm); font-size: .85rem; margin-bottom: 1.25rem;
        }
        .back-link { display: block; text-align: center; margin-top: 1.5rem; font-size: .82rem; color: var(--mid); text-decoration: none; }
        .back-link:hover { color: var(--green-main); }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="brand">
            <div class="name">Artha Wangsa Sentosa</div>
            <div class="desc">Login Owner &amp; Pegawai</div>
        </div>

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="checkbox-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn-submit">Masuk</button>
        </form>

        <a href="{{ url('/') }}" class="back-link">&larr; Kembali ke situs</a>
    </div>
</body>
</html>
