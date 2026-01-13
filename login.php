<?php
    // admin/login.php

    include 'header.php'; // Ambil header (tanpa sidebar)
    include '../koneksi.php'; // Ambil data admin (diasumsikan file ini mendefinisikan ADMIN_USER dan ADMIN_PASS)

    $error = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Cek kredensial
        // Perhatian: ADMIN_USER dan ADMIN_PASS harus didefinisikan di '../koneksi.php'
        if ($username === ADMIN_USER && $password === ADMIN_PASS){
            $_SESSION['user_logged_in'] = true;
            $_SESSION['username']       = $username;
            
            // Redirect ke dashboard.php setelah login berhasil
            header ('Location: dashboard.php');
            exit();
        } else {
            $error = 'Username atau Password salah!';
        }
    }
?>
<div class="container" style="max-width: 400px;" > <div class="mt-5 pt-5">
        <h3 class="text-center mb-4">Admin Login</h3>
        <?php if ($error): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo $error ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group mb-3">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            
            <div class="form-group mb-4">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>