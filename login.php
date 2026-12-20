<?php
session_start();

// Jika user sudah login, arahkan ke dashboard
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header('Location: index.php');
    exit;
}

require_once('koneksi.php');

$error = false;
$errorMsg = 'Username atau password salah!';

if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = true;
        $errorMsg = 'Username dan password wajib diisi!';
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id_user, username, password, user_role FROM users WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['login']    = true;
                $_SESSION['id_user']  = $row['id_user'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['role']     = $row['user_role'];

                mysqli_stmt_close($stmt);
                header("Location: index.php");
                exit;
            }
        }
        mysqli_stmt_close($stmt);
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - RaF Buku Tamu</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body.bg-gradient-primary {
            background-color: #1e3a8a;
            background-image: linear-gradient(135deg, #1e3a8a 0%, #172554 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-brand-panel {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem;
            text-align: center;
        }
        .card {
            border-radius: 1rem;
        }
    </style>
</head>
<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10 col-md-9">
                <?php if ($error) : ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($errorMsg); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <div class="card o-hidden border-0 shadow-lg my-3">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-flex login-brand-panel">
                                <i class="fas fa-book-open fa-5x mb-4"></i>
                                <h2 class="font-weight-bold mb-2">RaF Buku Tamu</h2>
                                <p class="mb-0 text-white-50">Sistem Manajemen Data Kunjungan Tamu Berbasis Web</p>
                            </div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center mb-4">
                                        <div class="d-lg-none mb-2 text-primary">
                                            <i class="fas fa-book-open fa-3x"></i>
                                        </div>
                                        <h1 class="h4 text-gray-900 font-weight-bold">Selamat Datang!</h1>
                                        <p class="text-muted small">Silakan masuk ke akun Anda</p>
                                    </div>

                                    <form method="post" action="" class="user">
                                        <div class="form-group">
                                            <label for="username" class="small font-weight-bold text-gray-700">Username</label>
                                            <input type="text" class="form-control form-control-user" id="username" name="username"
                                                placeholder="Masukkan username..." value="<?= htmlspecialchars($_POST['username'] ?? ''); ?>" required autofocus>
                                        </div>
                                        <div class="form-group">
                                            <label for="password" class="small font-weight-bold text-gray-700">Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control form-control-user" id="password" name="password"
                                                    placeholder="Masukkan password..." required>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                                                        style="border-top-right-radius: 10rem; border-bottom-right-radius: 10rem;"
                                                        title="Tampilkan/Sembunyikan Password">
                                                        <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" name="login" class="btn btn-primary btn-user btn-block font-weight-bold mt-4">
                                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>
