<!DOCTYPE html>
<html lang="en">
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Bantuin Kerja</title>
    <meta name="description" content="Jobfair  Bantuin Kerja 2024" />
    <meta name="keywords" content="jobfair, trenggalek, kediri , tulungagung, bantuin kerja" />
    <meta name="author" content="Bead IT Consultant" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <link rel="manifest" href="site.webmanifest"> -->
    <link rel="icon" href="{{ asset('storage/galeri/'.$profil[0]->logo) }}" />

    <!-- CSS here -->
    <link rel="stylesheet" href="{{url('depan/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{url('depan/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{url('depan/css/flaticon.css')}}">
    <link rel="stylesheet" href="{{url('depan/css/price_rangs.css')}}">
    <link rel="stylesheet" href="{{url('depan/css/slicknav.css')}}">
    <link rel="stylesheet" href="{{url('depan/css/animate.min.css')}}">
    <link rel="stylesheet" href="{{url('depan/css/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{url('depan/css/fontawesome-all.min.css')}}">
    <link rel="stylesheet" href="{{url('depan/css/themify-icons.css')}}">
    <link rel="stylesheet" href="{{url('depan/css/slick.css')}}">
    <!-- <link rel="stylesheet" href="{{url('depan/css/nice-select.css')}}"> -->
    <link rel="stylesheet" href="{{url('depan/css/style.css')}}">


    <style media="all">
        #muncul {
            display: none
        }

        #muncul2 {
            display: none
        }

        #logo {
            width: 150px;
        }

        #filtersekolah {
            width: 39.4%;
        }

        #filtergelombang {
            width: 39.4%;
        }

        .dukung {
            width: 70%;
            display: block;
            margin: auto;
        }


        @media (max-width:800px) {
            #muncul {
                display: block
            }

            #filtersekolah {
                width: 100%;
            }

            #filtergelombang {
                width: 100%;
            }

            #muncul2 {
                display: block
            }

            #logo {
                width: 100px;
            }

            .dukung {
                width: 150px;
                display: block;
                margin: auto;
            }
        }
    </style>
</head>

