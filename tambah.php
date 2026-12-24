<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama      = $_POST["nama"];
    $deskripsi = $_POST["deskripsi"];
    $image     = $_POST["image"];

    $connection = mysqli_connect("localhost", "root", "", "db_toko");

    if (!$connection) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }

    $query = "INSERT INTO products (nama, deskripsi, image)
              VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($connection, $query);

    if (!$stmt) {
        die("Query gagal: " . mysqli_error($connection));
    }

    mysqli_stmt_bind_param($stmt, "sss", $nama, $deskripsi, $image);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($connection);

        header("Location: index.php#produk");
        exit;
    } else {
        echo "Gagal menambahkan produk: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($connection);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Produk</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="style/style.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">

            <a class="navbar-brand" href="index.php">
                Toko Ku
            </a>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#beranda">
                            Beranda
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <!-- Form Tambah Produk -->
    <main class="flex-grow-1 section-produk py-5">

        <div class="container">

            <h2 class="judul-section mb-4">
                Tambah Produk
            </h2>

            <div class="row justify-content-center">

                <div class="col-md-6">

                    <div class="card card-custom">

                        <div class="card-body p-4">

                            <form method="POST">

                                <div class="mb-3">
                                    <label class="form-label-custom">
                                        Nama Produk
                                    </label>

                                    <input
                                        type="text"
                                        name="nama"
                                        class="form-control"
                                        placeholder="Contoh: Es Teh Manis"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label-custom">
                                        Deskripsi
                                    </label>

                                    <textarea
                                        name="deskripsi"
                                        class="form-control"
                                        rows="3"
                                        placeholder="Contoh: Es Teh Manis Segar"
                                        required></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label-custom">
                                        Alamat Gambar (URL)
                                    </label>

                                    <input
                                        type="text"
                                        name="image"
                                        class="form-control"
                                        placeholder="Contoh: https://.../es-teh.jpg"
                                        required>
                                </div>

                                <button
                                    type="submit"
                                    class="btn btn-wa w-100">
                                    Simpan Produk
                                </button>

                                <a
                                    href="index.php#produk"
                                    class="btn btn-batal w-100 mt-2">
                                    Batal
                                </a>

                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </main>

    <script src="js/bootstrap.bundle.min.js"></script>

</body>
</html>