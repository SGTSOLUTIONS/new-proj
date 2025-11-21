<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>StreamIT | Responsive Bootstrap 5 Template</title>
  <!-- Google Font Api KEY-->
  <meta name="google_font_api" content="AIzaSyBG58yNdAjc20_8jAvLNSVi9E4Xhwjau_k">

  <!-- Favicon -->
  <link rel="shortcut icon" href="images/favicon.ico">

  <!-- Library / Plugin Css Build -->
  <link rel="stylesheet" href="css/libs.min.css">

  <!-- font-awesome css -->
  <link rel="stylesheet" href="css/all.min.css">

  <!-- Iconly css -->
  <link rel="stylesheet" href="css/style_1.css">

  <!-- Animate css -->
  <link rel="stylesheet" href="css/animate.min.css">

  <!-- SwiperSlider css -->
  <link rel="stylesheet" href="css/swiper.min.css">


  <!-- Sweetlaert2 css -->
  <link rel="stylesheet" href="css/sweetalert2.min.css">



  <!-- Streamit Design System Css -->
  <link rel="stylesheet" href="css/streamit.min.css">

  <!-- Custom Css -->
  <link rel="stylesheet" href="css/custom.min.css">

  <!-- Rtl Css -->
  <link rel="stylesheet" href="css/rtl.min.css">

  <!-- Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;0,900;1,300&display=swap"
    rel="stylesheet">


  <!-- Phosphor icons  -->
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/style_2.css">

  <link rel="stylesheet" href="css/style_3.css">


  <link rel="stylesheet" href="css/iconly.css">
</head>

<style>
  body {
    margin: 0;
    background: #0b0b0b;
    overflow-x: hidden;
  }

  #loader {
    position: fixed;
    inset: 0;
    background: #0b0b0b;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 99999;
    overflow: hidden;
  }

  /* Logo animation */
  .loader-logo {
    width: 180px;
    opacity: 0;
    transform: scale(0.4) rotate(8deg);
    filter: drop-shadow(0 0 20px #ff2b2b);
    animation: revealLogo 1.6s forwards ease-out;
  }

  /* Reveal animation */
  @keyframes revealLogo {
    0% {
      opacity: 0;
      transform: scale(0.4) rotate(8deg);
      filter: blur(8px);
    }

    50% {
      opacity: 1;
      transform: scale(1.1) rotate(0deg);
      filter: blur(0px) drop-shadow(0 0 20px #ff2b2b);
    }

    100% {
      opacity: 1;
      transform: scale(1) rotate(0deg);
      filter: drop-shadow(0 0 12px #ff2b2b);
    }
  }

  /* Fade-out after animation */
  #loader.hide {
    animation: fadeOutLoader 0.7s forwards ease-in;
  }

  @keyframes fadeOutLoader {
    to {
      opacity: 0;
      visibility: hidden;
    }
  }
</style>

<body class="  ">
  <span class="screen-darken"></span>
  <!-- loader Start -->
  <!-- loader Start -->
  <!-- PRELOADER -->
  <div id="loader">
    <div class="loader-content">
      <img src="images/logo.png" class="loader-logo" alt="logo">
      <audio id="loader-audio" src="audio/reveal.mp3"></audio>
    </div>
  </div>
