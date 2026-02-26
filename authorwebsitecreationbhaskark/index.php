<?php
$year = date("Y");
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta content="charset=utf-8" http-equiv="Content-Type">
  <title>Bhaskar K</title>
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
#author_book{
  width: -webkit-fill-available;
}
@media screen and (max-width: 600px) {
  #author_book{
    width: 320px;
  }
  .navbar{
    padding-bottom: 4px;
  }
}
    /* ===== Advanced Scroll Animations ===== */

    .animate-on-scroll {
      opacity: 0;
      will-change: opacity, transform, filter;
    }

    /* --- Keyframes --- */
    @keyframes fadeIn {
      from { opacity: 0; filter: blur(6px); }
      to   { opacity: 1; filter: blur(0); }
    }
    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-80px) scale(0.92); filter: blur(4px); }
      to   { opacity: 1; transform: translateX(0) scale(1); filter: blur(0); }
    }
    @keyframes slideInRight {
      from { opacity: 0; transform: translateX(80px) scale(0.92); filter: blur(4px); }
      to   { opacity: 1; transform: translateX(0) scale(1); filter: blur(0); }
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(50px) scale(0.95); filter: blur(4px); }
      to   { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
    }
    @keyframes zoomIn {
      from { opacity: 0; transform: scale(0.7); filter: blur(8px); }
      60%  { opacity: 1; transform: scale(1.04); filter: blur(0); }
      to   { opacity: 1; transform: scale(1); filter: blur(0); }
    }
    @keyframes flipInX {
      from { opacity: 0; transform: perspective(600px) rotateX(15deg) translateY(30px); }
      to   { opacity: 1; transform: perspective(600px) rotateX(0deg) translateY(0); }
    }

    /* --- Animation classes (applied via JS) --- */
    .animate-on-scroll.visible.fade-in {
      animation: fadeIn 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
    }
    .animate-on-scroll.visible.slide-in-left {
      animation: slideInLeft 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
    }
    .animate-on-scroll.visible.slide-in-right {
      animation: slideInRight 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
    }
    .animate-on-scroll.visible.fade-in-up {
      animation: fadeInUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
    }
    .animate-on-scroll.visible.zoom-in {
      animation: zoomIn 0.9s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
    }
    .animate-on-scroll.visible.flip-in {
      animation: flipInX 0.9s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
    }

    /* Staggered child delays */
    .animate-on-scroll.visible.delay-1 { animation-delay: 0.15s; }
    .animate-on-scroll.visible.delay-2 { animation-delay: 0.3s; }
    .animate-on-scroll.visible.delay-3 { animation-delay: 0.45s; }
    .animate-on-scroll.visible.delay-4 { animation-delay: 0.6s; }

    /* Heading underline grow effect */
    .main-heading {
      position: relative;
      display: inline-block;
    }
    .main-heading::after {
      content: '';
      position: absolute;
      left: 50%; bottom: -4px;
      width: 0; height: 3px;
      background: #150e0c;
      transition: width 0.5s ease, left 0.5s ease;
    }
    .visible .main-heading::after,
    .animate-on-scroll.visible .main-heading::after {
      width: 100%; left: 0;
    }

    /* Hover lift for cards / video boxes */
    .video-section .video-box,
    .card {
      transition: transform 0.35s ease, box-shadow 0.35s ease;
    }
    .video-section .video-box:hover,
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 32px rgba(0,0,0,0.2);
    }

    /* Video Section */
    .video-section .video-box {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }
    .video-section .video-box video {
      width: 100%;
      display: block;
    }
    .video-section h4 {
      margin-top: 12px;
      font-weight: 600;
    }

    /* Social icon pulse */
    .social:hover {
      animation: pulse 0.5s ease;
    }
    @keyframes pulse {
      0%   { transform: scale(0.8); }
      50%  { transform: scale(1.15); }
      100% { transform: scale(1.1); }
    }

    /* Smooth button hover */
    .btn {
      transition: transform 0.25s ease, box-shadow 0.25s ease !important;
    }
    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 14px rgba(0,0,0,0.18);
    }
  </style>
</head>

