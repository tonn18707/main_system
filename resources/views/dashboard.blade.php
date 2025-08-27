<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>NOVA - DASHBOARD</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400&display=swap" rel="stylesheet" />

    <!-- Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/vendor.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/nice-select.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/fancybox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}" />
    {{-- <link rel="stylesheet" href="{{ asset('css/Nav.css') }}"> --}}
</head>
<style>
    .all-item-area-2 .all-isotope-item .item-details:before {
        content: "";
        position: absolute;
        height: 3px;
        width: 100%;
        left: 0;
        background: transparent !important;
        bottom: 68px;
    }
</style>

<body>
    <!-- preloader area start -->
    <div class="preloader" id="preloader">
        <div class="preloader-inner">
            <div class="spinner">
                <div class="dot1"></div>
                <div class="dot2"></div>
            </div>
        </div>
    </div>
    <!-- preloader area end -->
    <!-- search popup start-->
    <div class="body-overlay" id="body-overlay"></div>
    <div class="td-search-popup" id="td-search-popup">
        <form action="index.html" class="search-form">
            <div class="form-group">
                <input type="text" class="form-control" placeholder="Search....." />
            </div>
            <button type="submit" class="submit-btn">
                <i class="fa fa-search"></i>
            </button>
        </form>
    </div>
    <!-- dkt-sitebar-menu end-->

    <!-- dkt-sitebar-menu start-->
    <div class="dkt-sitebar-menu">
        <div class="dkt-sitebar-menu">
            <a class="dkt-sitebar-close" href="#"><i class="fa fa-times"></i></a>
            <div class="dkt-details-inner">
                <div class="logo">
                    <a href="index.html"><img src="{{ asset('images/NOVALOGO.jpg') }}" alt="img" height="100" /></a>
                </div>
                <p class="details">ติดต่อฝ่าย IT</p>
                <div class="address-inner">
                    <h5>Address</h5>
                    <p>-</p>
                </div>
                <div class="address-inner">
                    <h5>Phone</h5>
                    <p>-</p>
                </div>
                <div class="address-inner mb-0">
                    <h5>Email</h5>
                    <p>-</p>
                </div>
            </div>
            <div class="dkt-market-earn">
                <form action="{{ route('logout') }}" method="POST">
                    <button class="logout" type="submit">LOGOUT</button>
                </form>

                <!-- <div class="address-inner">
                    <h5>Market Earning</h5>
                    <p>online store with lots of digital product and exclusive Item</p>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="earn-inner">
                            <p>Item Sold</p>
                            <h5>12501</h5>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="earn-inner">
                            <p>Total Earning</p>
                            <h5>25804</h5>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
    <!-- dkt-sitebar-menu end-->

    <!-- navbar start -->
    <div class="navbar-area navbar-area-2">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid nav-container">
                <div class="responsive-mobile-menu">
                    <button class="menu toggle-btn d-block d-lg-none" data-target="#dkt_main_menu" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="icon-left"></span>
                        <span class="icon-right"></span>
                    </button>
                </div>
                <div class="logo">
                    <a class="main-logo" href=""><img src="{{ asset('images/NOVALOGO4.jpg') }}" alt="img"
                            width="55%" /></a>
                </div>
                <!-- <div class="nav-right-part nav-right-part-mobile">
                    <a class="btn btn-base" href="#">Login</a>
                </div>
                <div class="collapse navbar-collapse" id="dkt_main_menu">
                    <ul class="navbar-nav menu-open">
                        <li class="menu-item-has-children current-menu-item">
                            <a href="#">Home</a>
                            <ul class="sub-menu">
                                <li><a href="index.html">Home 01</a></li>
                                <li><a href="index-2.html">Home 02</a></li>
                            </ul>
                        </li>

                    </ul>
                </div> -->

                <div class="nav-right-part nav-right-part-desktop">
                    <div class="profile-user">
                        <div class="profile-image">
                            <img src="{{ asset('images/marketing5.png') }}" alt="" />
                            <h6>first-name lastname</h6>
                            <!-- <div class="profile-name">first-name lastname</div> -->
                        </div>
                    </div>
                    <ul>
                        <!-- <li><a href="#"><img src="asset/img/icon/2m.png" alt="icon">0 Items</a></li>  -->
                        <li>
                            <a class="search" href="#"><img src="{{ asset('images/img/icon/1b.png') }}" alt="icon" /></a>
                        </li>
                        <li class="menu-bar dropdown-menu-btn">
                            <a href="#"><i class="fa fa-bars"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
    <!-- navbar end -->

    <!-- all-item area start -->
    <section class="all-item-area all-item-area-2 pd-top-100 pd-bottom-100" style="margin-top: 50px">
        <div class="container-fluid">
            <div class="header-shadow-inner">
                <div class="row">
                    <div class="col-lg-9 align-self-center">
                        <div class="isotope-filters item-isotope-btn">
                            <button class="button active ml-0" data-filter="*">
                                ทั้งหมด
                            </button>
                            <button class="button" data-filter=".it-menu">ไอที</button>
                            <button class="button" data-filter=".telesale-menu">
                                เทเลเซลล์
                            </button>
                            <button class="button" data-filter=".marketing-menu">
                                การตลาด
                            </button>
                            <button class="button" data-filter=".service-menu">
                                ซ่อมบำรุง
                            </button>
                            <button class="button" data-filter=".store-menu">
                                คลังสินค้า
                            </button>
                            <button class="button" data-filter=".HR-menu">
                                ทรัพยากรบุคคล
                            </button>
                        </div>
                    </div>
                    <!-- <div class="col-lg-3">
                        <form class="single-select-inner float-lg-right">
                            <select>
                                <option>All resources</option>
                                <option value="1">1 resource</option>
                                <option value="2">2 resource</option>
                                <option value="3">3 resource</option>
                            </select>
                        </form>
                    </div> -->
                </div>
            </div>
            <div class="all-item-section">
                <div class="item-isotope row">
                    <div class="item-sizer col-1"></div>
                    <!-- gallery item start here -->

                    <!-- it-contract -->
                    <div class="all-isotope-item col-lg-3 col-sm-6 it-menu">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="{{ asset('images/icon-it-services.png') }}" alt="image" height="246"
                                    width="100%" />
                            </a>
                            <a class="btn btn-white" href="#">กำลังพัฒนา</a>
                        </div>
                        <div class="item-details">
                            <h4><a href="#">NOVA IT</a></h4>
                            <p>ฝ่าย IT</p>
                        </div>
                    </div>

                    <!-- telesale -->
                    <div class="all-isotope-item col-lg-3 col-sm-6 telesale-menu">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="{{ asset('images/icon-it-services.png') }}" alt="image" height="246"
                                    width="100%" />
                            </a>
                            <a class="btn btn-white" href="http://172.18.4.4/nova/login/login.php">เข้าสู่เว็บไซต์</a>
                        </div>
                        <div class="item-details">
                            <h4>
                                <a href="http://172.18.4.4/nova/login/login.php">CRM</a>
                            </h4>
                            <p>ฝ่าย เทเลเซลล์</p>
                        </div>
                    </div>
                    <div class="all-isotope-item col-lg-3 col-sm-6 telesale-menu">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="{{ asset('images/icon-it-services.png') }}" alt="image" height="246"
                                    width="100%" />
                            </a>
                            <a class="btn btn-white"
                                href="http://172.18.4.25:8080/autenticazione.jsp">เข้าสู่เว็บไซต์</a>
                        </div>
                        <div class="item-details">
                            <h4>
                                <a href="http://172.18.4.25:8080/autenticazione.jsp">QM</a>
                            </h4>
                            <p>ฝ่าย เทเลเซลล์</p>
                        </div>
                    </div>
                    <div class="all-isotope-item col-lg-3 col-sm-6 telesale-menu">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="{{ asset('images/icon-it-services.png') }}" alt="image" height="246"
                                    width="100%" />
                            </a>
                            <a class="btn btn-white"
                                href="https://nova.protollcall.com:4433/customreport/login.php">เข้าสู่เว็บไซต์</a>
                        </div>
                        <div class="item-details">
                            <h4>
                                <a href="https://nova.protollcall.com:4433/customreport/login.php">REPORT</a>
                            </h4>
                            <p>ฝ่าย เทเลเซลล์</p>
                        </div>
                    </div>
                    <div class="all-isotope-item col-lg-3 col-sm-6 telesale-menu">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="{{ asset('images/icon-it-services.png') }}" alt="image" height="246"
                                    width="100%" />
                            </a>
                            <a class="btn btn-white"
                                href="http://172.16.30.197:8013/NOVA_ONLINE/complaint/html/complaint.php">เข้าสู่เว็บไซต์</a>
                        </div>
                        <div class="item-details">
                            <h4>
                                <a href="http://172.16.30.197:8013/NOVA_ONLINE/complaint/html/complaint.php">CLAIM</a>
                            </h4>
                            <p>ฝ่าย เทเลเซลล์</p>
                        </div>
                    </div>
                    <div class="all-isotope-item col-lg-3 col-sm-6 telesale-menu">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="{{ asset('images/icon-it-services.png') }}" alt="image" height="246"
                                    width="100%" />
                            </a>
                            <a class="btn btn-white" href="http://172.16.30.197:3316/login">เข้าสู่เว็บไซต์</a>
                        </div>
                        <div class="item-details">
                            <h4><a href="http://172.16.30.197:3316/login">NCS</a></h4>
                            <p>ฝ่าย เทเลเซลล์</p>
                        </div>
                    </div>
                    <div class="all-isotope-item col-lg-3 col-sm-6 telesale-menu">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="{{ asset('images/icon-it-services.png') }}" alt="image" height="246"
                                    width="100%" />
                            </a>
                            <a class="btn btn-white" href="http://172.16.30.197:3316/login">เข้าสู่เว็บไซต์</a>
                        </div>
                        <div class="item-details">
                            <h4><a href="http://172.16.30.197:3316/login">BIGDATA</a></h4>
                            <p>ฝ่าย เทเลเซลล์</p>
                        </div>
                    </div>

                    <!-- marketing -->
                    <div class="all-isotope-item col-lg-3 col-sm-6 marketing-menu">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="{{ asset('images/marketing5.png') }}" alt="image" height="246" width="100%" />
                            </a>
                            <a class="btn btn-white" href="https://nfs.novaorganic.co.th/">เข้าสู่เว็บไซต์</a>
                        </div>
                        <div class="item-details">
                            <h4>
                                <a href="https://nfs.novaorganic.co.th/">NSF หน้าบ้าน</a>
                            </h4>
                            <p>ฝ่าย การตลาด</p>
                        </div>
                    </div>

                    <!--
                    <div class="all-isotope-item col-lg-3 col-sm-6 cat-1 cat-3">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="images/icon-document.png" alt="image" height="246" width="100%">
                            </a>
                            <a class="btn btn-white" href="http://113.53.255.149:8181/document/public/frontend/home">เข้าสู่เว็บไซต์</a>
                        </div>
                        <div class="item-details">
                            <h4><a href="http://113.53.255.149:8181/document/public/frontend/home">NOVA DOCUMENT</a></h4>
                            <p>สำหรับดาวน์โหลดเอกสารต่าง ๆ</p>


                        </div>
                    </div> -->

                    <!-- IT SERVICE -->
                    <div class="all-isotope-item col-lg-3 col-sm-6 service-menu">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="{{ asset('images/icon-it-services2.png') }}" alt="image" height="246"
                                    width="100%" />
                            </a>
                            <a class="btn btn-white"
                                href="http://172.16.30.199:8012/MMS/ppp-cmms/loginpage.php">เข้าสู่เว็บไซต์</a>
                        </div>
                        <div class="item-details">
                            <h4>
                                <a href="http://172.16.30.199:8012/MMS/ppp-cmms/loginpage.php">NOVA IT SERVICE</a>
                            </h4>
                            <p>แจ้งซ่อมบำรุง</p>
                        </div>
                    </div>

                    <!-- store -->
                    <div class="all-isotope-item col-lg-3 col-sm-6 store-menu">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="{{ asset('images/icon-it-services.png') }}" alt="image" height="246"
                                    width="100%" />
                            </a>
                            <a class="btn btn-white" href="#">กำลังพัฒนา</a>
                        </div>
                        <div class="item-details">
                            <h4><a href="">NOVA STORE</a></h4>
                            <p>คลังสินค้า(อยู่ระหว่างพัฒนา)</p>
                        </div>
                    </div>

                    <!-- HR -->
                    <div class="all-isotope-item col-lg-3 col-sm-6 HR-menu">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="{{ asset('images/icon-it-services.png') }}" alt="image" height="246" width="100%" />
                            </a>
                            <a class="btn btn-white" href="http://10.0.0.111/LoginERS/Login.aspx">เข้าสู่เว็บไซต์</a>
                        </div>
                        <div class="item-details">
                            <h4>
                                <a href="http://10.0.0.111/LoginERS/Login.aspx">NOVA HR</a>
                            </h4>
                            <p>ฝ่ายทรัพย์พยากรบุคคล</p>
                        </div>
                    </div>
                    <!-- <div class="all-isotope-item col-lg-3 col-sm-6 cat-1">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="images/ot-satin.png" alt="image" height="246" width="100%">
                            </a>
                            <a class="btn btn-white" href="https://ot-satin.pasaya.com">เข้าสู่เว็บไซต์</a>
                        </div>
                        <div class="item-details">
                            <h4><a href="https://ot-satin.pasaya.com">NOVA OT Satin</a></h4>
                            <p>OT satin</p>

                        </div>
                    </div> -->
                    <!-- <div class="all-isotope-item col-lg-3 col-sm-6 cat-3 cat-2">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="asset/img/item/9.png" alt="image">
                            </a>
                            <a class="btn btn-white" href="#">Live Preview</a>
                        </div>
                        <div class="item-details">
                            <h4><a href="#">Project Collaboration</a></h4>
                            <p>Photography Word Press Theme</p>


                        </div>
                    </div>
                    <div class="all-isotope-item col-lg-3 col-sm-6 cat-3 cat-1">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="asset/img/item/10.png" alt="image">
                            </a>
                            <a class="btn btn-white" href="#">Live Preview</a>
                        </div>
                        <div class="item-details">
                            <h4><a href="#">Voice Landing Page</a></h4>
                            <p>Photography Word Press Theme</p>

                            </span>

                        </div>
                    </div>
                    <div class="all-isotope-item col-lg-3 col-sm-6 cat-2 cat-1">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="asset/img/item/11.png" alt="image">
                            </a>
                            <a class="btn btn-white" href="#">Live Preview</a>
                        </div>
                        <div class="item-details">
                            <h4><a href="#">Clean Dashboard</a></h4>
                            <p>Photography Word Press Theme</p>


                        </div>
                    </div>
                    <div class="all-isotope-item col-lg-3 col-sm-6 cat-3 cat-2">
                        <div class="thumb">
                            <a class="gallery-fancybox" href="#">
                                <img src="asset/img/item/12.png" alt="image">
                            </a>
                            <a class="btn btn-white" href="#">Live Preview</a>
                        </div>
                        <div class="item-details">
                            <h4><a href="#">Website Redesign</a></h4>
                            <p>Photography Word Press Theme</p>


                        </div>
                    </div> -->
                </div>
            </div>
            <!-- <div class="row">
                <div class="col-lg-12 text-center">
                    <ul class="pagination pagination-2">
                        <li class="page-item"><a class="page-link" href="#"><i class="la la-angle-left"></i></a></li>
                        <li class="page-item active"><a class="page-link" href="#">01</a></li>
                        <li class="page-item"><a class="page-link" href="#">02</a></li>
                        <li class="page-item"><a class="page-link" href="#">03</a></li>
                        <li class="page-item"><a class="page-link" href="#"><i class="la la-angle-right"></i></a></li>
                    </ul>
                </div>
            </div> -->
        </div>
    </section>
    <!-- all-item area end -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- all plugins here -->
    <script src="{{ asset('js/vendor.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
    <script src="https://unpkg.com/imagesloaded@4/imagesloaded.pkgd.min.js"></script>

    <!-- main js  -->
    <script src="{{ asset('js/main.js') }}"></script>
    {{-- <script src="{{ asset('js/login.js') }}"></script> --}}
    <!-- footer area start -->
    <footer class="footer-area pd-top-10">
        <div class="container">
            <div class="copyright-area">
                <div class="row">
                    <div class="col-lg-6 align-self-center">
                        <p>©2025 CopyRight NOVA. All rights reserved.</p>
                    </div>
                    <!-- <div class="col-lg-6 text-lg-right text-center">
                        <ul>
                            <li>
                                <a href="#">Home</a>
                            </li>
                            <li>
                                <a href="#">About</a>
                            </li>
                            <li>
                                <a href="#">Blog</a>
                            </li>
                            <li>
                                <a href="#">Contact</a>
                            </li>
                        </ul>
                    </div> -->
                </div>
            </div>
        </div>
    </footer>
    <!-- footer area end -->

    <!-- back to top area start -->
    <div class="back-to-top">
        <span class="back-top"><i class="fa fa-angle-up"></i></span>
    </div>
    <!-- back to top area end -->
</body>

</html>
