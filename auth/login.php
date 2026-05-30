<?php
session_start();
require '../config/koneksi.php';

if (isset($_SESSION['login'])) {
    if ($_SESSION['id_level'] == 1) header("Location: ../admin/dashboard.php");
    elseif ($_SESSION['id_level'] == 2) header("Location: ../kasir/dashboard.php");
    elseif ($_SESSION['id_level'] == 3) header("Location: ../customer/dashboard.php");
    exit();
}

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = $conn->prepare("SELECT * FROM user_login WHERE username = ?");
    $query->execute([$username]);
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if($user) {
        if($password == $user['password']) {
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['id_level'] = $user['id_level'];
            $_SESSION['username'] = $user['username'];

            if($user['id_level'] == 1) header("Location: ../admin/dashboard.php");
            elseif($user['id_level'] == 2) header("Location: ../kasir/dashboard.php");
            elseif($user['id_level'] == 3) header("Location: ../customer/dashboard.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Bagas Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --primary-blue: #00a8ff; --dark-blue: #007bff; --soft-blue: #e3f2fd; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fbff 0%, var(--soft-blue) 100%);
            min-height: 100vh; display: flex; align-items: center;
        }
        .login-card {
            border: none; border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,123,255,0.1) !important;
            padding: 40px; background: white; position: relative;
        }
        .btn-close-custom {
            position: absolute; top: 20px; right: 20px;
            color: #ccc; font-size: 1.2rem; transition: 0.3s; text-decoration: none;
        }
        .btn-close-custom:hover { color: #ff4757; transform: rotate(90deg); }
        .icon-box {
            width: 60px; height: 60px; background-color: var(--soft-blue);
            color: var(--primary-blue); border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px; font-size: 1.8rem;
        }
        .btn-custom {
            background-color: var(--primary-blue); color: white;
            border-radius: 12px; padding: 12px; font-weight: 600;
            transition: 0.3s; border: none;
        }
        .btn-custom:hover {
            background-color: var(--dark-blue); color: white;
            box-shadow: 0 5px 15px rgba(0,168,255,0.3); transform: translateY(-2px);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card shadow">
                <a href="../index.php" class="btn-close-custom"><i class="fa-solid fa-xmark"></i></a>
                <div class="text-center mb-4">
                    <div class="icon-box"><i class="fa-solid fa-lock"></i></div>
                    <h3 class="fw-bold text-dark">Login</h3>
                    <p class="text-muted small">Masuk ke akun Bagas Sport Anda</p>
                </div>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger py-2 small text-center border-0 rounded-3"><?= $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Username</label>
                        <input type="text" name="username" class="form-control rounded-3" placeholder="Username" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Password</label>
                        <input type="password" name="password" class="form-control rounded-3" placeholder="Password" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-custom w-100 shadow-sm">Login Sekarang</button>
                </form>
                <div class="text-center mt-4">
                    <p class="small text-muted mb-1">Belum punya akun?</p>
                    <a href="regist.php" class="fw-bold text-decoration-none" style="color: var(--dark-blue);">Daftar Member Baru</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>