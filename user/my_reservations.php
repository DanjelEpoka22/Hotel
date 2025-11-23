<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAuth();

$page_title = 'My Reservations';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
        .tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            background: white;
            padding: 1rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .tab-button {
            flex: 1;
            padding: 1rem 2rem;
            background: transparent;
            border: 2px solid transparent;
            border-radius: 12px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            color: #666;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .tab-button:hover {
            background: #f8f9fa;
            color: #2C5F7C;
        }

        .tab-button.active {
            background: linear-gradient(135deg, #F4A261, #E76F51);
            color: white;
            border-color: #F4A261;
            box-shadow: 0 4px 15px rgba(244, 162, 97, 0.3);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dashboard-card {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }

        .reservations-grid {
            display: grid;
            gap: 2rem;
        }

        .reservation-card {
            background: var(--light-color);
            border-radius: 15px;
            padding: 2rem;
            border-left: 5px solid var(--secondary-color);
            transition: all 0.3s ease;
        }

        .reservation-card:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .reservation-card.past {
            border-left-color: #95a5a6;
            opacity: 0.9;
        }

        .reservation-card.cancelled {
            border-left-color: var(--accent-color);
            opacity: 0.85;
        }

        .reservation-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .reservation-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--primary-color);
        }

        .reservation-status {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.5rem;
        }

        .status-badge {
            padding: 0.5rem 1.2rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-checked_in {
            background: #d4edda;
            color: #155724;
        }

        .status-checked_out {
            background: #e2e3e5;
            color: #383d41;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .room-number {
            color: #666;
            font-size: 0.9rem;
        }

        .reservation-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .detail-group p {
            margin: 0.75rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #555;
        }

        .detail-group strong {
            color: var(--primary-color);
            min-width: 120px;
        }

        .special-requests {
            background: white;
            padding: 1rem;
            border-radius: 10px;
            margin: 1rem 0;
            border-left: 3px solid var(--secondary-color);
        }

        .reservation-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 2px solid #e9ecef;
        }

        .btn-primary {
            background: linear-gradient(135deg, #F4A261, #E76F51);
            border: none;
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            color: white;
            font-weight: 600;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(244, 162, 97, 0.4);
        }

        .btn-secondary {
            background: white;
            color: #2C5F7C;
            border: 2px solid #2C5F7C;
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
        }

        .btn-secondary:hover {
            background: #2C5F7C;
            color: white;
        }

        .btn-danger {
            background: #E76F51;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
        }

        .btn-danger:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #ddd;
            color: #666;
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
        }

        .btn-outline:hover {
            border-color: #2C5F7C;
            color: #2C5F7C;
        }

        .no-reservations {
            text-align: center;
            padding: 4rem 2rem;
        }

        .no-reservations i {
            font-size: 5rem;
            color: #ddd;
            margin-bottom: 1.5rem;
        }

        .no-reservations h3 {
            font-size: 1.5rem;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .cancellation-note {
            color: var(--accent-color);
            font-size: 0.9rem;
            margin: 0.5rem 0;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: white;
            margin: 3% auto;
            padding: 3rem;
            border-radius: 25px;
            width: 90%;
            max-width: 700px;
            max-height: 85vh;
            overflow-y: auto;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: var(--accent-color);
        }

        @media (max-width: 768px) {
            .user-container {
                margin: 80px auto 1rem;
                padding: 0 1rem;
            }

            .tabs {
                flex-direction: column;
            }

            .reservation-details {
                grid-template-columns: 1fr;
            }

            .reservation-actions {
                flex-direction: column;
            }
        }
    </style>

<div class="user-container">
    <div class="text-center mb-5" data-aos="fade-down">
        <h1 class="display-3 fw-normal">My Reservations</h1>
        <p class="fs-5 text-muted">View and manage your reservations</p>
    </div>

    <div class="tabs" data-aos="fade-up">
        <button class="tab-button active" onclick="openTab(event, 'current')">
            <i class="fas fa-clock"></i> Current & Upcoming
        </button>
        <button class="tab-button" onclick="openTab(event, 'past')">
            <i class="fas fa-history"></i> Past
        </button>
        <button class="tab-button" onclick="openTab(event, 'cancelled')">
            <i class="fas fa-times-circle"></i> Cancelled
        </button>
    </div>

    <!-- Current & Upcoming -->
    <div id="current" class="tab-content active">
        <div class="dashboard-card" data-aos="fade-up">
            <h2 class="display-5 fw-normal mb-4"><i class="fas fa-calendar-check me-2"></i>Current & Upcoming Reservations</h2>
                <?php
                $query = "SELECT r.*, rm.room_number, rm.room_type, rm.price_per_night 
                         FROM reservations r 
                         JOIN rooms rm ON r.room_id = rm.id 
                         WHERE r.user_id = :user_id 
                         AND r.status IN ('pending', 'confirmed', 'checked_in')
                         AND r.check_out >= CURDATE()
                         ORDER BY r.check_in ASC";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':user_id', $_SESSION['user_id']);
                $stmt->execute();
                
                if ($stmt->rowCount() > 0):
                ?>
                <div class="reservations-grid">
                    <?php while ($reservation = $stmt->fetch(PDO::FETCH_ASSOC)): 
                        $can_cancel = canCancelReservation($reservation['check_in']);
                    ?>
                    <div class="reservation-card">
                        <div class="reservation-header">
                            <h3><?php echo getRoomTypeName($reservation['room_type']); ?></h3>
                            <div class="reservation-status">
                                <span class="status-badge status-<?php echo $reservation['status']; ?>">
                                    <?php echo ucfirst($reservation['status']); ?>
                                </span>
                                <span class="room-number">Dhomë <?php echo $reservation['room_number']; ?></span>
                            </div>
                        </div>
                        
                        <div class="reservation-details">
                            <div class="detail-group">
                                <p><strong><i class="fas fa-calendar-check"></i> Check-in:</strong> <?php echo formatDate($reservation['check_in']); ?></p>
                                <p><strong><i class="fas fa-calendar-times"></i> Check-out:</strong> <?php echo formatDate($reservation['check_out']); ?></p>
                                <p><strong><i class="fas fa-users"></i> Mysafirë:</strong> <?php echo $reservation['guests']; ?></p>
                            </div>
                            
                            <div class="detail-group">
                                <p><strong><i class="fas fa-euro-sign"></i> Çmimi Total:</strong> €<?php echo $reservation['total_price']; ?></p>
                                <p><strong><i class="fas fa-credit-card"></i> Pagesa:</strong> 
                                    <span class="status-badge status-<?php echo $reservation['payment_status']; ?>">
                                        <?php echo ucfirst($reservation['payment_status']); ?>
                                    </span>
                                </p>
                                <p><strong><i class="fas fa-globe"></i> Burimi:</strong> <?php echo ucfirst($reservation['source']); ?></p>
                            </div>
                        </div>
                        
                        <?php if ($reservation['special_requests']): ?>
                        <div class="special-requests">
                            <p><strong><i class="fas fa-comment"></i> Kërkesa të Veçanta:</strong> <?php echo $reservation['special_requests']; ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <div class="reservation-actions">
                            <?php 
                            $can_cancel = canCancelReservation($reservation['check_in']);
                            $show_cancellation = ($reservation['status'] === 'confirmed' || $reservation['status'] === 'pending');
                            
                            if ($show_cancellation && $can_cancel): ?>
                                <button class="btn btn-danger" 
                                        onclick="cancelReservation(<?php echo $reservation['id']; ?>)">
                                    <i class="fas fa-times-circle"></i> Anulo Rezervimin
                                </button>
                            <?php elseif ($show_cancellation && !$can_cancel): ?>
                                <p class="cancellation-note">
                                    <i class="fas fa-info-circle"></i> Anulimi nuk lejohet. Më pak se <?php echo CANCELLATION_DAYS; ?> ditë para check-in.
                                </p>
                            <?php endif; ?>
                            
                            <?php if ($reservation['payment_status'] === 'pending' && $reservation['payment_method'] === 'card'): ?>
                                <button class="btn btn-primary" 
                                        onclick="processPayment(<?php echo $reservation['id']; ?>)">
                                    <i class="fas fa-credit-card"></i> Paguaj Tani
                                </button>
                            <?php endif; ?>
                            
                            <button class="btn btn-secondary" 
                                    onclick="viewReservationDetails(<?php echo $reservation['id']; ?>)">
                                <i class="fas fa-eye"></i> Shiko Detajet
                            </button>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="no-reservations">
                    <i class="fas fa-calendar-times"></i>
                    <h3>Nuk keni rezervime aktuale</h3>
                    <p>Rezervoni një dhomë për pushimet tuaja</p>
                    <a href="book.php" class="btn btn-primary" style="margin-top: 1rem;">
                        <i class="fas fa-plus-circle"></i> Rezervo Dhomë
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

    <!-- Past Reservations -->
    <div id="past" class="tab-content">
        <div class="dashboard-card" data-aos="fade-up">
            <h2 class="display-5 fw-normal mb-4"><i class="fas fa-history me-2"></i>Past Reservations</h2>
                <?php
                $query = "SELECT r.*, rm.room_number, rm.room_type 
                         FROM reservations r 
                         JOIN rooms rm ON r.room_id = rm.id 
                         WHERE r.user_id = :user_id 
                         AND r.status = 'checked_out'
                         ORDER BY r.check_out DESC";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':user_id', $_SESSION['user_id']);
                $stmt->execute();
                
                if ($stmt->rowCount() > 0):
                ?>
                <div class="reservations-grid">
                    <?php while ($reservation = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="reservation-card past">
                        <div class="reservation-header">
                            <h3><?php echo getRoomTypeName($reservation['room_type']); ?></h3>
                            <div class="reservation-status">
                                <span class="status-badge status-checked_out">Përfunduar</span>
                                <span class="room-number">Dhomë <?php echo $reservation['room_number']; ?></span>
                            </div>
                        </div>
                        
                        <div class="reservation-details">
                            <div class="detail-group">
                                <p><strong><i class="fas fa-calendar"></i> Check-in:</strong> <?php echo formatDate($reservation['check_in']); ?></p>
                                <p><strong><i class="fas fa-calendar"></i> Check-out:</strong> <?php echo formatDate($reservation['check_out']); ?></p>
                            </div>
                            
                            <div class="detail-group">
                                <p><strong><i class="fas fa-euro-sign"></i> Totali Paguar:</strong> €<?php echo $reservation['total_price']; ?></p>
                                <p><strong><i class="fas fa-moon"></i> Kohëzgjatja:</strong> 
                                    <?php 
                                    $nights = floor((strtotime($reservation['check_out']) - strtotime($reservation['check_in'])) / 86400);
                                    echo $nights . ' net' . ($nights != 1 ? 'ë' : '');
                                    ?>
                                </p>
                            </div>
                        </div>
                        
                        <div class="reservation-actions">
                            <button class="btn btn-outline" onclick="bookAgain(<?php echo $reservation['room_id']; ?>)">
                                <i class="fas fa-redo"></i> Rezervo Përsëri
                            </button>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="no-reservations">
                    <i class="fas fa-inbox"></i>
                    <h3>Nuk keni rezervime të kaluara</h3>
                </div>
                <?php endif; ?>
            </div>
        </div>

    <!-- Cancelled -->
    <div id="cancelled" class="tab-content">
        <div class="dashboard-card" data-aos="fade-up">
            <h2 class="display-5 fw-normal mb-4"><i class="fas fa-times-circle me-2"></i>Cancelled Reservations</h2>
                <?php
                $query = "SELECT r.*, rm.room_number, rm.room_type 
                         FROM reservations r 
                         JOIN rooms rm ON r.room_id = rm.id 
                         WHERE r.user_id = :user_id 
                         AND r.status = 'cancelled'
                         ORDER BY r.created_at DESC";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':user_id', $_SESSION['user_id']);
                $stmt->execute();
                
                if ($stmt->rowCount() > 0):
                ?>
                <div class="reservations-grid">
                    <?php while ($reservation = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="reservation-card cancelled">
                        <div class="reservation-header">
                            <h3><?php echo getRoomTypeName($reservation['room_type']); ?></h3>
                            <div class="reservation-status">
                                <span class="status-badge status-cancelled">Anuluar</span>
                            </div>
                        </div>
                        
                        <div class="reservation-details">
                            <div class="detail-group">
                                <p><strong>Check-in Original:</strong> <?php echo formatDate($reservation['check_in']); ?></p>
                                <p><strong>Anuluar Më:</strong> <?php echo formatDate($reservation['updated_at']); ?></p>
                            </div>
                        </div>
                        
                        <div class="reservation-actions">
                            <button class="btn btn-outline" onclick="bookAgain(<?php echo $reservation['room_id']; ?>)">
                                <i class="fas fa-search"></i> Gjej Dhomë të Ngjashme
                            </button>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="no-reservations">
                    <i class="fas fa-check-circle"></i>
                    <h3>Nuk keni rezervime të anuluara</h3>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div id="reservationModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeReservationModal()">&times;</span>
            <div id="reservationDetails"></div>
        </div>
    </div>

    <!-- Reservation Modal -->
    <div id="reservationModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeReservationModal()">&times;</span>
            <div id="reservationDetails"></div>
        </div>
    </div>
</div>

<script>
    function openTab(event, tabName) {
        document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
        document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
        
        document.getElementById(tabName).classList.add('active');
        event.currentTarget.classList.add('active');
    }

    function cancelReservation(reservationId) {
        if (confirm('Are you sure you want to cancel this reservation?')) {
            fetch('../api/cancel_booking.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    reservation_id: reservationId,
                    user_id: <?php echo $_SESSION['user_id']; ?>
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Reservation cancelled successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + data.error);
                }
            });
        }
    }

    function processPayment(reservationId) {
        window.location.href = 'payment.php?id=' + reservationId;
    }

    function viewReservationDetails(reservationId) {
        fetch('../api/get_reservation_details.php?id=' + reservationId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('reservationDetails').innerHTML = data.html;
                    document.getElementById('reservationModal').style.display = 'block';
                }
            });
    }

    function closeReservationModal() {
        document.getElementById('reservationModal').style.display = 'none';
    }

    function bookAgain(roomId) {
        window.location.href = 'book.php?room_id=' + roomId;
    }
    
    window.onclick = function(event) {
        const modal = document.getElementById('reservationModal');
        if (event.target == modal) {
            closeReservationModal();
        }
    }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>