<?php
$year = date("Y");
?>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta content="charset=utf-8" http-equiv="Content-Type">
  <title>Sanjay Sharma</title>
  <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> -->
  <link rel="stylesheet" href="assets/css/main.css" />
  <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
  <script src="assets/js/jquery-3.4.1.slim.min.js"></script>
  <script src="assets/js/font-awesome.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>
  <style>
    h3,
    h2,
    h1,
    h4,
    h5,
    h6,
    p,
    span,
    a {
      font-family: 'bebas_neuebold' !important;
    }

    h1 {
      border-bottom: 3px solid #150e0c;
      padding-bottom: 15px;
      display: inline-block;
    }

    .main-heading {
      font-size: 2.5rem;
      margin-top: 2rem;
    }

    @media only screen and (max-width: 600px) {
      .main-heading {
        font-size: 2rem;
        margin-top: 0rem;
      }
    }

    .navbar-toggler {
      padding: .20rem .40rem;
      font-size: 1.25rem;
      line-height: 1;
      background-color: transparent;
      border: 1px solid transparent;
      border-radius: .25rem;
    }

    .navbar-light .navbar-toggler {
      color: #150e0c;
    }

    .bg-light-theme {
      background-color: #f4c1c1;
    }

    .para-align {
      text-align: justify;
    }

    .pd-section {
      padding-top: 3rem;
      padding-bottom: 30px;
    }

    @media only screen and (max-width: 600px) {
      .pd-section {
        padding-top: 2rem;
      }
    }

    .row-pd {
      padding-top: 3rem;
    }

    @media only screen and (max-width: 600px) {
      .row-pd {
        padding-top: 2rem;
      }
    }

    .bg-theme {
      background-color: #150e0c !important;
    }

    .text-theme {
      color: #150e0c !important;
    }

    .navbar {
      border-bottom: 1px solid #dadbf2;
    }

    .nav-link {
      font-weight: 600;
      font-size: 19px;
      color: #150e0c !important;
    }

    .nav-link:hover {
      color: #d99b28 !important;
    }

    .navbar-brand {
      color: #150e0c !important;
      font-weight: bold;
      /*ffc0bf*/
    }

    .client-img {
      width: 120px;
      height: 120px;
      overflow: hidden;
      border: 4px solid #000;
      margin: 0px auto 20px;
      border-radius: 100%;
    }

    .carousel-content {
      padding: 0px 0px;
    }

    .carousel-indicators li {
      background-color: transparent !important;
    }

    .carousel-content h3 span {
      font-size: 17px;
      font-weight: normal;
      color: #000;
      text-transform: initial;
    }

    .client-img img {
      width: 100%;
    }

    #testimonial {
      text-align: center;
      padding: 40px 0px;
      color: #000;
    }

    #testimonial .carousel-control-prev,
    #testimonial .carousel-control-next {
      font-size: 36px;
      color: #000 !important;
    }

    #testimonial h1 {
      /*  font-size: 40px;*/
      /* font-style: italic;*/
      border-bottom: 3px solid #150e0c;
      padding-bottom: 15px;
      display: inline-block;
    }

    /*Icons*/
    .social:hover {
      -webkit-transform: scale(1.1);
      -moz-transform: scale(1.1);
      -o-transform: scale(1.1);
    }

    .social {
      -webkit-transform: scale(0.8);
      /* Browser Variations: */
      -moz-transform: scale(0.8);
      -o-transform: scale(0.8);
      -webkit-transition-duration: 0.5s;
      -moz-transition-duration: 0.5s;
      -o-transition-duration: 0.5s;
    }

    /*
      Multicoloured Hover Variations
      */
    #social-fb {
      color: #150e0c;
    }

    #social-tw {
      color: #150e0c;
    }

    #social-gp {
      color: #150e0c;
    }

    #social-em {
      color: #150e0c;
    }

    #social-fb:hover {
      color: #3B5998;
    }

    #social-tw:hover {
      color: #4099FF;
    }

    #social-gp:hover {
      color: #d34836;
    }

    #social-em:hover {
      color: #f39c12;
    }

    .purchase-btn {
      position: absolute;
      bottom: 5%;
      left: 60%;
    }

    @media only screen and (max-width: 600px) {

      .btn-group,
      .btn-group-vertical {
        display: none !important;
      }
    }

    .banner_btn a {
      position: absolute;
      top: -47px;
      left: 35%;
    }

    .purchase-btn-sm {
      position: relative;
      top: 15px;
      left: 27%;
    }

    @media(min-width:320px) and (max-width:480px) {
      .banner_btn a {
        display: none;
      }

      .purchase-btn {
        display: none;
      }
    }

    @media(max-width:768px) {
      .banner_btn a {
        position: absolute;
        top: -50px;
        left: 35%;
      }
    }

    @media(min-width:768px) and (max-width:2580px) {
      .purchase-btn-sm {
        display: none;
      }
    }

    @media only screen and (max-width: 600px) {
      .mt-head {
        margin-top: 1rem;
      }

      .h3,
      h3 {
        font-size: 1.4rem;
      }
    }

    .nav-link {
      margin-left: 1.5rem !important;
    }

    @media only screen and (max-width: 768px) {
      .nav-link {
        margin-left: 0rem !important;
      }
    }

    .content-center {
      display: block;
      margin-top: auto;
      margin-bottom: auto;
    }

    html {
      scroll-behavior: smooth;
    }

    .btn-outline-info {
      background-color: transparent !important;
      border-color: #150e0c !important;
      color: #150e0c !important;
    }

    .btn-outline-info:hover {
      background-color: #150e0c !important;
      border-color: #150e0c !important;
      color: #fff !important;
    }

    .btn-info {
      background-color: #150e0c !important;
      border-color: #150e0c !important;
      color: #fff !important;
    }

    .btn-info:not(:disabled):not(.disabled).active,
    .btn-info:not(:disabled):not(.disabled):active,
    .show>.btn-info.dropdown-toggle {
      color: #fff;
      background-color: #150e0c;
      border-color: #150e0c;
    }

    .carousel-indicators li {
      background-color: #85a43d !important;
      height: 12px;
      width: 11px;
    }
  </style>
