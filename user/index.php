<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAuth();

$page_title = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="user-container">
    <div class="text-center mb-5" data-aos="fade-down">
        <h1 class="display-3 fw-normal">Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</h1>
        <p class="fs-5 text-muted">Manage your reservations and profile</p>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mb-5">
        <div class="col-md-4" data-aos="zoom-in">
            <a href="book.php" class="text-decoration-none">
                <div class="dashboard-card text-center h-100">
                    <div class="mb-3" style="font-size: 4rem;">🏨</div>
                    <h3 class="display-6 fw-normal mb-3">Book Room</h3>
                    <p class="text-muted">Find available rooms and make a new reservation</p>
                </div>
            </a>
        </div>
        
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
            <a href="my_reservations.php" class="text-decoration-none">
                <div class="dashboard-card text-center h-100">
                    <div class="mb-3" style="font-size: 4rem;">📅</div>
                    <h3 class="display-6 fw-normal mb-3">My Reservations</h3>
                    <p class="text-muted">View and manage your current reservations</p>
                </div>
            </a>
        </div>
        
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
            <a href="profile.php" class="text-decoration-none">
                <div class="dashboard-card text-center h-100">
                    <div class="mb-3" style="font-size: 4rem;">👤</div>
                    <h3 class="display-6 fw-normal mb-3">My Profile</h3>
                    <p class="text-muted">Update your personal information</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Upcoming Reservations -->
    <div class="dashboard-card" data-aos="fade-up">
        <h2 class="display-5 fw-normal mb-4">
            <i class="fas fa-calendar-alt me-2"></i>Upcoming Reservations
        </h2>
        <?php
        $query = "SELECT r.*, rm.room_number, rm.room_type, rm.price_per_night 
                 FROM reservations r 
                 JOIN rooms rm ON r.room_id = rm.id 
                 WHERE r.user_id = :user_id 
                 AND r.status IN ('confirmed', 'checked_in')
                 AND r.check_in >= CURDATE()
                 ORDER BY r.check_in ASC 
                 LIMIT 3";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0):
        ?>
        <div class="row g-4">
            <?php while ($reservation = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title fw-bold"><?php echo getRoomTypeName($reservation['room_type']); ?></h5>
                            <span class="badge rounded-pill 
                                <?php 
                                echo $reservation['status'] == 'confirmed' ? 'bg-success' : 
                                    ($reservation['status'] == 'checked_in' ? 'bg-primary' : 'bg-secondary'); 
                                ?>">
                                <?php echo ucfirst($reservation['status']); ?>
                            </span>
                        </div>
                        <div class="mb-3">
                            <p class="mb-2"><i class="fas fa-door-open me-2 text-primary"></i><strong>Room:</strong> <?php echo $reservation['room_number']; ?></p>
                            <p class="mb-2"><i class="fas fa-calendar-check me-2 text-primary"></i><strong>Check-in:</strong> <?php echo formatDate($reservation['check_in']); ?></p>
                            <p class="mb-2"><i class="fas fa-calendar-times me-2 text-primary"></i><strong>Check-out:</strong> <?php echo formatDate($reservation['check_out']); ?></p>
                            <p class="mb-2"><i class="fas fa-users me-2 text-primary"></i><strong>Guests:</strong> <?php echo $reservation['guests']; ?></p>
                            <p class="mb-0"><i class="fas fa-euro-sign me-2 text-primary"></i><strong>Total:</strong> €<?php echo $reservation['total_price']; ?></p>
                        </div>
                        <?php 
                        $can_cancel = canCancelReservation($reservation['check_in']);
                        $show_cancellation = ($reservation['status'] === 'confirmed' || $reservation['status'] === 'pending');

                        if ($show_cancellation && $can_cancel): ?>
                        <div class="mt-3 pt-3 border-top">
                            <a href="../api/cancel_booking.php?id=<?php echo $reservation['id']; ?>" 
                            class="btn btn-sm btn-danger w-100"
                            onclick="return confirm('Are you sure you want to cancel this reservation?')">
                                <i class="fas fa-times-circle"></i> Cancel
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-calendar-times" style="font-size: 5rem; color: #ddd; margin-bottom: 1.5rem;"></i>
            <h3 class="display-6 mb-3">No upcoming reservations</h3>
            <p class="text-muted mb-4">Book a room for your vacation in Ksamil</p>
            <a href="book.php" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Book Now
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
