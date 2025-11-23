<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';
$current_page = basename($_SERVER['PHP_SELF']);
$is_user_page = (strpos($_SERVER['PHP_SELF'], '/user/') !== false);
$base_path = $is_user_page ? '../' : '';
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="<?php echo $base_path; ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $base_path; ?>assets/css/vendor.css">
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <link rel="stylesheet" type="text/css" href="<?php echo $base_path; ?>assets/css/mellow-style.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $base_path; ?>assets/css/main.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Upright:wght@300;400;500;600;700&family=Sora:wght@100..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php if ($is_user_page): ?>
    <style>
        body {
            background: #f8f9fa;
            padding-top: 120px;
        }
        .user-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        .dashboard-card, .dashboard-section {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #F4A261, #E76F51);
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(244, 162, 97, 0.4);
        }
    </style>
    <?php endif; ?>
</head>
<body>

<?php include __DIR__ . '/svg-icons.php'; ?>

<div class="preloader">
    <div class="loader"></div>
</div>

<header id="header">
    <nav class="header-top bg-secondary py-1">
        <div class="container-fluid padding-side">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <ul class="info d-flex flex-wrap list-unstyled m-0">
                    <li class="location text-capitalize d-flex align-items-center me-4" style="font-size: 14px;">
                        <svg class="color me-1" width="15" height="15">
                            <use xlink:href="#location"></use>
                        </svg>Amantia Street, Neighborhood No. 2, Ksamil
                    </li>
                    <li class="phone d-flex align-items-center me-4" style="font-size: 14px;">
                        <svg class="color me-1" width="15" height="15">
                            <use xlink:href="#phone"></use>
                        </svg>+355 69 123 4567
                    </li>
                    <li class="time d-flex align-items-center me-4" style="font-size: 14px;">
                        <svg class="color me-1" width="15" height="15">
                            <use xlink:href="#email"></use>
                        </svg>info@villaadrian.com
                    </li>
                </ul>
                <ul class="social-links d-flex flex-wrap list-unstyled m-0">
                    <li class="social">
                        <a href="#">
                            <svg class="social" width="16" height="16">
                                <use xlink:href="#facebook"></use>
                            </svg>
                        </a>
                    </li>
                    <li class="social ms-4">
                        <a href="#">
                            <svg class="social" width="16" height="16">
                                <use xlink:href="#instagram"></use>
                            </svg>
                        </a>
                    </li>
                    <li class="social ms-4">
                        <a href="#">
                            <svg class="social" width="16" height="16">
                                <use xlink:href="#youtube"></use>
                            </svg>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <nav id="primary-header" class="navbar navbar-expand-lg py-4">
        <div class="container-fluid padding-side">
            <div class="d-flex justify-content-between align-items-center w-100">
                <a class="navbar-brand" href="<?php echo $base_path; ?>index.php">
                    <img src="<?php echo $base_path; ?>assets/images/vila-main.png" class="logo img-fluid" alt="<?php echo SITE_NAME; ?>" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                    <span style="display:none; font-size: 1.5rem; font-weight: bold;"><?php echo SITE_NAME; ?></span>
                </a>
                <button class="navbar-toggler border-0 d-flex d-lg-none order-3 p-2 shadow-none" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#bdNavbar" aria-controls="bdNavbar" aria-expanded="false">
                    <svg class="navbar-icon" width="60" height="60">
                        <use xlink:href="#navbar-icon"></use>
                    </svg>
                </button>
                <div class="header-bottom offcanvas offcanvas-end" id="bdNavbar" aria-labelledby="bdNavbarOffcanvasLabel">
                    <div class="offcanvas-header px-4 pb-0">
                        <button type="button" class="btn-close btn-close-black mt-2" data-bs-dismiss="offcanvas"
                            aria-label="Close" data-bs-target="#bdNavbar"></button>
                    </div>
                    <div class="offcanvas-body align-items-center justify-content-center">
                        <div class="search d-block d-lg-none m-5">
                            <form class="position-relative">
                                <input type="text" class="form-control bg-secondary border-0 rounded-5 px-4 py-2"
                                    placeholder="Search...">
                                <a href="#" class="position-absolute top-50 end-0 translate-middle-y p-1 me-3">
                                    <svg class="" width="20" height="20">
                                        <use xlink:href="#search"></use>
                                    </svg>
                                </a>
                            </form>
                        </div>
                        <ul class="navbar-nav align-items-center mb-2 mb-lg-0">
                            <li class="nav-item px-3">
                                <a class="nav-link p-0 <?php echo ($current_page == 'index.php' && !$is_user_page) ? 'active' : ''; ?>" href="<?php echo $base_path; ?>index.php">Home</a>
                            </li>
                            <li class="nav-item px-3">
                                <a class="nav-link p-0 <?php echo $current_page == 'rooms.php' ? 'active' : ''; ?>" href="<?php echo $base_path; ?>rooms.php">Rooms</a>
                            </li>
                            <li class="nav-item px-3">
                                <a class="nav-link p-0 <?php echo $current_page == 'about.php' ? 'active' : ''; ?>" href="<?php echo $base_path; ?>about.php">About</a>
                            </li>
                            <li class="nav-item px-3">
                                <a class="nav-link p-0 <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>" href="<?php echo $base_path; ?>contact.php">Contact</a>
                            </li>
                            <?php if (isLoggedIn()): ?>
                                <?php if ($is_user_page): ?>
                                    <li class="nav-item px-3">
                                        <a class="nav-link p-0 <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="index.php">
                                            <i class="fas fa-th-large me-1"></i>Dashboard
                                        </a>
                                    </li>
                                    <li class="nav-item px-3">
                                        <a class="nav-link p-0 <?php echo $current_page == 'my_reservations.php' ? 'active' : ''; ?>" href="my_reservations.php">
                                            <i class="fas fa-calendar me-1"></i>Reservations
                                        </a>
                                    </li>
                                    <li class="nav-item px-3">
                                        <a class="nav-link p-0 <?php echo $current_page == 'profile.php' ? 'active' : ''; ?>" href="profile.php">
                                            <i class="fas fa-user me-1"></i>Profile
                                        </a>
                                    </li>
                                <?php else: ?>
                                    <li class="nav-item px-3">
                                        <a class="nav-link p-0" href="user/index.php">
                                            <i class="fas fa-th-large me-1"></i>Dashboard
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li class="nav-item px-3">
                                    <a class="nav-link p-0" href="<?php echo $base_path; ?>user/logout.php">Logout</a>
                                </li>
                            <?php else: ?>
                                <li class="nav-item px-3">
                                    <a class="nav-link p-0" href="<?php echo $base_path; ?>login.php">Login</a>
                                </li>
                                <li class="nav-item px-3">
                                    <a class="nav-link p-0 btn btn-primary rounded-5 px-3 py-2" href="<?php echo $base_path; ?>register.php">Register</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="search d-lg-block d-none">
                    <form class="position-relative">
                        <input type="text" class="form-control bg-secondary border-0 rounded-5 px-4 py-2" placeholder="Search...">
                        <a href="#" class="position-absolute top-50 end-0 translate-middle-y p-1 me-3">
                            <svg class="" width="20" height="20">
                                <use xlink:href="#search"></use>
                            </svg>
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </nav>
</header>



