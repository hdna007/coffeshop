<?php
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!--link gg font untuk header-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat+Brush&family=Lobster&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">

    <!--link gg font untuk deskripsi-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Averia+Serif+Libre:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&family=Caveat+Brush&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }

        .cari {
            position: relative;
            background: url('img/bag-3.png') center/ cover no-repeat;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            text-align: center;
            padding-top: 120px;
        }

        .cari::before {
            content: "";
            position: absolute;
            inset: 0;
            backdrop-filter: blur(3px);
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .desk {
            position: relative;
            z-index: 2;
            padding-top: 30px;
            margin-left: -180px;
            max-width: 900px;
            color: #fff;
            text-align: justify;
        }

        .desk h1 {
            font-family: "Caveat Brush", cursive;
            font-weight: 400;
            font-style: normal;
            font-size: 4rem;
            color: #1F7D53;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
        }

        .desk p {
            color: #f9f9f9;
            margin-top: 20px;
            line-height: 1.7;
            font-size: 1rem;
            width: 70%;

            font-family: "Averia Serif Libre", serif;
            font-weight: 400;
            font-style: normal;

        }

        .search-container {
            position: relative;
            z-index: 2;
            margin-top: 15px;
        }

        .form-control {
            border-radius: 8px 0 0 8px;
        }

        .btn-search {
            border-radius: 0 8px 8px 0;
            background-color: #27391C;
            color: #fff;
            transition: 0.3s;
        }

        .btn-search:hover {
            background-color: #0d331aff;
        }

        /*responsif */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.2rem;
            }

            .hero-content p {
                font-size: 0.95rem;
            }
        }
    </style>
</head>

<body>


    <section class="cari">
        <!--search-->
        <div class="container search-container">
            <form class="d-flex pt-2 justify-content-center pb-5 pt-4" role="search">
                <input class="form-control me-2 p-2 w-50" type="search" placeholder="Search" aria-label="Search" />
                <button class="btn btn-success" type="submit">Search</button>
            </form>
        </div>

        <!--deskripsi-->
        <div class="desk">
            <h1>Savor The Perfect Brew!</h1>
            <p>
                Coffee shop yang dirancang untuk menyajikan pengalaman ngopi terbaik langsung dari genggamanmu.
                Dengan mengusung konsep “Made to Order”, Pitstop.co menyediakan kopi spesial yang dibuat dari
                100% biji kopi pilihan lokal dan internasional, diproses oleh barista profesional menggunakan
                peralatan standar industri. Selain itu, Pitstop.co mempermudah akses melalui fitur pemesanan online,
                yang seluruhnya didesain agar rasa kopi dan layanan sampai ke tanganmu dalam kondisi terbaik.
                Jadikan setiap seduhanmu #LebihDariKopi— hanya di Pitstop.co.
            </p>
        </div>
    </section>

    <?php
    include 'body_pengantar.php';
    include 'menu_pengantar.php';
    include 'footer.php';
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>