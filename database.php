<?php
function getproducts()
{
    $connection = mysqli_connect("localhost", "root", "", "db_toko");

    if (!$connection) {
        throw new RuntimeException("Koneksi database gagal: " . mysqli_connect_error());
    }

    $result = mysqli_query($connection, "SELECT * FROM products");

    if (!$result) {
        $error = mysqli_error($connection);
        mysqli_close($connection);
        throw new RuntimeException("Gagal mengambil data produk: " . $error);
    }

    $products = [];
    while ($product = mysqli_fetch_assoc($result)) {
        $products[] = $product;
    }

    mysqli_free_result($result);
    mysqli_close($connection);

    return $products;
}
?>