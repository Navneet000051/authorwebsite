<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gitika Verma</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">

    <style>
        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
            font-family: "EB Garamond", serif;
        }
        @font-face {
    font-family: "Photograph Signature";
    src: url("assets/fonts/PhotographSignature.ttf") format("truetype");
    font-weight: normal;
    font-style: normal;
}

        /* Responsive Navbar */
        header {
            position: absolute;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .site-title {
            font-size: 26px;
            font-weight: 500;
        }

        .menu a {
            color: white;
            font-size: 16px;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .menu {
                display: none;
            }

            .site-title {
                font-size: 20px;
            }
        }

        /* Hero Section */
        .hero-section {
            height: 100vh;
            background-size: cover;
            background-position: center;
        }

        /* Responsive Content Sections */
        .section-text p {
            font-size: 16px;
            line-height: 1.7;
        }

        @media (max-width: 768px) {

            h1, h2 {
                font-size: 28px !important;
              font-weight: 500 !important;
            }

            .section-text p {
                font-size: 15px;
            }

            img {
                max-height: 350px !important;
                width: 100%;
            }
        }
        .blog-img {
    width: 100%;
    height: 220px;        /* adjust height as needed */
    object-fit: cover;    /* crops perfectly and keeps aspect ratio */
    border-radius: 6px;   /* optional: rounded corners */
}
 h1, h2 {
                 font-family: "Cormorant Garamond", serif !important;
  font-weight: 700 !important;
            }
.authheader{
        font-family: "Photograph Signature", cursive !important;
    font-weight: 600 !important;
    font-size: 70px !important;

}
.text-justify {
    text-align: justify;
}
    </style>
</head>

<body>
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- ======= FULLSCREEN MOBILE MENU OVERLAY (USED BY ALL PAGES) ======= -->
<div id="mobileMenu"
     style="position:fixed; top:0; left:0; width:100%; height:100%; background:white;
            z-index:5000; display:none; padding:40px;">

    <div class="d-flex justify-content-between align-items-center mb-5">
        <h3 class="fw-semibold authheader" style="font-size:26px;">Gitika</h3>

        <button class="border-0 bg-transparent" id="closeMenu">
            <i class="bi bi-x-lg" style="font-size:32px;"></i>
        </button>
    </div>

    <div class="text-center mt-5">
        <a href="about.php" class="d-block mb-3 fs-3 text-dark text-decoration-none">About</a>
        <?php if ($currentPage == "about.php"): ?>
        <a href="index.php#purchasebook" class="d-block mb-3 fs-3 text-dark text-decoration-none">Books</a>
        <a href="index.php#blog" class="d-block mb-3 fs-3 text-dark text-decoration-none">Blog</a>
        <a href="index.php#journal" class="d-block mb-3 fs-3 text-dark text-decoration-none">Journal</a>
  <?php else: ?>
        <a href="#purchasebook" class="d-block mb-3 fs-3 text-dark text-decoration-none">Books</a>
        <a href="#blog" class="d-block mb-3 fs-3 text-dark text-decoration-none">Blog</a>
        <a href="#journal" class="d-block mb-3 fs-3 text-dark text-decoration-none">Journal</a>
  <?php endif; ?>
        <a href="https://www.amazon.in/The-Unscripted/dp/B0CCPBBQTF" target="_blank" class="d-block mb-3 fs-3 text-dark text-decoration-none">Podcast</a>
        <a href="#" class="d-block mb-3 fs-3 text-dark text-decoration-none">Contact</a>
    </div>

</div>

<!-- ======= HEADER SECTION (CONDITIONAL DESIGN) ======= -->
<?php if ($currentPage == "about.php"): ?>

<!-- WHITE HEADER (ABOUT PAGE) -->
<header class="w-100" style="background:#f5f2ef; border-bottom:1px solid #ddd;">
    <nav class="navbar px-4 px-md-5 py-0 d-flex justify-content-between align-items-center">

        <a class="navbar-brand fw-semibold authheader" href="index.php" style="font-size:28px; color:black;">
            Gitika
        </a>

        <!-- Hamburger -->
        <button class="border-0 bg-transparent d-lg-none" id="openMenu">
            <i class="bi bi-list" style="font-size:32px; color:black;"></i>
        </button>

        <!-- Desktop Menu -->
        <ul class="navbar-nav d-none d-lg-flex flex-row gap-4">
            <li><a class="nav-link mx-2 fw-semibold border-bottom border-2 border-dark" href="about.php">About</a></li>
            <li><a class="nav-link mx-2 text-dark" href="index.php#purchasebook">Books</a></li>
            <li><a class="nav-link mx-2 text-dark" href="index.php#blog">Blog</a></li>
            <li><a class="nav-link mx-2 text-dark" href="index.php#journal.php">Journal</a></li>
            <li><a class="nav-link mx-2 text-dark" href="https://www.amazon.in/The-Unscripted/dp/B0CCPBBQTF" target="_blank">Podcast</a></li>
            <li><a class="nav-link mx-2 text-dark" href="#">Contact</a></li>
        </ul>

    </nav>
</header>

<?php else: ?>

<!-- TRANSPARENT HEADER (HOME + OTHERS) -->
<header class="position-absolute w-100" style="top:0; left:0; z-index:4000;">
    <nav class="navbar navbar-dark px-3 px-md-5 py-0 d-flex justify-content-between align-items-center">

        <a class="navbar-brand text-dark fw-semibold authheader" style="font-size:26px;" href="index.php">
            Gitika
        </a>

        <!-- Hamburger -->
        <button class="border-0 bg-transparent d-lg-none" id="openMenu">
            <i class="bi bi-list" style="font-size:32px; color:white;"></i>
        </button>

        <!-- Desktop Menu -->
        <ul class="navbar-nav d-none d-lg-flex flex-row gap-4">
            <li><a class="nav-link text-white mx-2" href="about.php">About</a></li>
            <li><a class="nav-link text-white mx-2" href="#purchasebook">Books</a></li>
            <li><a class="nav-link text-white mx-2" href="#blog">Blog</a></li>
            <li><a class="nav-link text-white mx-2" href="#journal">Journal</a></li>
            <li><a class="nav-link text-white mx-2" href="https://www.amazon.in/The-Unscripted/dp/B0CCPBBQTF" target="_blank">Podcast</a></li>
            <li><a class="nav-link text-white mx-2" href="#">Contact</a></li>
        </ul>

    </nav>
</header>

<?php endif; ?>