<body>
  <section class="pb-4">
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top ">
      <a class="navbar-brand" href="#">
        <h3 class="font-weight-bold">Bhaskar K</h3>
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
         
          <li class="nav-item">
            <a class="nav-link" href="#contact">Contact</a>
          </li>
        </ul>
      </div>
    </nav>
  </section>
  <section class="pt-4">
    <div class="container-fluid pl-0 pr-0 animate-on-scroll fade-in" >
      <img src="images/banner.jpg" alt="" class="w-100">
    </div>
  </section>
  <section class="pd-section animate-on-scroll fade-in" id="about_author">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <h1 class="main-heading">About The Author</h1>
        </div>
      </div>
      <div class="row row-pd">
        <div class="col-md-4 animate-on-scroll slide-in-left">
          <img src="images/author_img.jpg" alt="Author Bhaskar K" class="w-100" style="box-shadow: 0 0 9px 4px #cecdcd;">
        </div>
        <div class="col-md-8 content-center animate-on-scroll slide-in-right">
          <h2 class="mt-head">Bhaskar K</h2>
          <p class="para-align para " style="font-size: 20px;">
            Bhaskar K is an engineer and finance professional with over three decades of experience in project finance, rising to the role of Deputy General Manager in a leading public sector bank. A CAIIB topper in Management Accountancy and Financial Management, he has handled credit appraisal, TEV studies, and international loan syndication, including international assignments in Hong Kong. His deep understanding of project finance is reflected throughout this book, making it a trusted resource for both learners and seasoned professionals.
          </p>
        </div>
      </div>
      
  </section>
  
  <section class="pd-section animate-on-scroll fade-in" id="about_book">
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
                <div class="row">

                  <div class="col-md-5">
                    <img src="images/book_img.jpg" alt="" id="author_book">
                  </div>
                  <div class="col-md-7 content-center">
                    <p class="para-align para" style="font-size: 16px;">
                 The inspiration behind this book stems from the gap I observed between textbook theory and real-world project appraisal. The process of conducting a Techno-Economic Viability (TEV) study, a key to project financing, requires more than just analytical skills; it demands a balanced understanding of management competency, technical feasibility, financial viability, market dynamics, and associated risks & mitigates. This book brings together practical frameworks, concept-based tools, and case-based insights on how to appraise a project for both debt and equity finance. Each chapter is structured to reflect the real-life approach adopted in evaluating promoters’ background, technical soundness, historical financial analysis, commercial feasibility, and financial viability. Special focus has been given to risk identification and mitigation strategies- often under-emphasized yet critical area in project finance. A dedicated chapter walks readers through a full-fledged financial appraisal case study. From estimating project cost and means of finance to validating assumptions, constructing projected financials, and evaluating profitability, leverage, liquidity, and return ratios, including key metrics like EBITDA margin, DER, ToL/TNW, DSCR, RoCE, RoE, IRR, etc. This chapter acts as a hands-on guide for professionals and learners alike. </p>
                    

                  </div>
                  <div class="col-12">
                  <a href="https://www.amazon.in/dp/B0FTMRFG8F" target="_blank" class="btn btn-outline-info m-1">Buy on Amazon</a>
                    <a href="https://www.amazon.in/Mastering-Project-Appraisal-Financial-Analysis-ebook/dp/B0G358L6GY/ref=tmm_kin_swatch_0" target="_blank" class="btn btn-outline-info m-1">Buy on Amazon Kindle</a>
                   
                    <a href="https://www.flipkart.com/product/p/itme?pid=9789371201391" target="_blank" class="btn btn-outline-info m-1">Buy on Flipkart</a>
                    <a href="https://store.bfcpublications.com/Non-fiction/Mastering-Project-Appraisal-&-Financial-Analysis" target="_blank" class="btn btn-outline-info m-1">Buy on BFC Store</a>
                    <a href="https://books.google.co.in/books/about?id=44iUEQAAQBAJ&redir_esc=y" target="_blank" class="btn btn-outline-info m-1">Google play ebook</a>

                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>

  </section>

  <!-- ===== Video Section ===== -->
  <section class="pd-section video-section animate-on-scroll fade-in-up" id="videos">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <h1 class="main-heading">Watch & Explore</h1>
        </div>
      </div>
      <div class="row pt-5">
        <div class="col-md-6 mb-4 animate-on-scroll slide-in-left">
          <div class="video-box">
            <video controls preload="metadata">
              <source src="images/bookrelease1.mp4" type="video/mp4">
              
            </video>
          </div>
        </div>
        <div class="col-md-6 mb-4 animate-on-scroll slide-in-right">
          <div class="video-box">
            <video controls preload="metadata">
              <source src="images/bookrelease2.mp4" type="video/mp4">
             
            </video>
          </div>
         
        </div>
      </div>
    </div>
  </section>

  <section class="pb-5 animate-on-scroll fade-in-up" id="purchase">
    <div class="container">
      <div class="row row-pd">
        <div class="col-md-12 text-center">
          <h1 class="main-heading">Purchase The Book</h1>
        </div>
      </div>
      <div class="row pt-5">
        <div class="col-md-12 position-relative">
          <img src="images/purchase_banner.jpg" class="w-100">

          <div class="d-md-flex purchase-btn">
            <a href="https://www.amazon.in/dp/B0FTMRFG8F" target="_blank" class="btn btn-outline-dark ml-md-2 ml-1">Amazon</a>
            <a href="https://www.amazon.in/Mastering-Project-Appraisal-Financial-Analysis-ebook/dp/B0G358L6GY/ref=tmm_kin_swatch_0" target="_blank" class="btn btn-outline-dark ml-md-2 ml-1">Amazon Kindle</a>
                   
            <a href="https://www.flipkart.com/product/p/itme?pid=9789371201391" target="_blank" class="btn btn-outline-dark ml-md-2 ml-1">Flipkart</a>
            <a href="https://store.bfcpublications.com/Non-fiction/Mastering-Project-Appraisal-&-Financial-Analysis" target="_blank" class="ml-md-2 ml-1 btn btn-outline-dark">BFC Store</a>
            <a href="https://books.google.co.in/books/about?id=44iUEQAAQBAJ&redir_esc=y" target="_blank" class="btn btn-outline-dark ml-md-2 ml-1">E-Book</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="pd-section animate-on-scroll fade-in" id="contact">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <h1 class="text-center main-heading">Get In Touch</h1>
        </div>
      </div>
      <div class="row pt-5 ">
        <div class="col-md-6 ">
         
          <ul class="list-group">
                        <li class="list-group-item bg-theme"><h5 class="text-light">Contacts</h5> </li>
                         <li class="list-group-item">

                        <span><i class="fas fa-map-marker-alt mr-3 text-theme" aria-hidden="true"></i>
                         
                        Flat 508, 1-1-365/A, Siddamsetty Himasai Heights, Road no.6, 
                        
                        <br> 
                       Jawaharnagar Hyderabad Telangana 500020
                        </span>
                        </li>
                        <li class="list-group-item">
                        <span><i class="fas fa-mobile-alt mr-3 text-theme" aria-hidden="true"></i>+919676445353 </span>
                        </li> 
                        <li class="list-group-item">basukcb@gmail.com
                        </li>
                        </ul>
          <ul class="list-group pt-3">
            <li class="list-group-item bg-theme">
              <h5 class="text-light">Find Me On Social Media</h5>
            </li>
            <li class="list-group-item">
              <br />
              <div class="text-center">
              <a href="https://www.facebook.com/profile.php?id=61579030709604" target="_blank"><i id="social-fb" class="fab fa-facebook-square fa-3x social"></i></a>
               <a href="https://www.instagram.com/bhas.kar1966/" target="_blank"><i id="social-gp" class="fab fa-instagram-square fa-3x social" target="_blank"></i></a>
                <a href="https://www.linkedin.com/in/bhaskar-kollapalli-b9323b356" target="_blank"><i id="social-gp" class="fab fa-linkedin fa-3x social" target="_blank"></i></a>
                <a href="https://x.com/basukcb" target="_blank"><i id="social-gp" class="fa-brands fa-x-twitter fa-3x social" target="_blank"></i></a>


              </div>
            </li>
          </ul>
        </div>
        <div class="col-md-6 shadow">
          <div class="p-4">
            <form action="#" method="post">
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

  <!-- Advanced Scroll Animation Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var targets = document.querySelectorAll('.animate-on-scroll');

      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            // Add visible → triggers the keyframe animation
            entry.target.classList.add('visible');
          } else {
            // Remove visible when out of view → animation replays on next scroll-in
            entry.target.classList.remove('visible');
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

      targets.forEach(function (el) { observer.observe(el); });
    });
  </script>
</body>

</html>