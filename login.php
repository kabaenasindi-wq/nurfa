<?php
session_start();
require_once 'config/koneksi.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-5 mx-auto">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        Halaman Login
                    </div>
                    <div class="card-body">
                        <form action="ceklogin.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label" for="">Email</label>
                                <input id="email" name="email" class="form-control" type="email">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="">Password</label>
                                <input id="password" name="password" class="form-control" type="password">
                            </div>
                            <div class="mb-3 d-grid">
                                <button name="cetak" type="submit" class="btn btn-dark"><i class="bi bi-lock-fill"></i>
                                    Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- js -->
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>