<body>
    <!-- Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="{{ asset('storage/galeri/'.$profil[0]->logo) }}" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Preloader Start -->
    <header>
        <!-- Header Start -->
        <div class="header-area header-transparrent">
            <div class="headder-top header-sticky">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-2">
                            <!-- Logo -->
                            <div class="logo">
                                <a href="/"><img id="logo" src="{{ asset('storage/galeri/'.$profil[0]->logo) }}" alt=""></a>
                            </div>
                        </div>
                        <div class="col-lg-9 col-md-9">
                            <div class="menu-wrapper">
                                <!-- Main-menu -->
                                <div class="main-menu">
                                    <nav class="d-none d-lg-block">
                                        <ul id="navigation">
                                            <li><a href="/">Home</a></li>
                                            <li><a href="/lowongan">Lowongan</a></li>
                                            <li><a href="#footer-area">Contact</a></li>
											<li><a href="https://siapkerja.bantuinkerja.com/">Siap Kerja</a></li>
                                            <li id="muncul"><a href="/login">Login</a></li>
                                            <li id="muncul2"><a href="/register">Register</a></li>
                                        </ul>
                                    </nav>
                                </div>
                                <!-- Header-btn -->
                                <div class="header-btn d-none f-right d-lg-block">
                                    <a href="/register" class="btn head-btn1">Register</a>
                                    <a href="/login" class="btn head-btn2">Login</a>
                                </div>
                            </div>
                        </div>
                        <!-- Mobile Menu -->
                        <div class="col-12">
                            <div class="mobile_menu d-block d-lg-none"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Header End -->
    </header>
    @yield('content')
    <footer id="footer-area">
        <!-- Footer Start-->
        <div class="footer-area footer-bg pt-50"><!--footer-padding-->
            <div class="container">
                <div class="row d-flex justify-content-between">
                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                        <div class="single-footer-caption mb-50">
                            <div class="single-footer-caption mb-30">
                                <div class="footer-tittle">
                                    <h4>Tentang Kami</h4>
                                    <div class="footer-pera">
                                        <p>Bantuin Kerja merupakan platform pencari kerja yang bertujuan membantu solusi pencari kerja untuk mendapatkan pekerjaan yang bekerjasama dengan pihak industri untuk memudahkan pencari kerja mendapatkan pekerjaan impiannya</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-5">
                        <div class="single-footer-caption mb-50">
                            <div class="footer-tittle">
                                <h4>Contact Info</h4>
                                <ul>
                                    <li>
                                        <p>{{$propil[0]->alamat}}</p>
                                    </li>
                                    <li><a href="https://wa.me/6281359958849?text=Halo%20admin%20bantuinkerja,%20Saya%20ingin%20bertanya%20">WA : 081359958849 (Pak Fajar)</a></li>
									<li><a href="https://wa.me/6285259599000?text=Halo%20admin%20bantuinkerja,%20Saya%20ingin%20bertanya%20">WA : 085259599000 (Pak Andri)</a></li>
                                    <li><a href="mailto:admin@bantuinkerja.com">Email : admin@bantuinkerja.com</a></li>
                                </ul>
                            </div>

                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-5">
                        <div class="single-footer-caption mb-50">
                            <div class="footer-tittle">
                                <h4>Link Penting</h4>
                                <ul>
                                    <li><a href="/sekolah"> Lowongan</a></li>
                                    <li><a href="/login">Login</a></li>
                                    <li><a href="/register">Register</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!--  -->

            </div>
        </div>
        <!-- footer-bottom area -->
        <div class="footer-bottom-area footer-bg">
            <div class="container">
                <div class="footer-border">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="col-xl-10 col-lg-10 ">
                            <div class="footer-copy-right">
                                <p><!-- Link back to Colorlib  be removed. Template is licensed under CC BY 3.0. -->
                                    Copyright &copy;<script>
                                        document.write(new Date().getFullYear());
                                    </script> All rights reserved by <a href="https://beadgrup.com/" target="_blank">Bead IT Consultant</a>
                                    <!-- Link back to Colorlib  be removed. Template is licensed under CC BY 3.0. --></p>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2">
                            <div class="footer-social f-right">
                                <a href="https://www.facebook.com/groups/1341144782885751"><i class="fab fa-facebook-f"></i></a>
                                <!-- <a href="#"><i class="fab fa-twitter"></i></a> -->
                                <a href="https://www.instagram.com/bantuin.kerja/"><i class="fab fa-instagram"></i></a>
                                <!-- <a href="#"><i class="fab fa-behance"></i></a> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End-->
    </footer>

    <!-- JS here -->

    <!-- JS here -->

    <!-- All JS Custom Plugins Link Here here -->
    <script src="{{url('depan/js/vendor/modernizr-3.5.0.min.js')}}"></script>
    <!-- Jquery, Popper, Bootstrap -->
    <script src="{{url('depan/js/vendor/jquery-1.12.4.min.js')}}"></script>
    <script src="{{url('depan/js/popper.min.js')}}"></script>
    <script src="{{url('depan/js/bootstrap.min.js')}}"></script>
    <!-- Jquery Mobile Menu -->
    <script src="{{url('depan/js/jquery.slicknav.min.js')}}"></script>

    <!-- Jquery Slick , Owl-Carousel Plugins -->
    <script src="{{url('depan/js/owl.carousel.min.js')}}"></script>
    <script src="{{url('depan/js/slick.min.js')}}"></script>
    <script src="{{url('depan/js/price_rangs.js')}}"></script>

    <!-- One Page, Animated-HeadLin -->
    <script src="{{url('depan/js/wow.min.js')}}"></script>
    <script src="{{url('depan/js/animated.headline.js')}}"></script>
    <script src="{{url('depan/js/jquery.magnific-popup.js')}}"></script>

    <!-- Scrollup, nice-select, sticky -->
    <script src="{{url('depan/js/jquery.scrollUp.min.js')}}"></script>
    <!-- <script src="{{url('depan/js/jquery.nice-select.min.js')}}"></script> -->
    <script src="{{url('depan/js/jquery.sticky.js')}}"></script>

    <!-- contact js -->
    <script src="{{url('depan/js/contact.js')}}"></script>
    <script src="{{url('depan/js/jquery.form.js')}}"></script>
    <script src="{{url('depan/js/jquery.validate.min.js')}}"></script>
    <script src="{{url('depan/js/mail-script.js')}}"></script>
    <script src="{{url('depan/js/jquery.ajaxchimp.min.js')}}"></script>

    <!-- Jquery Plugins, main Jquery -->
    <script src="{{url('depan/js/plugins.js')}}"></script>
    <script src="{{url('depan/js/main.js')}}"></script>
    <link href="{{url('depan/css/select2.min.css')}}" rel="stylesheet" />
    <script src="{{url('depan/js/select2.min.js')}}"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
</body>

</html>