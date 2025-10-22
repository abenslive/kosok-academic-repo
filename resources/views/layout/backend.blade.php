<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="html 5 template">
    <meta name="author" content="">
    <title>Find Houses - HTML5 Template</title>
    <!-- FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="/asset/css/jquery-ui.css">
    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css?family=Lato:300,300i,400,400i%7CMontserrat:600,800" rel="stylesheet">
    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="/asset/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="/asset/css/font-awesome.min.css">
    <!-- ARCHIVES CSS -->
    <link rel="stylesheet" href="/asset/css/search.css">
    <link rel="stylesheet" href="/asset/css/dashbord-mobile-menu.css">
    <link rel="stylesheet" href="/asset/css/animate.css">
    <link rel="stylesheet" href="/asset/css/swiper.min.css">
    <link rel="stylesheet" href="/asset/css/magnific-popup.css">
    <link rel="stylesheet" href="/asset/css/lightcase.css">
    <link rel="stylesheet" href="/asset/css/owl-carousel.css">
    <link rel="stylesheet" href="/asset/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="/asset/css/menu.css">
    <link rel="stylesheet" href="/asset/css/slick.css">
    <link rel="stylesheet" href="/asset/css/styles.css">
    <link rel="stylesheet" id="color" href="/asset/css/default.css">
</head>

<body class="inner-pages maxw1600 m0a dashboard-bd">
<div id="wrapper" class="int_main_wraapper">
    <div class="dash-content-wrap">
        <header id="header-container" class="db-top-header">
            <!-- Header -->
            <div id="header">
                <div class="container-fluid">
                    <!-- Left Side Content -->
                    <div class="left-side">
                        <!-- Logo -->
                        <div id="logo">
                            <a href="index.html"><img src="/asset/images/logo.svg" alt=""></a>
                        </div>
                        <!-- Mobile Navigation -->
                        <div class="mmenu-trigger">
                            <button class="hamburger hamburger--collapse" type="button">
                                    <span class="hamburger-box">
							<span class="hamburger-inner"></span>
                                    </span>
                            </button>
                        </div>
                        <!-- Main Navigation -->
                        <nav id="navigation" class="style-1">
                            <ul id="responsive">
                                <li><a href="#">Home</a> </li>
                                <li><a href="#">Publication</a> </li>
                                <li><a href="#">Category</a> </li>
                            </ul>
                        </nav>
                        <div class="clearfix"></div>
                        <!-- Main Navigation / End -->
                    </div>

                    <div class="header-user-menu user-menu">
                        <div class="header-user-name">
                            <span><img src="/asset/images/testimonials/ts-1.jpg" alt=""></span>{{auth()->user()->name}}
                        </div>
                        <ul>
                            <li><a href="user-profile.html"> Profile</a></li>
                            <li><a href="change-password.html"> Change Password</a></li>
                            <li><a href="/logout">Logout</a></li>
                        </ul>
                    </div>
                    <!-- Right Side Content / End -->
                </div>
            </div>
            <!-- Header / End -->
        </header>
    </div>
    <div class="clearfix"></div>
    <section class="user-page section-padding pt-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-md-12 col-xs-12 pl-0 pr-0 user-dash">
                    <div class="user-profile-box mb-0">
                        <div class="sidebar-header"><img src="/asset/images/logo-blue.svg" alt="header-logo2.png"> </div>
                        <div class="header clearfix">
                            <img src="/asset/images/testimonials/ts-1.jpg" alt="avatar" class="img-fluid profile-img">
                        </div>
                        <div class="active-user">
                            <h2>{{auth()->user()->name}}</h2>
                        </div>
                        <div class="detail clearfix">
                            <ul class="mb-0">
                                <li>
                                    <a href="{{route('dashboard')}}">
                                        <i class="fa fa-map-marker"></i> Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a href="user-profile.html">
                                        <i class="fa fa-user"></i>Profile
                                    </a>
                                </li>
                                <li>
                                    <a href="{{route('publication-list')}}">
                                        <i class="fa fa-list" aria-hidden="true"></i>Publication
                                    </a>
                                </li>
                                <li>
                                    <a href="favorited-listings.html">
                                        <i class="fa fa-heart" aria-hidden="true"></i>Categories
                                    </a>
                                </li>
                                <li>
                                    <a class="active" href="{{route('manage-user')}}">
                                        <i class="fa fa-list" aria-hidden="true"></i>Manage User
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 col-md-12 col-xs-12 royal-add-property-area section_100 pl-0 user-dash2">
                    @yield('content')
                </div>
            </div>
        </div>
    </section>
    <footer class="first-footer">
        <div class="second-footer">
            <div class="container">
                <p>{{date('Y')}} © {{config('app.name')}} - All Rights Reserved.</p>
                <p>Powered by SIWES Student ICT</p>
            </div>
        </div>
    </footer>

    <a data-scroll href="#wrapper" class="go-up"><i class="fa fa-angle-double-up" aria-hidden="true"></i></a
    <div id="preloader">
        <div id="status">
            <div class="status-mes"></div>
        </div>
    </div>
    <!-- END PRELOADER -->

    <!-- ARCHIVES JS -->
    <script src="/asset/js/jquery-3.5.1.min.js"></script>
    <script src="/asset/js/popper.min.js"></script>
    <script src="/asset/js/jquery-ui.js"></script>
    <script src="/asset/js/tether.min.js"></script>
    <script src="/asset/js/moment.js"></script>
    <script src="/asset/js/bootstrap.min.js"></script>
    <script src="/asset/js/mmenu.min.js"></script>
    <script src="/asset/js/mmenu.js"></script>
    <script src="/asset/js/swiper.min.js"></script>
    <script src="/asset/js/swiper.js"></script>
    <script src="/asset/js/slick.min.js"></script>
    <script src="/asset/js/slick2.js"></script>
    <script src="/asset/js/fitvids.js"></script>
    <script src="/asset/js/jquery.waypoints.min.js"></script>
    <script src="/asset/js/jquery.counterup.min.js"></script>
    <script src="/asset/js/imagesloaded.pkgd.min.js"></script>
    <script src="/asset/js/isotope.pkgd.min.js"></script>
    <script src="/asset/js/smooth-scroll.min.js"></script>
    <script src="/asset/js/lightcase.js"></script>
    <script src="/asset/js/search.js"></script>
    <script src="/asset/js/owl.carousel.js"></script>
    <script src="/asset/js/jquery.magnific-popup.min.js"></script>
    <script src="/asset/js/ajaxchimp.min.js"></script>
    <script src="/asset/js/newsletter.js"></script>
    <script src="/asset/js/jquery.form.js"></script>
    <script src="/asset/js/jquery.validate.min.js"></script>
    <script src="/asset/js/searched.js"></script>
    <script src="/asset/js/dashbord-mobile-menu.js"></script>
    <script src="/asset/js/forms-2.js"></script>
    <script src="/asset/js/color-switcher.js"></script>
    <script src="/asset/js/dropzone.js"></script>

    <!-- MAIN JS -->
    <script src="/asset/js/script.js"></script>
    <script>
        $(".dropzone").dropzone({
            dictDefaultMessage: "<i class='fa fa-cloud-upload'></i> Click here or drop files to upload",
        });

    </script>
    <script>
        $(".header-user-name").on("click", function() {
            $(".header-user-menu ul").toggleClass("hu-menu-vis");
            $(this).toggleClass("hu-menu-visdec");
        });

    </script>

</div>
</body>
</html>
