<?php
include 'koneksi.php';

$pesan = "";

if (isset($_POST['submit'])) {

    // deklarasi variabel
    $nama_produk = $_POST['nama_produk'];
    $harga       = $_POST['harga'];
    $deskripsi   = $_POST['deskripsi'];

    // validasi server-side (if else)
    if ($nama_produk == "" || $harga == "" || $deskripsi == "") {
        $pesan = "<div class='alert alert-danger'>Semua field wajib diisi!</div>";
    } else {
        $query = "INSERT INTO products (nama_produk, harga, deskripsi, stok)
                  VALUES ('$nama_produk', $harga, '$deskripsi', 10)";

        if (mysqli_query($conn, $query)) {
            $pesan = "<div class='alert alert-success'>Produk berhasil ditambahkan</div>";
        } else {
            $pesan = "<div class='alert alert-danger'>Gagal menyimpan data</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS SEDERHANA -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="text-center mb-4">Form Tambah Produk</h4>

                        <!-- PESAN PHP -->
                        <?= $pesan ?>

                        <form method="POST" onsubmit="return validasiForm()">

                            <div class="mb-3">
                                <label class="form-label">Nama Produk</label>
                                <input type="text" id="nama_produk" name="nama_produk" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Harga</label>
                                <input type="number" id="harga" name="harga" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea id="deskripsi" name="deskripsi" class="form-control"></textarea>
                            </div>

                            <button type="submit" name="submit" class="btn btn-primary w-100">
                                Simpan Produk
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function validasiForm() {
            let nama = document.getElementById("nama_produk").value;
            let harga = document.getElementById("harga").value;
            let deskripsi = document.getElementById("deskripsi").value;

            if (nama === "" || harga === "" || deskripsi === "") {
                alert("Semua field harus diisi!");
                return false;
            }
            return true;
        }
        </script>

    </body>
</html>