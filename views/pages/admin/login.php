<?php
require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/auth_controller.php';

$base = BASE_URL;

if ($user = refreshCurrentUser()) {
    if (($user['role'] ?? '') === 'admin') {
        header('Location: ' . $base . '/views/pages/admin/beranda.php');
        exit;
    }
}

$error = $_SESSION['admin_login_error'] ?? '';
unset($_SESSION['admin_login_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $hasil = authAdminLogin([
            'email'    => $_POST['email'] ?? '',
            'password' => $_POST['password'] ?? '',
        ]);
        header('Location: ' . authRedirectUrl($hasil['next']));
    } catch (ApiException $e) {
        $_SESSION['admin_login_error'] = $e->getMessage();
        header('Location: ' . $base . '/views/pages/admin/login.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOLTARA | Login Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #f2faf3;
            font-family: 'DM Sans', sans-serif;
            color: #16271d;
        }
        .card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e4ede5;
            border-radius: 20px;
            padding: 32px 28px;
            box-shadow: 0 18px 45px rgba(0, 63, 46, 0.08);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            font-weight: 800;
            font-size: 20px;
            color: #003f2e;
        }
        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #003f2e;
            color: #d2ef55;
            display: grid;
            place-items: center;
            font-weight: 800;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            background: #eaf6d6;
            color: #2f5114;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 10px;
        }
        h1 { margin: 0 0 6px; font-size: 24px; color: #003f2e; }
        p.sub { margin: 0 0 22px; font-size: 13px; color: #5f6f64; line-height: 1.5; }
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .field { margin-bottom: 16px; }
        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #36473c;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            height: 44px;
            padding: 0 14px;
            border: 1px solid #d7e3d9;
            border-radius: 10px;
            font: inherit;
            font-size: 14px;
            outline: none;
        }
        input:focus { border-color: #003f2e; }
        button {
            width: 100%;
            height: 46px;
            border: 0;
            border-radius: 12px;
            background: #003f2e;
            color: #d2ef55;
            font: inherit;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
        }
        button:hover { filter: brightness(1.08); }
        .back-link {
            display: block;
            margin-top: 18px;
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            color: #4f6357;
            text-decoration: none;
        }
        .back-link:hover { color: #003f2e; }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">
            <span class="brand-mark">V</span>
            <span>VOLTARA Admin</span>
        </div>
        <span class="badge">PANEL OPERASIONAL</span>
        <h1>Masuk Admin</h1>
        <p class="sub">Gunakan email dan kata sandi akun admin untuk mengelola verifikasi mitra driver.</p>

        <?php if ($error !== ''): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="field">
                <label for="email">Email Admin</label>
                <input type="email" id="email" name="email" placeholder="admin@voltara.com" required autofocus>
            </div>
            <div class="field">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
            </div>
            <button type="submit">Masuk ke Panel Admin</button>
        </form>

        <a href="<?= htmlspecialchars($base) ?>/views/pages/landing.php" class="back-link">← Kembali ke Beranda VOLTARA</a>
    </main>
</body>
</html>
