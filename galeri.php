<?php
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
    <?php require_once 'config/menu.php'; ?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        Galeri
                    </div>
                    <div class="card-body">
                        <div class="text-end mb-3">
                            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#tambahData">
                                Tambah Data
                            </button>
                        </div>

                        <div class="row">
                            <?php
                            $sql = $con->query("SELECT * FROM Galeri");
                            while ($row = $sql->fetch()) {
                                echo "<div class='col-md-4'>
                                            <img class='img-fluid d-block' src='img/$row[gambar]' alt=''>
                                            <i>$row[caption]</i>
                                        </div>";
                            }
                            ?>
                        </div>





                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="tambahData" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Data</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="galeri_upload.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label" for="">Gambar</label>
                            <input id="gambar" name="gambar" class="form-control" type="file">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="">Caption</label>
                            <input id="caption" name="caption" class="form-control" type="text">
                        </div>

                        <div class="mb-3 d-grid">
                            <button name="cetak" type="submit" class="btn btn-dark"><i class="bi bi-save-fill"></i>
                                Simpan</button>
                            <button type="button" class="btn btn-danger mt-2" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- js -->
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>