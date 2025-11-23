<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'Home';
include 'includes/header.php';
?>

<section id="slider" data-aos="fade-up">
    <div class="container-fluid padding-side">
        <div class="d-flex rounded-5"
            style="background-image: url(assets/images/hotel/slider-image.jpg); background-size: cover; background-repeat: no-repeat; height: 85vh; background-position: center;">
            <div class="row align-items-center m-auto pt-5 px-4 px-lg-0">
                <div class="text-start col-md-6 col-lg-5 col-xl-6 offset-lg-1">
                    <h2 class="display-1 fw-normal text-white"><?php echo SITE_NAME; ?> - Your Gateway to Serenity</h2>
                    <a href="rooms.php" class="btn btn-arrow btn-primary mt-3">
                        <span>Explore rooms <svg width="18" height="18">
                            <use xlink:href="#arrow-right"></use>
                        </svg></span>
                    </a>
                </div>
                <div class="col-md-6 col-lg-5 col-xl-4 mt-5 mt-md-0">
                    <form id="bookingForm" class="form-group flex-wrap bg-white p-5 rounded-4 ms-md-5" method="GET" action="rooms.php">
                        <h3 class="display-5">Check availability</h3>
                        <div class="col-lg-12 my-4">
                            <label class="form-label text-uppercase">Check-In</label>
                            <input type="date" name="check_in" class="form-control text-black-50 ps-3" 
                                   value="<?php echo date('Y-m-d'); ?>" 
                                   min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-lg-12 my-4">
                            <label class="form-label text-uppercase">Check-Out</label>
                            <input type="date" name="check_out" class="form-control text-black-50 ps-3" 
                                   value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" 
                                   min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                        </div>
                        <div class="col-lg-12 my-4">
                            <label class="form-label text-uppercase">Guests</label>
                            <input type="number" name="guests" value="1" min="1" max="10" class="form-control text-black-50 ps-3" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-arrow btn-primary mt-3">
                                <span>Check availability<svg width="18" height="18">
                                    <use xlink:href="#arrow-right"></use>
                                </svg></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about-us" class="padding-large">
    <div class="container-fluid padding-side" data-aos="fade-up">
        <h3 class="display-3 text-center fw-normal col-lg-4 offset-lg-4"><?php echo SITE_NAME; ?>: Your Gateway to Serenity</h3>
        <div class="row align-items-start mt-3 mt-lg-5">
            <div class="col-lg-6">
                <div class="p-5">
                    <p>Welcome to <?php echo SITE_NAME; ?>, where comfort meets tranquility. Nestled in the heart of Ksamil, our hotel offers a peaceful retreat for both business and leisure travelers. With modern amenities, and a warm, inviting atmosphere, we strive to make your stay with us unforgettable.</p>
                    <a href="about.php" class="btn btn-arrow btn-primary mt-3">
                        <span>Read About Us <svg width="18" height="18">
                            <use xlink:href="#arrow-right"></use>
                        </svg></span>
                    </a>
                </div>
                <img src="assets/images/hotel/about-img1.jpg" alt="About <?php echo SITE_NAME; ?>" class="img-fluid rounded-4 mt-4" onerror="this.style.display='none';">
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0">
                <img src="assets/images/hotel/about-img2.jpg" alt="Hotel exterior" class="img-fluid rounded-4" onerror="this.style.display='none';">
                <img src="assets/images/hotel/about-img3.jpg" alt="Hotel interior" class="img-fluid rounded-4 mt-4" onerror="this.style.display='none';">
            </div>
        </div>
    </div>
</section>

