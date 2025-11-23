<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'Rooms';
include 'includes/header.php';

// Get filter parameters
$check_in = $_GET['check_in'] ?? date('Y-m-d');
$check_out = $_GET['check_out'] ?? date('Y-m-d', strtotime('+1 day'));
$guests = $_GET['guests'] ?? 1;
$room_type = $_GET['room_type'] ?? '';
$max_price = $_GET['max_price'] ?? '';
?>

<section id="room" class="padding-medium" style="margin-top: 100px;">
    <div class="container-fluid padding-side" data-aos="fade-up">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-5">
            <div>
                <h3 class="display-3 fw-normal text-center">Explore our rooms</h3>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="bg-white p-4 rounded-4 mb-5 shadow-sm">
            <form method="GET" action="rooms.php" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label text-uppercase">Check-In</label>
                    <input type="date" name="check_in" class="form-control" 
                           value="<?php echo htmlspecialchars($check_in); ?>" 
                           min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-uppercase">Check-Out</label>
                    <input type="date" name="check_out" class="form-control" 
                           value="<?php echo htmlspecialchars($check_out); ?>" 
                           min="<?php echo date('Y-m-d', strtotime($check_in . ' +1 day')); ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-uppercase">Guests</label>
                    <input type="number" name="guests" class="form-control" 
                           value="<?php echo htmlspecialchars($guests); ?>" min="1" max="10" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-uppercase">Max Price</label>
                    <input type="number" name="max_price" class="form-control" 
                           value="<?php echo htmlspecialchars($max_price); ?>" placeholder="Any">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </form>
        </div>

        <!-- Rooms Grid -->
        <div class="row">
            <?php
            // Build query with filters
            $query = "SELECT * FROM rooms WHERE is_available = 1";
            $params = [];
            
            if ($guests) {
                $query .= " AND max_guests >= :guests";
                $params['guests'] = $guests;
            }
            
            if ($max_price) {
                $query .= " AND price_per_night <= :max_price";
                $params['max_price'] = $max_price;
            }
            
            if ($room_type) {
                $query .= " AND room_type = :room_type";
                $params['room_type'] = $room_type;
            }
            
            $query .= " ORDER BY price_per_night";
            
            $stmt = $db->prepare($query);
            $stmt->execute($params);
            
            $room_count = 0;
            while ($room = $stmt->fetch(PDO::FETCH_ASSOC)):
                // Check availability for the selected dates
                $is_available = isDateAvailable($room['id'], $check_in, $check_out);
                if (!$is_available) continue;
                
                $photos = getRoomPhotos($room['id']);
                $first_photo = !empty($photos) ? 'assets/images/rooms/uploads/' . $photos[0]['photo_filename'] : 'assets/images/rooms/default.jpg';
                $room_count++;
            ?>
            <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="<?php echo ($room_count % 3) * 100; ?>">
                <div class="room-item position-relative bg-black rounded-4 overflow-hidden h-100">
                    <img src="<?php echo $first_photo; ?>" 
                         alt="<?php echo getRoomTypeName($room['room_type']); ?>" 
                         class="post-image img-fluid rounded-4 w-100" 
                         style="height: 300px; object-fit: cover;"
                         onerror="this.src='assets/images/rooms/default.jpg';">
                    
                    <div class="product-description position-absolute p-4 text-start w-100" style="bottom: 0; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);">
                        <h4 class="display-6 fw-normal text-white mb-2"><?php echo getRoomTypeName($room['room_type']); ?></h4>
                        <p class="product-paragraph text-white mb-3" style="font-size: 0.9rem;">
                            <?php echo substr($room['description'], 0, 80); ?>...
                        </p>
                        <table class="text-white mb-3" style="font-size: 0.85rem;">
                            <tbody>
                                <tr>
                                    <td class="pe-3">Price:</td>
                                    <td class="price fw-bold">€<?php echo $room['price_per_night']; ?> /night</td>
                                </tr>
                                <tr>
                                    <td class="pe-3">Capacity:</td>
                                    <td>Max <?php echo $room['max_guests']; ?> person<?php echo $room['max_guests'] > 1 ? 's' : ''; ?></td>
                                </tr>
                                <tr>
                                    <td class="pe-3">Room:</td>
                                    <td>#<?php echo $room['room_number']; ?></td>
                                </tr>
                            </tbody>
                        </table>
                        <?php if (isLoggedIn()): ?>
                            <a href="user/book.php?room_id=<?php echo $room['id']; ?>&check_in=<?php echo urlencode($check_in); ?>&check_out=<?php echo urlencode($check_out); ?>&guests=<?php echo $guests; ?>" 
                               class="btn btn-primary btn-sm rounded-5">
                                Book Now
                            </a>
                        <?php else: ?>
                            <a href="register.php?redirect=book&room_id=<?php echo $room['id']; ?>" 
                               class="btn btn-primary btn-sm rounded-5">
                                Book Now
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="room-content text-center mt-3">
                    <h4 class="display-6 fw-normal">
                        <a href="rooms.php?room_id=<?php echo $room['id']; ?>" class="text-decoration-none">
                            <?php echo getRoomTypeName($room['room_type']); ?>
                        </a>
                    </h4>
                    <p><span class="text-primary fs-4">€<?php echo $room['price_per_night']; ?></span>/night</p>
                </div>
            </div>
            <?php 
            endwhile; 
            
            if ($room_count == 0):
            ?>
            <div class="col-12 text-center py-5">
                <h4 class="display-6">No rooms available for your selected criteria</h4>
                <p class="text-muted">Please try different dates or filters.</p>
                <a href="rooms.php" class="btn btn-primary mt-3">View All Rooms</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>



