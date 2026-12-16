<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from www.ekdantacorp.com/index.php by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 19 Nov 2026 03:56:24 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="Ekdanta Corporation" />

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ed3237" />
    <!-- FAVICONS ICON -->
    <link rel="icon" href="images/favicon.html" type="image/x-icon" />
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />

    <title>Neek Toss</title>


    <!-- Google tag (gtag.js) -->
        
	
	
    <meta name="robots" content="index, follow" />




        <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="css/fontawesome/css/font-awesome.min.css" />
        <link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
        <link rel="stylesheet" type="text/css" href="css/slick.css">
        <link rel="stylesheet" type="text/css" href="css/slick-theme.css">
        <link rel="stylesheet" type="text/css" href="css/magnific-popup.min.css">
        <link rel="stylesheet" type="text/css" href="css/loader.min.css">
        <link rel="stylesheet" type="text/css" href="css/style.css">
        <link rel="stylesheet" type="text/css" href="css/flaticon.min.css">
        <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700,800,900&amp;display=swap"
        rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Oswald:400,500,600,700&amp;display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Raleway:300,400,500,600,700,800,900&amp;display=swap"
        rel="stylesheet">
        <link
        href="https://fonts.googleapis.com/css?family=Montserrat:100,100italic,200,200italic,300,300italic,regular,italic,500,500italic,600,600italic,700,700italic,800,800italic,900,900italic&amp;subset=latin-ext,cyrillic-ext,vietnamese,latin,cyrillic"
        rel="stylesheet" type="text/css" />
        <link
        href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300,300italic,regular,italic,700,700italic&amp;subset=latin-ext,greek-ext,cyrillic-ext,greek,vietnamese,latin,cyrillic"
        rel="stylesheet" type="text/css" />
    
    
<!-- main contant  style  -->
 <!-- style for about us main head -->
<style>
    .contant-header{
        width: 100%;
        height: 200px;
        background-image: url("images/about/bg-img2.jpg");
        background-size: cover;
        /* background-position: center; */
        align-items: center;
        display: flex;
        justify-content: center;
        flex-direction: column;
    }
    h1{
        color: black;
    }
    .header-home-link a{
        color: red;
    }

    /*   style for gallery  */

    .neektoss-gallery-img {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin: 80px 10px;
    }

    .neektoss-gallery-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }


    .neektoss-gallery-img1 {
        border: 1px solid transparent; 
        border-radius: 10px;
        overflow: hidden; 
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    /* hover effect */

    .neektoss-gallery-img1:hover {
        border-color: rgb(252, 85, 85); 
        box-shadow: 0 8px 16px rgba(228, 10, 10, 0.2); 
    }

    .neektoss-gallery-img1:hover img {
        transform: scale(1.08); 
    }

    /* Tablet */
    @media (max-width: 991px) {
        .neektoss-gallery-img {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Mobile */
    @media (max-width: 576px) {
        .neektoss-gallery-img {
            grid-template-columns: 1fr;
            gap: 30px;
        }
    }
</style>
</head>

<body>
    <div class="page-wraper">
        <?php include "header.php"?>
    </div>

  <!-- main contant  -->
<main class="main-contant" style="margin-top: 110px;">

    <!-- header main contant -->
    <div class="contant-header">
        <div class="header2">
            <h1>Gallery</h1>
        </div>
        <div class="header-home-link">
            <a href="index.php">Home </a> >> 
            <a href="contact-us.php">contact us</a>
        </div>
    </div>
    
    <!-- gallery page -->
    <div class="neektoss-gallery">
        <div class="neektoss-gallery-grid">
            <div class="neektoss-gallery-img">
                <div class="neektoss-gallery-img1">
                    <img src="images/about/oil.png" alt="Neek Toss Jig and Fixture">
                </div>
                <div class="neektoss-gallery-img1">
                    <img src="images/about/flc.png" alt="Neek Toss Portable Chamfering Tool">
                </div>
                <div class="neektoss-gallery-img1">
                    <img src="images/about/pp.png" alt="Neek Toss Temperature Control Unit">
                </div>
                <div class="neektoss-gallery-img1">
                    <img src="images/about/1.png" alt="Neek Toss Miter Saw Cutting Machine">
                </div>
            </div>
        </div>
    </div>
</main>
    
    <div class="page-fooeter">
        <?php include "footer.php"?>
    </div>
</body>
</html>