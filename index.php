<?php
include("header.php");
include("./admin/koneksi.php");
?>
<nav style="background-color:rgb(28, 28, 28);" class="navbar navbar-expand-lg navbar-dark fixed-top shadow">
    <div class="container-fluid">
        <a href="#" class="navbar-brand text-warning fw-bold">🍜 WarCup</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="admin/login.php" class="btn btn-warning mx-2 shadow">Back</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="main-content" style="background-color: #121212; padding: 60px 20px; color: white; text-align: center;">
    <h2 class="fw-bold text-warning" style="font-size: 36px;">🔥 Selamat Datang di <span style="color: #FF4500;">WarCup Gacoan!</span></h2>
    <p class="text-light" style="font-size: 18px; max-width: 600px; margin: 10px auto;">
        Nikmati sensasi pedas dan kelezatan yang bikin nagih! Jangan ragu untuk menjelajahi menu spesial kami dan pesan sekarang! 🍜🔥
    </p>
    <a href="pilih-menu.php" class="btn mt-3" 
       style="background-color: #FF4500; color: white; padding: 12px 24px; font-size: 16px; 
              border-radius: 50px; text-decoration: none; transition: 0.3s;">
        🍜 Lihat Menu
    </a>
</div>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slide Makanan Mie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* Ukuran Carousel Full Width */
        /* Styling Global */
body {
    background-color: #121212;
    color: white;
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
}

/* Ukuran dan Efek Gambar pada Carousel */
.carousel-item img {
    width: 100%;
    height: 90vh;
    object-fit: cover;
    filter: brightness(85%);
    transition: transform 0.5s ease-in-out;
}

/* Hover Efek untuk Perbesar Gambar */
.carousel-item:hover img {
    transform: scale(1.05);
}

/* Gaya Caption */
.carousel-caption {
    background: rgba(0, 0, 0, 0.6);
    padding: 15px;
    border-radius: 10px;
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);
}

/* Styling Tombol Navigasi */
.carousel-control-prev, .carousel-control-next {
    filter: invert(100%);
    opacity: 0.8;
    transition: opacity 0.3s ease-in-out;
}

.carousel-control-prev:hover, .carousel-control-next:hover {
    opacity: 1;
}

/* Responsif */
@media (max-width: 768px) {
    .carousel-item img {
        height: 60vh;
    }
    .carousel-caption {
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .carousel-item img {
        height: 50vh;
    }
    .carousel-caption {
        font-size: 12px;
    }
}


        .carousel-item img {
            width: 100%;
            height: 100vh;
            object-fit: cover;
            filter: brightness(80%);
        }

        /* Gaya Caption */
        .carousel-caption {
            background: rgba(0, 0, 0, 0.5);
            padding: 20px;
            border-radius: 10px;
        }
        
    </style>
</head>
<body>

<!-- Carousel -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slide Makanan Mie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<!-- Carousel -->


<div id="carouselMieGacoan" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active">
            <img src="miee.jpg" class="d-block w-100">
            <div class="carousel-caption">
                <h3>🍜 Mie Setan Level 5</h3>
                <p>Pedasnya nendang, bikin nagih!</p>
            </div>
        </div>
        <!-- Slide 2 -->
        <div class="carousel-item">
            <img src="burger.jpg" class="d-block w-100">
            <div class="carousel-caption">
                <h3> 🍔 Burger Malaikat</h3>
                <p>Gurih, creamy, dan pas di lidah.</p>
            </div>
        </div>
        <!-- Slide 3 -->
        <div class="carousel-item">
            <img src="image.png" class="d-block w-100">
            <div class="carousel-caption">
                <h3>🌶️ Mie Iblis</h3>
                <p>Manis pedas dengan bumbu rahasia.</p>
            </div>
        </div>
    </div>

    <!-- Tombol Navigasi -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselMieGacoan" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselMieGacoan" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

</body>
</html>


    <!-- Tombol Navigasi -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselMieGacoan" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselMieGacoan" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

</body>
</html>



    <form action="" name="search" method="post">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control text-center rounded-pill shadow-lg p-3" placeholder="🔍 Cari menu favoritmu..." style="font-size: 18px; border: 2px solid #FFD700;">
            </div>
        </div>
    </div>
</form>

<div class="container mt-4">
    <div class="row justify-content-center">
        <?php
        if (!isset($koneksi)) {
            die("Koneksi database tidak ditemukan.");
        }

        if (isset($_POST['search'])) {
            $nama = trim($_POST['search']);
            $stmt = $koneksi->prepare("SELECT * FROM produk WHERE NamaProduk LIKE ?");
            $searchTerm = "%$nama%";
            $stmt->bind_param("s", $searchTerm);
            $stmt->execute();
            $sql = $stmt->get_result();

            if ($sql->num_rows > 0) {
                while ($data = $sql->fetch_assoc()) { 
        ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card shadow-lg rounded-4" style="border: none; background-color: #1c1c1c; color: white;">
                            <img src="admin/foto/<?= htmlspecialchars($data['Foto']) ?>" class="card-img-top rounded-top" style="height: 250px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h5 class="fw-bold"><?= htmlspecialchars($data['NamaProduk']) ?></h5>
                                <p class="fs-5 text-warning">Rp.<?= number_format($data['Harga']) ?></p>
                                <p class="text-light">Tersedia: <?= htmlspecialchars($data['Stok']) ?> Pcs</p>
                                <a href="pesan-menu.php?id=<?= htmlspecialchars($data['ProdukID']) ?>" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-lg">Pesan Sekarang</a>
                            </div>
                        </div>
                    </div>
        <?php  
                }
            } else {
                echo "<p class='text-center text-light mt-3'>Tidak ada menu yang ditemukan dengan nama <strong class='text-warning'>" . htmlspecialchars($nama) . "</strong>. <a href='index.php' class='text-warning'>Kembali</a></p>";
            }
            $stmt->close();
        } else {
            $sql = $koneksi->query("SELECT * FROM produk ORDER BY P rodukID DESC");

            if ($sql->num_rows > 0) {
                while ($data = $sql->fetch_assoc()) {
        ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card shadow-lg rounded-4" style="border: none; background-color: #1c1c1c; color: white;">
                            <img src="admin/foto/<?= htmlspecialchars($data['Foto']) ?>" class="card-img-top rounded-top" style="height: 250px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h5 class="fw-bold"><?= htmlspecialchars($data['NamaProduk']) ?></h5>
                                <p class="fs-5 text-warning">Rp.<?= number_format($data['Harga']) ?></p>
                                <p class="text-light">Tersedia: <?= htmlspecialchars($data['Stok']) ?> Pcs</p>
                                <a href="pesan-menu.php?id=<?= htmlspecialchars($data['ProdukID']) ?>" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-lg">Pesan Sekarang</a>
                            </div>
                        </div>
                    </div>
        <?php  
                }
            } else {
                echo "<p class='text-center text-light mt-3'>Tidak ada menu tersedia saat ini.</p>";
            }
        }
        ?>
    </div>
</div>
