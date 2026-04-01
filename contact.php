<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Mudra Digital</title>
    <!-- Stylesheets -->
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montaga&display=swap" rel="stylesheet">

    <link rel="shortcut icon" href="images/mudra-logo2.png" type="image/x-icon">
    <link rel="icon" href="images/mudra-logo2.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

</head>

<body>

    <div class="page-wrapper">

        <?php include 'includes/header.php';?>


        <!-- Page Title -->
        <section class="page-title">
            <div class="auto-container">
                <!-- Icons Box -->
                <div class="icons-box parallax-scene-1">
                    <div class="icon-one" data-depth="0.10"></div>
                    <div class="icon-two" data-depth="0.30">
                        <img src="images/vector-9.png" alt="" />
                    </div>
                    <div class="icon-three" data-depth="0.30">
                        <img src="images/vector-34.png" alt="" />
                    </div>
                    <div class="icon-four" data-depth="0.10"></div>
                </div>
                <h2>Contact Us</h2>
                <ul class="bread-crumb clearfix">
                    <li><a href="index.php">Home</a></li>

                    <li>Contact Us</li>
                </ul>
            </div>
        </section>
        <!-- End Page Title -->

        <!-- Contact Info Section -->
        <section class="contact-info-section">
            <div class="auto-container">
                <div class="row clearfix">


                    <!-- Info Column -->
                    <div class="info-column col-xl-4 col-lg-6 col-md-6 col-sm-12">
                        <div class="inner-column d-flex align-items-center">
                            <div class="icon flaticon-map"></div>
                            <div class="content">
                                <strong>Office Location</strong>
                                <div class="text">407, Neha Apartment,
                                    Shaniwar Peth, Pune-411030</div>
                            </div>
                        </div>
                    </div>
                    <!-- Info Column -->
                    <div class="info-column col-xl-4 col-lg-6 col-md-6 col-sm-12">
                        <div class="inner-column d-flex align-items-center">
                            <div class="icon flaticon-email-1"></div>
                            <div class="content">
                                <strong>Mail address</strong>
                                <a href="mailto:mudradigitalpune@gmail.com">mudradigitalpune@gmail.com</a>
                            </div>
                        </div>
                    </div>

                    <!-- Info Column -->
                    <div class="info-column col-xl-4 col-lg-6 col-md-6 col-sm-12">
                        <div class="inner-column d-flex align-items-center">
                            <div class="icon flaticon-telephone"></div>
                            <div class="content">
                                <strong>Phone Number</strong> <a href="tel:+91 772 19977 99">+91 772 199 7799</a>
                                <a href="tel:+91 880 670 9099">+91 880 670 9099</a>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </section>
        <!-- End Contact Info Section -->
        <!-- Contact Section -->
        <section class="contact-section">
            <div class="auto-container">
                <div class="row clearfix">
                    <!-- Image Column -->

                    <!-- Form Column -->
                    <div class="form-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <h2 style="margin-bottom: 20px;">Send Us a Message</h2>
                            <!-- Contact Form -->
                            <div class="contact-form">
                                <form method="post" action="js/sendenquiry.php"
                                    onSubmit="javascript:return validate();">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6">
                                            <div class="form-pos contect_form1">
                                                <div class="form-group i-name">

                                                    <input type="text" class="form-control require" name="first_name"
                                                        required="required" placeholder="First Name">

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="form-pos contect_form1">
                                                <div class="form-group i-name">

                                                    <input type="number" class="form-control require" name="last_name"
                                                        required="required" placeholder="Phone Number">

                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.col-md-12 -->
                                        <div class="col-lg-12 col-md-12">
                                            <div class="form-e">
                                                <div class="form-group i-email contect_form1" style="margin-top: 30px;">
                                                    <input type="email" class="form-control require" name="email"
                                                        required="required" placeholder="Email" data-valid="email"
                                                        data-error="Email should be valid.">

                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.col-md-12 -->
                                        <div class="col-md-12">
                                            <div class="form-m">
                                                <div class=" form-group i-message contect_form1"
                                                    style="margin-top: 30px;">

                                                    <textarea class="form-control require" name="message" required
                                                        rows="10" id="messageTen" placeholder="Message"
                                                        style="height:150px;"></textarea>

                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.col-md-12 -->
                                        <div class="col-md-12 " style="margin-top:20px;">
                                            <div class="tb_es_btn_div px-btn-black">
                                                <div class="response"></div>
                                                <div class="tb_es_btn_wrapper conatct_btn2 cont_bnt">

                                                    <button class="ul-btn default-btn theme-btn btn-style-one clearfix"
                                                        type="submit"><i
                                                            class="flaticon-fast-forward-double-right-arrows-symbol"></i>
                                                        Get in Touch</button>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d1891.6147165702448!2d73.84931020641801!3d18.51853133895442!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1s407%2C%20Neha%20Apartment%2C%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20Shaniwar%20Peth%2C%20Pune-411030!5e0!3m2!1sen!2sin!4v1772619239464!5m2!1sen!2sin"
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Contact Section -->

        <?php include 'includes/footer.php';?>

    </div>
    <!--End pagewrapper-->
    <!-- scrollToTop start -->
    <div class="progress-wrap active-progress">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
                style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919px, 307.919px; stroke-dashoffset: 228.265px;">
            </path>
        </svg>
    </div>
    <!-- scrollToTop end -->

    <script src="js/jquery.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/magnific-popup.min.js"></script>
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/appear.js"></script>
    <script src="js/parallax.min.js"></script>
    <script src="js/tilt.jquery.min.js"></script>
    <script src="js/jquery.paroller.min.js"></script>
    <script src="js/owl.js"></script>
    <script src="js/wow.js"></script>
    <script src="js/isotope.js"></script>
    <script src="js/odometer.js"></script>
    <script src="js/mixitup.js"></script>
    <script src="js/backToTop.js"></script>
    <script src="js/nav-tool.js"></script>
    <script src="js/jquery-ui.js"></script>
    <script src="js/TweenMax.min.js"></script>
    <script src="js/script.js"></script>

    <!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
    <!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

</body>

</html>