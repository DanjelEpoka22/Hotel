<?php
$page_title = 'Contact';
require_once 'config/config.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $subject = sanitizeInput($_POST['subject']);
    $message = sanitizeInput($_POST['message']);
    
    $errors = [];
    
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($subject)) $errors[] = "Subject is required";
    if (empty($message)) $errors[] = "Message is required";
    
    if (empty($errors)) {
        $success = "Thank you for your message! We will respond within 24 hours.";
        $_POST = [];
    } else {
        $error = implode('<br>', $errors);
    }
}

include 'includes/header.php';
?>

<style>
    .page-hero {
        height: 50vh;
        background: linear-gradient(rgba(44, 95, 124, 0.8), rgba(38, 70, 83, 0.7)), 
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
    
    .contact-section {
        padding: 6rem 0;
        background: #f8f9fa;
    }
    
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
    }
    
    .contact-item {
        display: flex;
        gap: 1.5rem;
        padding: 2rem;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s;
        margin-bottom: 1.5rem;
    }
    
    .contact-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    }
    
    .contact-icon {
        font-size: 2.5rem;
        color: #F4A261;
    }
    
    .contact-form-wrapper {
        background: white;
        padding: 3rem;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    
    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 1rem;
        transition: all 0.3s;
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
        transition: all 0.3s;
    }
    
    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 25px rgba(231, 111, 81, 0.5);
    }
    
    .social-link {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #2C5F7C, #F4A261);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .social-link:hover {
        transform: translateY(-5px) scale(1.1);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .faq-section {
        padding: 6rem 0;
        background: white;
    }
    
    .faq-item {
        padding: 2rem;
        background: #f8f9fa;
        border-radius: 15px;
        border-left: 4px solid #F4A261;
        transition: all 0.3s;
        margin-bottom: 1.5rem;
    }
    
    .faq-item:hover {
        transform: translateX(10px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .map-section {
        padding: 6rem 0;
        background: #f8f9fa;
    }
    
    .map-placeholder {
        background: linear-gradient(135deg, #2C5F7C, #264653);
        color: white;
        padding: 4rem;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    
    @media (max-width: 768px) {
        .contact-grid {
            grid-template-columns: 1fr;
        }
    }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(244, 162, 97, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 150px;
        }

        .btn {
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: white;
            box-shadow: 0 4px 15px rgba(244, 162, 97, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(231, 111, 81, 0.5);
        }

        /* FAQ Section */
        .faq-section {
            padding: 6rem 2rem;
            background: white;
        }

        .faq-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .faq-container h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 4rem;
        }

        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .faq-item {
            padding: 2rem;
            background: var(--light-color);
            border-radius: 15px;
            border-left: 4px solid var(--secondary-color);
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            transform: translateX(10px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .faq-item h3 {
            color: var(--primary-color);
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        .faq-item p {
            color: #666;
            line-height: 1.7;
        }

        /* Map Section */
        .map-section {
            padding: 6rem 2rem;
            background: var(--light-color);
        }

        .map-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .map-container h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 3rem;
        }

        .map-placeholder {
            background: linear-gradient(135deg, var(--primary-color), var(--dark-color));
            color: white;
            padding: 4rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .map-content h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .map-content > p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .map-directions {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            margin: 2rem 0;
        }

        .map-directions p {
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--dark-color), var(--primary-color));
            color: var(--white);
            padding: 4rem 2rem 2rem;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-section h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .footer-section p,
        .footer-section a {
            color: rgba(255,255,255,0.8);
            line-height: 1.8;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: var(--secondary-color);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .mobile-toggle {
                display: block;
            }

            .nav-menu {
                position: fixed;
                left: -100%;
                top: 80px;
                flex-direction: column;
                background: rgba(255,255,255,0.98);
                width: 100%;
                padding: 2rem;
                transition: left 0.3s;
            }

            .nav-menu.active {
                left: 0;
            }

            .page-hero h1 {
                font-size: 2.5rem;
            }

            .contact-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .faq-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

<!-- Page Hero -->
<section class="page-hero" data-aos="fade-up">
    <div>
        <h1 class="display-1 fw-normal">Contact Us</h1>
        <p class="fs-4">We're here to help - Send us a message</p>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
    <div class="container-fluid padding-side">
        <div class="contact-grid">
            <div data-aos="fade-right">
                <h2 class="display-5 fw-normal mb-3">Get in Touch</h2>
                <p class="text-muted mb-5">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h3 class="h5">Address</h3>
                        <p class="text-muted mb-0">Amantia Street, Neighborhood No. 2<br>Ksamil<br>Albania</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <h3 class="h5">Phone</h3>
                        <p class="text-muted mb-0">+355 69 123 4567</p>
                        <p class="text-muted mb-0">+355 69 987 6543</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h3 class="h5">Email</h3>
                        <p class="text-muted mb-0">info@villaadrian.com</p>
                        <p class="text-muted mb-0">booking@villaadrian.com</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h3 class="h5">Working Hours</h3>
                        <p class="text-muted mb-0">Reception: 24/7</p>
                        <p class="text-muted mb-0">Restaurant: 07:00 - 23:00</p>
                    </div>
                </div>
                
                <div class="bg-white p-4 rounded-4 mt-4">
                    <h3 class="h5 mb-3">Follow Us on Social Media</h3>
                    <div class="d-flex gap-3">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-tripadvisor"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-wrapper" data-aos="fade-left">
                <h2 class="display-5 fw-normal mb-4">Send a Message</h2>
                
                <?php if (isset($success)): ?>
                    <div class="alert alert-success mb-4">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger mb-4">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label"><i class="fas fa-user me-2"></i>Your Name *</label>
                            <input type="text" name="name" class="form-control" 
                                   value="<?php echo $_POST['name'] ?? ''; ?>" 
                                   placeholder="Enter your name" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label"><i class="fas fa-envelope me-2"></i>Your Email *</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo $_POST['email'] ?? ''; ?>" 
                                   placeholder="email@example.com" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-tag me-2"></i>Subject *</label>
                        <input type="text" name="subject" class="form-control" 
                               value="<?php echo $_POST['subject'] ?? ''; ?>" 
                               placeholder="How can we help you?" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label"><i class="fas fa-comment me-2"></i>Your Message *</label>
                        <textarea name="message" class="form-control" rows="5"
                                  placeholder="Write your message here..." 
                                  required><?php echo $_POST['message'] ?? ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-paper-plane me-2"></i>Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container-fluid padding-side">
        <h2 class="display-3 fw-normal text-center mb-5" data-aos="fade-up">Frequently Asked Questions</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="faq-item" data-aos="fade-up">
                    <h3 class="h5 mb-3"><i class="fas fa-question-circle me-2 text-primary"></i>What are check-in and check-out times?</h3>
                    <p class="text-muted mb-0">Check-in is from 14:00 and check-out until 11:00. Early check-in and late check-out may be available upon request.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="h5 mb-3"><i class="fas fa-question-circle me-2 text-primary"></i>Do you offer airport transfers?</h3>
                    <p class="text-muted mb-0">Yes, we can arrange transfers from Tirana International Airport or Corfu Airport. Please contact us in advance to arrange this service.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="h5 mb-3"><i class="fas fa-question-circle me-2 text-primary"></i>Is parking available?</h3>
                    <p class="text-muted mb-0">Yes, we offer free private parking for all our guests. The parking area is secure and monitored 24/7.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="faq-item" data-aos="fade-up">
                    <h3 class="h5 mb-3"><i class="fas fa-question-circle me-2 text-primary"></i>Do you have a restaurant?</h3>
                    <p class="text-muted mb-0">Yes, we have a restaurant in the hotel serving traditional Albanian and Mediterranean cuisine. We also have a rooftop bar with panoramic sea views.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="h5 mb-3"><i class="fas fa-question-circle me-2 text-primary"></i>Are pets allowed?</h3>
                    <p class="text-muted mb-0">We allow small pets in some rooms with prior arrangement. Additional fees may apply. Please contact us for more information.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="h5 mb-3"><i class="fas fa-question-circle me-2 text-primary"></i>What is the cancellation policy?</h3>
                    <p class="text-muted mb-0">You can cancel your reservation free of charge up to 15 days before the check-in date. After this date, cancellation fees may apply.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="container-fluid padding-side">
        <h2 class="display-3 fw-normal text-center mb-5" data-aos="fade-up">Find Us Easily</h2>
        <div class="map-placeholder" data-aos="zoom-in">
            <h3 class="display-6 mb-3"><i class="fas fa-map-marker-alt me-2"></i>Villa Adrian Location</h3>
            <p class="fs-5 mb-4">Amantia Street, Neighborhood No. 2, Ksamil</p>
            <div class="bg-white bg-opacity-10 p-4 rounded-4 mb-4">
                <p class="mb-2"><strong><i class="fas fa-car me-2"></i>From Saranda:</strong> 20 minutes by car (15 km)</p>
                <p class="mb-2"><strong><i class="fas fa-landmark me-2"></i>From Butrint:</strong> 10 minutes by car (7 km)</p>
                <p class="mb-0"><strong><i class="fas fa-plane me-2"></i>From Tirana Airport:</strong> 4 hours by car (280 km)</p>
            </div>
            <a href="https://www.google.com/maps/place/Hotel+Villa+ADRIAN/@39.7701282,19.9988181,17z/data=!3m1!4b1!4m9!3m8!1s0x135b6b79972e984d:0xa23260bdc6863095!5m2!4m1!1i2!8m2!3d39.7701282!4d20.001393!16s%2Fg%2F11jhx92rrc?entry=ttu&g_ep=EgoyMDI1MTExNy4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="btn btn-primary">
                <i class="fas fa-map me-2"></i>Open in Google Maps
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>