</head>

<body>
  <section class="pb-4">
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top ">
      <a class="navbar-brand" href="#">
        <h3 class="font-weight-bold">Sanjay Sharma</h3>
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item active">
            <a class="nav-link" href="index.php"> Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#about_author"> About Author</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#about_book"> About Book</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#purchase"> Purchase Book</a>
          </li>
          <!-- <li class="nav-item">
              <a class="nav-link" href="#testimonial"> Testimonial</a>
              </li> -->
          <li class="nav-item">
            <a class="nav-link" href="#contact">Contact</a>
          </li>
        </ul>
      </div>
    </nav>
  </section>
  <section class="pt-4">
    <div class="container-fluid pl-0 pr-0">
      <img src="images/banner.webp" alt="" class="w-100">
    </div>
  </section>
  <section class="pd-section " id="about_author">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <h1 class="main-heading">About The Author</h1>
        </div>
      </div>
      <div class="row row-pd">
        <div class="col-md-4">
          <img src="images/author_img.webp" alt="" class="w-100" style="box-shadow: 0 0 9px 4px #cecdcd;">
        </div>
        <div class="col-md-8 content-center">
          <h2 class="mt-head">Sanjay Sharma</h2>
          <p class="para-align para " style="font-size: 20px;">
            Sanjay Sharma is a dedicated Physics educator with over 14 years of experience in mentoring more than 50,000 students for NEET, JEE, and various Olympiad examinations.
          </p>
          <p class="para-align para " style="font-size: 20px;">
            Known for an innovative teaching approach, Sanjay Sharma constantly explores new methods to make learning engaging and impactful. Driven by curiosity and a passion for growth, they actively adapt their skills to align with current educational trends, aiming to inspire and empower students and parents alike.
          </p>
        </div>
      </div>
  </section>
  <section class="pd-section" id="about_book">
    <div class="container ">
      <div class="row">
        <div class="col-md-12 text-center">
          <h1 class="main-heading">About The Book</h1>
        </div>
      </div>

      <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">

        </ol>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="card">
              <div class="card-body">
                <div class="row pb-5">

                  <div class="col-6">
                    <img src="images/book_img.webp" alt="" class="img-fluid">
                  </div>
                  <div class="col-md-6 content-center">
                  <p class="para-align para" style="font-size: 17px;">
                      Frame It Right: The Science of Perception" is an insightful guide for students and parents who often make critical decisions based on invalidated or incorrect perceptions. This book delves into the science behind how perceptions are formed, the reasons why they can go astray, and practical methods to realign them.
                      <br>
                      With a holistic approach, it empowers readers to understand and correct their perceptions, unlocking the numerous benefits of seeing the world with clarity and accuracy. A must-read for anyone seeking to make informed decisions and lead a balanced, perceptive life.
                    </p>
                    <a href="https://www.amazon.in/dp/B0DXK2F5CD" target="_blank" class="btn btn-outline-info">Buy on Amazon</a>
                    <a href="https://www.flipkart.com/product/p/itme?pid=9789363701953" target="_blank" class="btn btn-outline-info">Buy on Flipkart</a>
                    <a href="https://store.bfcpublications.com/product/2021" target="_blank" class="btn btn-outline-info">Buy on BFC Store</a>

                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>

  </section>
  <section class="pb-5" id="purchase">
    <div class="container">
      <div class="row row-pd">
        <div class="col-md-12 text-center">
          <h1 class="main-heading">Purchase The Book</h1>
        </div>
      </div>
      <div class="row pt-5">
        <div class="col-md-12">
          <img src="images/purchase_banner.webp" class="w-100">
          <div class="btn-group purchase-btn" style="position:absolute">
            <span><a href="https://www.amazon.in/dp/B0DXK2F5CD" target="_blank" class="btn btn-outline-light">Amazon</a></span>
            <span class="ml-3"><a href="https://www.flipkart.com/product/p/itme?pid=9789363701953" target="_blank" class="btn btn-outline-light">Flipkart</a></span>
            <span class="ml-3"><a href="https://store.bfcpublications.com/product/2021" target="_blank" class="btn btn-outline-light">BFC Store</a></span>
          </div>
          <span class="purchase-btn-sm"><a href="https://www.amazon.in/dp/B0DXK2F5CD" target="_blank" class="btn btn-outline-info">Amazon</a></span>
          <span class="purchase-btn-sm ml-3"><a href="https://www.flipkart.com/product/p/itme?pid=9789363701953" target="_blank" class="btn btn-outline-info">Flipkart</a></span>
          <span class="purchase-btn-sm ml-3"><a href="https://store.bfcpublications.com/product/2021" target="_blank" class="btn btn-outline-info">BFC Store</a></span>
        </div>
      </div>
    </div>
  </section>
  <section class="pd-section" id="contact">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <h1 class="text-center main-heading">Get In Touch</h1>
        </div>
      </div>
      <div class="row pt-5 ">
        <div class="col-md-6 ">
          <ul class="list-group">
            <li class="list-group-item bg-theme ">
              <h5 class="text-light">Mail ID</h5>
            </li>
            <li class="list-group-item"><span>sharmaphysicsiit@gmail.com</span>
            </li>
          </ul>
          <ul class="list-group pt-3">
            <li class="list-group-item bg-theme">
              <h5 class="text-light">Find Me On Social Media</h5>
            </li>
            <li class="list-group-item">
              <br />
              <div class="text-center">
              <a href="https://www.facebook.com/share/1EbrYEXSCF/?mibextid=wwXIfr/" target="_blank"><i id="social-fb" class="fab fa-facebook-square fa-3x social"></i></a>
               <a href=" https://www.instagram.com/sanjaykumarsharma623?igsh=eGZ5M2hlaDY0NDRk&utm_source=qr/" target="_blank"><i id="social-gp" class="fab fa-instagram-square fa-3x social" target="_blank"></i></a>
               <a href="https://www.linkedin.com/in/sanjay-kumar-sharma-a987185a?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=ios_app" target="_blank"><i id="social-gp" class="fab fa-linkedin fa-3x social" target="_blank"></i></a>
              </div>
            </li>
          </ul>
        </div>
        <div class="col-md-6 shadow">
          <div class="p-4">
            <form action="php_mail.php" method="post">
              <div class="row">
                <div class="col-md-6 pb-3">
                  <label for="name">Name</label>
                  <input type="text" class="form-control" placeholder="Enter Your Name" name="name" required>
                </div>
                <div class="col-md-6 pb-3">
                  <label for="Email">Email</label>
                  <input type="text" class="form-control" placeholder="Enter Your Email" name="email" required>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12 pb-3">
                  <label for="Subject">Subject</label>
                  <input type="text" class="form-control" placeholder="Enter Your Subject" name="subject">
                </div>
              </div>
              <div class="row">
                <div class="col-md-12 pb-4">
                  <label for="Subject">Message</label>
                  <textarea class="form-control" name="message"></textarea>
                </div>
              </div>
              <div class="row">
                <div class="col-md-4">
                </div>
                <div class="col-md-4">
                  <button type="submit" name="submit" class="btn btn-info">Submit</button>
                </div>
                <div class="col-md-4">
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="footer mt-5">
    <div class="p-3 bg-theme text-light text-center">
      <span>Copyright © <?php echo $year ?> | Powered By <a href="https://bfcpublications.com/" target="_blank" class="text-light" style="text-decoration:none">BFC Publications</a> </span>
    </div>
  </section>
</body>

</html>