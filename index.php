<?php
require_once __DIR__ . "/database.php";
$products = getProducts();
$nomorWA = "6281234567890";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Ku</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="style/style.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

     <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand">Toko Ku</a>
        </div>
    </nav>
    
    <main class="flex-grow-1">

        <section id="beranda" class="hero py-5">
            <div class="container py-4 text-center">
                <h1 class="display-5">Selamat Datang Di Toko Ku</h1>
                <p class="lead">Belajar pemograman web itu seru. Ini website pertamaku!</p>
            </div>
        </section>

        <section id="produk" class="py-5 section-produk">
            <div class="container">
                <h2 class="judul-section mb-5">Produk Kami</h2>
                <div class="row g-4">

                 <?php foreach ($products as $p) { ?>
                        <div class="col-md-4">

                            <div class="card card-custom h-100">
                                <img src="<?php echo htmlspecialchars($p['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                    class="card-img-top"
                                    alt="<?php echo htmlspecialchars($p['nama'], ENT_QUOTES, 'UTF-8'); ?>">

                                <div class="card-body text-center">
                                    <h5 class="card-title-custom">
                                        <?php echo htmlspecialchars($p['nama'], ENT_QUOTES, 'UTF-8'); ?></h5>

                                    <p class="card-text-custom">
                                        <?php echo htmlspecialchars($p['deskripsi'], ENT_QUOTES, 'UTF-8'); ?></p>

                                    <a class="btn btn-wa" target="_blank"
                                        href="https://wa.me/<?php echo $nomorWA; ?>?
                                        text=<?php echo urlencode('Halo, saya mau pesan ' . $p['nama']); ?>">
                                        Pesan via WhatsApp📞
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div> 
            </div>
    </section> 
</main>

<footer class="footer-custom py-4 mt-auto">
    <div class="container">
        <p class="mb-8>&copy; 2026 Toko Ku. Di buat dengan HTML,CSS,BOOSTRAP PHP</p>
    </div>
</footer>

<script src="js/bootstrap.bundle.min.js"></script>

    
</body>

</html>