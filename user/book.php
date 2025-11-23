<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAuth();

$page_title = 'Book Room';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
        .user-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .dashboard-section {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }

        .booking-form {
            max-width: 900px;
            margin: 0 auto;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #F4A261;
            box-shadow: 0 0 0 4px rgba(244, 162, 97, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #F4A261, #E76F51);
            border: none;
            border-radius: 50px;
            padding: 1rem 2.5rem;
            color: white;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(231, 111, 81, 0.5);
        }

        .btn-secondary {
            background: white;
            color: #2C5F7C;
            border: 2px solid #2C5F7C;
            border-radius: 50px;
            padding: 0.75rem 2rem;
        }

        .btn-secondary:hover {
            background: #2C5F7C;
            color: white;
        }

        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .room-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
        }

        .room-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .form-label {
            font-weight: 600;
            color: #2C5F7C;
            margin-bottom: 0.5rem;
        }
        
        .form-label i {
            color: #F4A261;
            margin-right: 0.5rem;
        }

        .room-slider {
            position: relative;
            height: 300px;
            overflow: hidden;
            background: #f0f0f0;
        }

        .slide {
            display: none;
            height: 100%;
        }

        .slide.active {
            display: block;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .room-card:hover .slide img {
            transform: scale(1.1);
        }

        .room-price-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--secondary-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            z-index: 10;
        }

        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.9);
            color: var(--primary-color);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.2rem;
            transition: all 0.3s;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
        }

        .room-card:hover .slider-btn {
            opacity: 1;
        }

        .slider-btn:hover {
            background: var(--secondary-color);
            color: white;
        }

        .slider-btn.prev { left: 15px; }
        .slider-btn.next { right: 15px; }

        .slider-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 10;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: all 0.3s;
        }

        .dot.active,
        .dot:hover {
            background: var(--secondary-color);
            transform: scale(1.2);
        }

        .room-info {
            padding: 2rem;
        }

        .room-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .room-number {
            color: #999;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .room-features {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
            color: #666;
        }

        .feature i {
            color: var(--secondary-color);
        }

        .room-description {
            color: #666;
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }

        .room-amenities {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .amenity-tag {
            background: linear-gradient(135deg, #f0f4f8, #e0e7ef);
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            color: var(--primary-color);
            border: 1px solid rgba(44, 95, 124, 0.1);
        }

        .room-actions {
            display: flex;
            gap: 1rem;
        }

        .no-rooms {
            text-align: center;
            padding: 4rem 2rem;
            color: #999;
        }

        .no-rooms i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 1rem;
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
            animation: fadeIn 0.3s;
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 3rem;
            border-radius: 25px;
            width: 90%;
            max-width: 700px;
            animation: slideUp 0.4s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s;
        }

        .close:hover {
            color: var(--accent-color);
        }

        .booking-summary {
            background: var(--light-color);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            border-left: 4px solid var(--secondary-color);
        }

        .payment-options {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .payment-options label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            background: var(--light-color);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .payment-options label:hover {
            background: #e9ecef;
        }

        .payment-options input[type="radio"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            .user-container {
                margin: 80px auto 1rem;
                padding: 0 1rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .rooms-grid {
                grid-template-columns: 1fr;
            }

            .room-actions {
                flex-direction: column;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>

<div class="user-container">
    <div class="text-center mb-5" data-aos="fade-down">
        <h1 class="display-3 fw-normal">Book Your Stay</h1>
        <p class="fs-5 text-muted">Find the perfect room for your vacation in Ksamil</p>
    </div>

    <div class="dashboard-card" data-aos="fade-up">
        <form id="availabilityForm" class="booking-form">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fas fa-calendar-check"></i> Check-in Date</label>
                    <input type="date" id="check_in" name="check_in" class="form-control" required 
                           min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fas fa-calendar-times"></i> Check-out Date</label>
                    <input type="date" id="check_out" name="check_out" class="form-control" required 
                           min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                </div>
            </div>
            
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fas fa-users"></i> Number of Guests</label>
                    <select id="guests" name="guests" class="form-control" required>
                        <option value="1">1 Guest</option>
                        <option value="2" selected>2 Guests</option>
                        <option value="3">3 Guests</option>
                        <option value="4">4 Guests</option>
                        <option value="5">5 Guests</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fas fa-door-open"></i> Room Type</label>
                    <select id="room_type" name="room_type" class="form-control">
                        <option value="">Any Room Type</option>
                        <option value="one_bedroom_apartment">One-Bedroom Apartment</option>
                        <option value="deluxe_double">Deluxe Double Room</option>
                        <option value="deluxe_triple">Deluxe Triple Room</option>
                        <option value="deluxe_quadruple">Deluxe Quadruple Room</option>
                        <option value="suite">Suite</option>
                        <option value="deluxe_studio">Deluxe Studio</option>
                        <option value="family_studio">Family Studio</option>
                    </select>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Check Availability
            </button>
        </form>
    </div>

    <div id="resultsSection" class="dashboard-card" style="display: none;" data-aos="fade-up">
        <h2 class="display-5 fw-normal mb-4">
            <i class="fas fa-bed me-2"></i>Available Rooms
        </h2>
        <div id="availableRooms" class="row g-4"></div>
    </div>

    <!-- Booking Modal -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 class="display-5 fw-normal mb-4">
                <i class="fas fa-check-circle me-2"></i>Complete Your Reservation
            </h2>
            <form id="bookingForm">
                <input type="hidden" id="selected_room_id" name="room_id">
                <input type="hidden" id="selected_check_in" name="check_in">
                <input type="hidden" id="selected_check_out" name="check_out">
                <input type="hidden" id="selected_guests" name="guests">
                
                <div class="booking-summary bg-light p-4 rounded-4 mb-4" id="bookingSummary"></div>
                
                <div class="mb-4">
                    <label class="form-label"><i class="fas fa-comment"></i> Special Requests</label>
                    <textarea id="special_requests" name="special_requests" class="form-control" rows="3" 
                              placeholder="Write any special requests or preferences..."></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="form-label"><i class="fas fa-credit-card"></i> Payment Method</label>
                    <div class="payment-options">
                        <label class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 mb-2">
                            <input type="radio" name="payment_method" value="card" required>
                            <span><i class="fas fa-credit-card"></i> Pay with Credit Card</span>
                        </label>
                        <label class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                            <input type="radio" name="payment_method" value="cash" checked>
                            <span><i class="fas fa-money-bill-wave"></i> Pay at Hotel</span>
                        </label>
                    </div>
                </div>
                
                <div class="d-flex gap-3">
                    <button type="button" class="btn btn-secondary flex-fill" onclick="closeBookingModal()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="fas fa-check"></i> Confirm Reservation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../assets/js/booking.js"></script>
<script>
    window.currentUserId = <?php echo $_SESSION['user_id']; ?>;
    
    document.addEventListener('DOMContentLoaded', function() {
        window.bookingManager = new BookingManager();
    });

    // Slider functions
    function moveSlide(btn, direction) {
        const slider = btn.closest('.room-slider');
        const slides = slider.querySelectorAll('.slide');
        const dots = slider.querySelectorAll('.dot');
        let currentIndex = Array.from(slides).findIndex(slide => slide.classList.contains('active'));
        
        slides[currentIndex].classList.remove('active');
        if (dots.length > 0) dots[currentIndex].classList.remove('active');
        
        currentIndex += direction;
        if (currentIndex < 0) currentIndex = slides.length - 1;
        if (currentIndex >= slides.length) currentIndex = 0;
        
        slides[currentIndex].classList.add('active');
        if (dots.length > 0) dots[currentIndex].classList.add('active');
    }

    function goToSlide(dot, index) {
        const slider = dot.closest('.room-slider');
        const slides = slider.querySelectorAll('.slide');
        const dots = slider.querySelectorAll('.dot');
        
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        
        slides[index].classList.add('active');
        dots[index].classList.add('active');
    }
    
    function closeBookingModal() {
        document.getElementById('bookingModal').style.display = 'none';
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('bookingModal');
        if (event.target == modal) {
            closeBookingModal();
        }
    }
    
    // Close button
    document.querySelector('.close')?.addEventListener('click', closeBookingModal);
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>