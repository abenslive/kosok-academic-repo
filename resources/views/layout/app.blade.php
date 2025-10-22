<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="html 5 template">
    <meta name="author" content="">
    <title>@yield('title','Academic Repository')</title>
    <!-- FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('asset/favicon.ico')}}">
    <link rel="stylesheet" href="{{asset('asset/css/jquery-ui.css')}}">
    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css?family=Lato:300,300i,400,400i%7CMontserrat:600,800" rel="stylesheet">
    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="{{asset('asset/font/flaticon.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/fontawesome-all.min.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/fontawesome-5-all.min.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/font-awesome.min.css')}}">
    <!-- ARCHIVES CSS -->
    <link rel="stylesheet" href="{{asset('asset/css/search.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/animate.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/aos.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/aos2.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/lightcase.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/menu.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/slick.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/styles.css')}}">
    <link rel="stylesheet" href="{{asset('asset/css/maps.css')}}">
    <link rel="stylesheet" id="color" href="{{asset('asset/css/colors/pink.css')}}">
</head>

<body class="homepage-9 hp-6 homepage-1 mh">
    <div id="wrapper">
        <header id="header-container" class="header head-tr">
            <div id="header" class="head-tr bottom">
                <div class="container container-header">
                    <div class="left-side">
                        <div id="logo">
                            <a href="/"><img src="/asset/images/logo-white-1.svg" data-sticky-logo="images/logo-red.svg" alt=""></a>
                        </div>
                        <div class="mmenu-trigger">
                            <button class="hamburger hamburger--collapse" type="button">
                                <span class="hamburger-box">
							<span class="hamburger-inner"></span>
                                </span>
                            </button>
                        </div>
                        <nav id="navigation" class="style-1 head-tr">
                            @include('include.nav')
                        </nav>
                    </div>
                   @guest()
                        <div class="right-side d-none d-none d-lg-none d-xl-flex sign ml-0">
                            <div class="header-widget sign-in">
                                <a href="/login">Sign In</a>
                            </div>
                        </div>
                    @else
                        <div class="header-user-menu user-menu add">
                            <div class="header-user-name">Account</div>
                            <ul>
                                <li><a href="{{route('dashboard')}}"> Dashboard</a></li>
                                <li><a href="/logout">Log Out</a></li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>

        </header>
        <div class="clearfix"></div>
  @yield('content')
        <footer class="first-footer">
            <div class="second-footer rec-pro">
                <div class="container-fluid sd-f">
                    <p>{{date('Y')}} © {{config('app.name')}} - All Rights Reserved.</p>
                    <ul class="netsocials">
                        <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                        <li><a href="#"><i class="fa fa-youtube" aria-hidden="true"></i></a></li>
                    </ul>
                </div>
            </div>
        </footer>

        <a data-scroll href="#wrapper" class="go-up"><i class="fa fa-angle-double-up" aria-hidden="true"></i></a>

        <!--register form -->
        <div class="login-and-register-form modal">
            <div class="main-overlay"></div>
            <div class="main-register-holder">
                <div class="main-register fl-wrap">
                    <div class="close-reg"><i class="fa fa-times"></i></div>
                    <h3>Welcome to <span>Find<strong>Houses</strong></span></h3>
                    <div class="soc-log fl-wrap">
                        <p>Login</p>
                        <a href="#" class="facebook-log"><i class="fa fa-facebook-official"></i>Log in with Facebook</a>
                        <a href="#" class="twitter-log"><i class="fa fa-twitter"></i> Log in with Twitter</a>
                    </div>
                    <div class="log-separator fl-wrap"><span>Or</span></div>
                    <div id="tabs-container">
                        <ul class="tabs-menu">
                            <li class="current"><a href="#tab-1">Login</a></li>
                            <li><a href="#tab-2">Register</a></li>
                        </ul>
                        <div class="tab">
                            <div id="tab-1" class="tab-contents">
                                <div class="custom-form">
                                    <form method="post" name="registerform">
                                        <label>Username or Email Address * </label>
                                        <input name="email" type="text" onClick="this.select()" value="">
                                        <label>Password * </label>
                                        <input name="password" type="password" onClick="this.select()" value="">
                                        <button type="submit" class="log-submit-btn"><span>Log In</span></button>
                                        <div class="clearfix"></div>
                                        <div class="filter-tags">
                                            <input id="check-a" type="checkbox" name="check">
                                            <label for="check-a">Remember me</label>
                                        </div>
                                    </form>
                                    <div class="lost_password">
                                        <a href="#">Lost Your Password?</a>
                                    </div>
                                </div>
                            </div>
                            <div class="tab">
                                <div id="tab-2" class="tab-contents">
                                    <div class="custom-form">
                                        <form method="post" name="registerform" class="main-register-form" id="main-register-form2">
                                            <label>First Name * </label>
                                            <input name="name" type="text" onClick="this.select()" value="">
                                            <label>Second Name *</label>
                                            <input name="name2" type="text" onClick="this.select()" value="">
                                            <label>Email Address *</label>
                                            <input name="email" type="text" onClick="this.select()" value="">
                                            <label>Password *</label>
                                            <input name="password" type="password" onClick="this.select()" value="">
                                            <button type="submit" class="log-submit-btn"><span>Register</span></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--register form end -->

        <!-- START PRELOADER -->
        <div id="preloader">
            <div id="status">
                <div class="status-mes"></div>
            </div>
        </div>
        <!-- END PRELOADER -->

        <!-- ARCHIVES JS -->
        <script src="{{asset('asset/js/jquery-3.5.1.min.js')}}"></script>
        <script src="{{asset('asset/js/rangeSlider.js')}}"></script>
        <script src="{{asset('asset/js/tether.min.js')}}"></script>
        <script src="{{asset('asset/js/moment.js')}}"></script>
        <script src="{{asset('asset/js/bootstrap.min.js')}}"></script>
        <script src="{{asset('asset/js/mmenu.min.js')}}"></script>
        <script src="{{asset('asset/js/mmenu.js')}}"></script>
        <script src="{{asset('asset/js/aos.js')}}"></script>
        <script src="{{asset('asset/js/aos2.js')}}"></script>
        <script src="{{asset('asset/js/animate.js')}}"></script>
        <script src="{{asset('asset/js/slick.min.js')}}"></script>
        <script src="{{asset('asset/js/fitvids.js')}}"></script>
        <script src="{{asset('asset/js/jquery.waypoints.min.js')}}"></script>
        <script src="{{asset('asset/js/typed.min.js')}}"></script>
        <script src="{{asset('asset/js/jquery.counterup.min.js')}}"></script>
        <script src="{{asset('asset/js/imagesloaded.pkgd.min.js')}}"></script>
        <script src="{{asset('asset/js/isotope.pkgd.min.js')}}"></script>
        <script src="{{asset('asset/js/smooth-scroll.min.js')}}"></script>
        <script src="{{asset('asset/js/lightcase.js')}}"></script>
        <script src="{{asset('asset/js/search.js')}}"></script>
        <script src="{{asset('asset/js/owl.carousel.js')}}"></script>
        <script src="{{asset('asset/js/jquery.magnific-popup.min.js')}}"></script>
        <script src="{{asset('asset/js/ajaxchimp.min.js')}}"></script>
        <script src="{{asset('asset/js/newsletter.js')}}"></script>
        <script src="{{asset('asset/js/jquery.form.js')}}"></script>
        <script src="{{asset('asset/js/jquery.validate.min.js')}}"></script>
        <script src="{{asset('asset/js/searched.js')}}"></script>
        <script src="{{asset('asset/js/forms-2.js')}}"></script>
        <script src="{{asset('asset/js/map-style2.js')}}"></script>
        <script src="{{asset('asset/js/range.js')}}"></script>
        <script src="{{asset('asset/js/color-switcher.js')}}"></script>
        <script>
            $(window).on('scroll load', function() {
                $("#header.cloned #logo img").attr("src", $('#header #logo img').attr('data-sticky-logo'));
            });

        </script>

        <!-- Slider Revolution scripts -->
        <script src="revolution/js/jquery.themepunch.tools.min.js"></script>
        <script src="revolution/js/jquery.themepunch.revolution.min.js"></script>

        <script>
            var typed = new Typed('.typed', {
                strings: ["House ^2000", "Apartment ^2000", "Plaza ^4000"],
                smartBackspace: false,
                loop: true,
                showCursor: true,
                cursorChar: "|",
                typeSpeed: 50,
                backSpeed: 30,
                startDelay: 800
            });

        </script>

        <script>
            $('.slick-lancers').slick({
                infinite: false,
                slidesToShow: 4,
                slidesToScroll: 1,
                dots: true,
                arrows: false,
                adaptiveHeight: true,
                responsive: [{
                    breakpoint: 1292,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 2,
                        dots: true,
                        arrows: false
                    }
                }, {
                    breakpoint: 993,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 2,
                        dots: true,
                        arrows: false
                    }
                }, {
                    breakpoint: 769,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        dots: true,
                        arrows: false
                    }
                }]
            });

        </script>

        <script>
            $('.job_clientSlide').owlCarousel({
                items: 2,
                loop: true,
                margin: 30,
                autoplay: false,
                nav: true,
                smartSpeed: 1000,
                slideSpeed: 1000,
                navText: ["<i class='fa fa-chevron-left'></i>", "<i class='fa fa-chevron-right'></i>"],
                dots: false,
                responsive: {
                    0: {
                        items: 1
                    },
                    991: {
                        items: 3
                    }
                }
            });

        </script>

        <script>
            $('.style2').owlCarousel({
                loop: true,
                margin: 0,
                dots: false,
                autoWidth: false,
                autoplay: true,
                autoplayTimeout: 5000,
                responsive: {
                    0: {
                        items: 2,
                        margin: 20
                    },
                    400: {
                        items: 2,
                        margin: 20
                    },
                    500: {
                        items: 3,
                        margin: 20
                    },
                    768: {
                        items: 4,
                        margin: 20
                    },
                    992: {
                        items: 5,
                        margin: 20
                    },
                    1000: {
                        items: 7,
                        margin: 20
                    }
                }
            });

        </script>

        <script>
            $(".dropdown-filter").on('click', function() {

                $(".explore__form-checkbox-list").toggleClass("filter-block");

            });

        </script>

        <!-- MAIN JS -->
        <script src="{{asset('asset/js/script.js')}}"></script>

    </div>
    <!-- Wrapper / End -->
</body>


<!-- Mirrored from code-theme.com/html/findhouses/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 19 Sep 2025 08:59:54 GMT -->
</html>