<section id="info">
    <div class="container" data-aos="fade-up">
        <div class="row">
            <div class="col-md-3 text-center mb-4 mb-lg-0">
                <h3 class="display-1 fw-normal text-primary position-relative">25K <span
                    class="position-absolute top-50 end-50 translate-middle z-n1 ps-lg-4 pt-lg-4"><img
                        src="assets/images/hotel/pattern1.png" alt="pattern" class="img-fluid" onerror="this.style.display='none';"></span></h3>
                <p class="text-capitalize">Happy Customer</p>
            </div>
            <div class="col-md-3 text-center mb-4 mb-lg-0">
                <?php
                $room_count_query = "SELECT COUNT(*) as total FROM rooms WHERE is_available = 1";
                $room_stmt = $db->prepare($room_count_query);
                $room_stmt->execute();
                $room_count = $room_stmt->fetch(PDO::FETCH_ASSOC)['total'];
                ?>
                <h3 class="display-1 fw-normal text-primary position-relative"><?php echo $room_count; ?> <span
                    class="position-absolute top-50 translate-middle z-n1"><img src="assets/images/hotel/pattern1.png" alt="pattern"
                        class="img-fluid" onerror="this.style.display='none';"></span></h3>
                <p class="text-capitalize">Total Rooms</p>
            </div>
            <div class="col-md-3 text-center mb-4 mb-lg-0">
                <h3 class="display-1 fw-normal text-primary position-relative">25 <span
                    class="position-absolute top-100 pb-5 translate-middle z-n1"><img src="assets/images/hotel/pattern1.png" alt="pattern"
                        class="img-fluid" onerror="this.style.display='none';"></span></h3>
                <p class="text-capitalize">Award Wins</p>
            </div>
            <div class="col-md-3 text-center mb-4 mb-lg-0">
                <h3 class="display-1 fw-normal text-primary position-relative">200 <span
                    class="position-absolute top-50 end-50 pb-lg-4 pe-lg-2 translate-middle z-n1"><img
                        src="assets/images/hotel/pattern1.png" alt="pattern" class="img-fluid" onerror="this.style.display='none';"></span></h3>
                <p class="text-capitalize">Total Members</p>
            </div>
        </div>
    </div>
</section>

<section id="room" class="padding-medium">
    <div class="container-fluid padding-side" data-aos="fade-up">
        <div class="d-flex flex-wrap align-items-center justify-content-between">
            <div>
                <h3 class="display-3 fw-normal text-center">Explore our rooms</h3>
            </div>
            <a href="rooms.php" class="btn btn-arrow btn-primary mt-3">
                <span>Explore rooms<svg width="18" height="18">
                    <use xlink:href="#arrow-right"></use>
                </svg></span>
            </a>
        </div>

        <div class="swiper room-swiper mt-5">
            <div class="swiper-wrapper">
                <?php
                $rooms_query = "SELECT * FROM rooms WHERE is_available = 1 ORDER BY price_per_night LIMIT 3";
                $rooms_stmt = $db->prepare($rooms_query);
                $rooms_stmt->execute();
                
                while ($room = $rooms_stmt->fetch(PDO::FETCH_ASSOC)):
                    $photos = getRoomPhotos($room['id']);
                    $first_photo = !empty($photos) ? 'assets/images/rooms/uploads/' . $photos[0]['photo_filename'] : 'assets/images/rooms/default.jpg';
                ?>
                <div class="swiper-slide">
                    <div class="room-item position-relative bg-black rounded-4 overflow-hidden">
                        <img src="<?php echo $first_photo; ?>" alt="<?php echo getRoomTypeName($room['room_type']); ?>" 
                             class="post-image img-fluid rounded-4" onerror="this.src='assets/images/rooms/default.jpg';">
                        <div class="product-description position-absolute p-5 text-start">
                            <h4 class="display-6 fw-normal text-white"><?php echo getRoomTypeName($room['room_type']); ?></h4>
                            <p class="product-paragraph text-white"><?php echo substr($room['description'], 0, 100); ?>...</p>
                            <table>
                                <tbody>
                                    <tr class="text-white">
                                        <td class="pe-2">Price:</td>
                                        <td class="price">€<?php echo $room['price_per_night']; ?> /Per night</td>
                                    </tr>
                                    <tr class="text-white">
                                        <td class="pe-2">Capacity:</td>
                                        <td>Max <?php echo $room['max_guests']; ?> person<?php echo $room['max_guests'] > 1 ? 's' : ''; ?></td>
                                    </tr>
                                    <tr class="text-white">
                                        <td class="pe-2">Room Number:</td>
                                        <td><?php echo $room['room_number']; ?></td>
                                    </tr>
                                </tbody>
                            </table>
                            <a href="rooms.php?room_id=<?php echo $room['id']; ?>">
                                <p class="text-decoration-underline text-white m-0 mt-2">Browse Now</p>
                            </a>
                        </div>
                    </div>
                    <div class="room-content text-center mt-3">
                        <h4 class="display-6 fw-normal"><a href="rooms.php?room_id=<?php echo $room['id']; ?>"><?php echo getRoomTypeName($room['room_type']); ?></a></h4>
                        <p><span class="text-primary fs-4">€<?php echo $room['price_per_night']; ?></span>/night</p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <div class="swiper-pagination room-pagination position-relative mt-5"></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

