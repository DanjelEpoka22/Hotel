<?php
$page_title = 'About Us';
require_once 'config/config.php';
require_once 'includes/functions.php';

include 'includes/header.php';
?>

<style>
    .page-hero {
        height: 50vh;
        background: linear-gradient(rgba(44, 95, 124, 0.7), rgba(38, 70, 83, 0.6)), 
                    url('assets/images/slider-image.jpg');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        margin-top: 100px;
    }
    
    .about-section {
        padding: 6rem 0;
        background: #f8f9fa;
    }
    
    .about-image {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    }
    
    .about-image img {
        width: 100%;
        height: 500px;
        object-fit: cover;
        transition: transform 0.5s;
    }
    
    .about-image:hover img {
        transform: scale(1.1);
    }
    
    .feature-card {
        background: white;
        padding: 2.5rem;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s;
        border-top: 4px solid #F4A261;
        height: 100%;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    
    .feature-icon {
        font-size: 3.5rem;
        margin-bottom: 1.5rem;
    }
    
    .hotel-story {
        padding: 6rem 0;
        background: white;
    }
    
    .story-image {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    }
    
    .story-image img {
        width: 100%;
        height: 500px;
        object-fit: cover;
    }
    
    .story-feature {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 15px;
        border-left: 4px solid #F4A261;
        transition: all 0.3s;
        margin-bottom: 1.5rem;
    }
    
    .story-feature:hover {
        transform: translateX(10px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .activities-section {
        padding: 6rem 0;
        background: #f8f9fa;
    }
    
    .activity-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.4s;
    }
    
    .activity-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.2);
    }
    
    .activity-image {
        height: 250px;
        overflow: hidden;
        position: relative;
    }
    
    .activity-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }
    
    .activity-card:hover .activity-image img {
        transform: scale(1.15);
    }
    
    .testimonials-section {
        padding: 6rem 0;
        background: linear-gradient(135deg, #2C5F7C, #264653);
        color: white;
    }
    
    .testimonial-card {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        padding: 2.5rem;
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.2);
        transition: all 0.3s;
    }
    
    .testimonial-card:hover {
        transform: translateY(-10px);
        background: rgba(255,255,255,0.15);
    }
    
    .testimonial-text {
        margin-bottom: 2rem;
        position: relative;
    }
    
    .testimonial-text::before {
        content: '"';
        font-size: 4rem;
        position: absolute;
        top: -20px;
        left: -10px;
        opacity: 0.3;
    }
    
    .cta-section {
        padding: 6rem 0;
        background: white;
        text-align: center;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #F4A261, #E76F51);
        border: none;
        border-radius: 50px;
        padding: 1.2rem 3rem;
        color: white;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 25px rgba(231, 111, 81, 0.5);
    }
</style>

<!-- Page Hero -->
<section class="page-hero" data-aos="fade-up">
    <div>
        <h1 class="display-1 fw-normal">Discover Ksamil</h1>
        <p class="fs-4">The Pearl of the Albanian Riviera & Villa Adrian</p>
    </div>
</section>

<!-- About Ksamil Section -->
<section class="about-section">
    <div class="container-fluid padding-side">
        <div class="row g-5 align-items-center mb-5">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="display-3 fw-normal mb-4">Ksamil - Paradise of the Ionian Sea</h2>
                <p class="fs-5 text-muted mb-4">Ksamil is one of the most beautiful and sought-after tourist destinations in Albania, located in the heart of the Albanian Riviera. Known for its stunning beaches, crystal turquoise waters and picturesque islands, Ksamil offers a perfect blend of natural beauty and modern amenities.</p>
                <p class="fs-5 text-muted">With a Mediterranean climate and over 300 sunny days per year, Ksamil is the ideal destination for vacations in any season. The clean and warm water, white sand and spectacular views make this place one of the most unique places in the Mediterranean.</p>
            </div>
            
            <div class="col-lg-6" data-aos="fade-left">
                <div class="about-image">
                    <img src="assets/images/ksamil.jpg" alt="Ksamil Beach">
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="zoom-in">
                <div class="feature-card">
                    <div class="feature-icon">🏖️</div>
                    <h3 class="h4 mb-3">Clean Beaches</h3>
                    <p class="text-muted mb-0">Beaches with white sand and some of the cleanest waters in the Mediterranean, ideal for swimming and relaxation</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon">🏝️</div>
                    <h3 class="h4 mb-3">Ksamil Islands</h3>
                    <p class="text-muted mb-0">Four small islands just minutes from the shore, perfect for day trips and swimming</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon">🍽️</div>
                    <h3 class="h4 mb-3">Fresh Seafood</h3>
                    <p class="text-muted mb-0">Fresh seafood and traditional Albanian dishes in beachfront restaurants with stunning views</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
                <div class="feature-card">
                    <div class="feature-icon">🌅</div>
                    <h3 class="h4 mb-3">Magical Sunsets</h3>
                    <p class="text-muted mb-0">Spectacular views of the sunset over the Ionian Sea, an unforgettable experience</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Villa Adrian Story -->
<section class="hotel-story">
    <div class="container-fluid padding-side">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="story-image">
                    <img src="assets/images/logoo.jpeg" alt="Villa Adrian Hotel">
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-left">
                <h2 class="display-3 fw-normal mb-4">Welcome to Villa Adrian</h2>
                <p class="fs-5 text-muted mb-4">Villa Adrian is a luxury hotel located in the heart of Ksamil, offering stunning views of the Ionian Sea and direct access to some of the most beautiful beaches in Albania. Our hotel combines modern comfort with traditional Albanian hospitality to create an unforgettable experience for our guests.</p>
                
                <div class="story-feature">
                    <h4 class="h5 mb-2">🏆 Luxury Accommodation</h4>
                    <p class="text-muted mb-0">Spacious rooms and suites with sea views, modern amenities and comfortable furnishings for a perfect stay</p>
                </div>
                
                <div class="story-feature">
                    <h4 class="h5 mb-2">📍 Perfect Location</h4>
                    <p class="text-muted mb-0">Just steps away from the beach and walking distance from restaurants and local shops</p>
                </div>
                
                <div class="story-feature">
                    <h4 class="h5 mb-2">🍹 Rooftop Terrace</h4>
                    <p class="text-muted mb-0">Stunning panoramic views of Ksamil and the islands from our rooftop bar with unique atmosphere</p>
                </div>
                
                <div class="story-feature">
                    <h4 class="h5 mb-2">👨‍🍳 Authentic Cuisine</h4>
                    <p class="text-muted mb-0">Traditional Albanian and Mediterranean dishes prepared with fresh local ingredients</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Activities Section -->
<section class="activities-section">
    <div class="container-fluid padding-side">
        <h2 class="display-3 fw-normal text-center mb-5" data-aos="fade-up">Things to Do in Ksamil</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="flip-left">
                <div class="activity-card">
                    <div class="activity-image">
                        <img src="assets/images/ksamil/boat-tour.webp" alt="Boat Tour">
                    </div>
                    <div class="p-4">
                        <h3 class="h4 mb-3">Boat Tours</h3>
                        <p class="text-muted mb-0">Explore the Ksamil Islands and hidden coves with local boat tours. Discover secret beaches and crystal waters.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="100">
                <div class="activity-card">
                    <div class="activity-image">
                        <img src="assets/images/ksamil/butrint.jpg" alt="Butrint">
                    </div>
                    <div class="p-4">
                        <h3 class="h4 mb-3">Butrint National Park</h3>
                        <p class="text-muted mb-0">Visit the UNESCO World Heritage Site with ancient ruins just 10 minutes from Ksamil.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="200">
                <div class="activity-card">
                    <div class="activity-image">
                    <img src="assets/images/ksamil/diving.jpg" alt="Diving">
                    </div>
                    <div class="p-4">
                        <h3 class="h4 mb-3">Snorkeling</h3>
                        <p class="text-muted mb-0">Discover underwater caves and marine life in crystal clear waters with snorkeling excursions.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="300">
                <div class="activity-card">
                    <div class="activity-image">
                        <img src="assets/images/ksamil/saranda.webp" alt="Saranda">
                    </div>
                    <div class="p-4">
                        <h3 class="h4 mb-3">Saranda Excursion</h3>
                        <p class="text-muted mb-0">Visit the vibrant city of Saranda, just 20 minutes away, with shops, restaurants and nightlife.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section">
    <div class="container-fluid padding-side">
        <h2 class="display-3 fw-normal text-center mb-5" data-aos="fade-up">What Our Guests Say</h2>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        <p class="fs-5 fst-italic">Villa Adrian exceeded all our expectations. The view from our room was stunning and the staff did everything to make our stay perfect. We will definitely return!</p>
                    </div>
                    <div class="testimonial-author">
                        <strong class="fs-5" style="color: #F4A261;">Maria & Giovanni</strong>
                        <span class="opacity-75">🇮🇹 Italy</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        <p class="fs-5 fst-italic">The location is perfect - between the beach and the city. The rooms are modern and clean, and breakfast was delicious every morning. 5 star service!</p>
                    </div>
                    <div class="testimonial-author">
                        <strong class="fs-5" style="color: #F4A261;">Thomas Schmidt</strong>
                        <span class="opacity-75">🇩🇪 Germany</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        <p class="fs-5 fst-italic">We loved our stay at Villa Adrian! The rooftop terrace has the best sunset views in Ksamil. We will definitely be back next year!</p>
                    </div>
                    <div class="testimonial-author">
                        <strong class="fs-5" style="color: #F4A261;">Sarah Johnson</strong>
                        <span class="opacity-75">🇬🇧 United Kingdom</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container-fluid padding-side">
        <div class="text-center" data-aos="zoom-in">
            <h2 class="display-3 fw-normal mb-3">Experience Ksamil With Us</h2>
            <p class="fs-4 text-muted mb-4">Book your stay at Villa Adrian and discover the magic of the Albanian Riviera</p>
            <?php if (isLoggedIn()): ?>
                <a href="user/book.php" class="btn btn-primary">
                    <i class="fas fa-calendar-check me-2"></i>Book Your Stay
                </a>
            <?php else: ?>
                <a href="register.php" class="btn btn-primary">
                    <i class="fas fa-user-plus me-2"></i>Create Account to Book
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

