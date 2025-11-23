<?php
$page_title = 'Register';
require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_data = [
        'username' => sanitizeInput($_POST['username']),
        'email' => sanitizeInput($_POST['email']),
        'password' => $_POST['password'],
        'first_name' => sanitizeInput($_POST['first_name']),
        'last_name' => sanitizeInput($_POST['last_name']),
        'phone' => sanitizeInput($_POST['phone'])
    ];
    
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $error = "Passwords do not match";
    } else {
        if (register($user_data)) {
            if (login($user_data['username'], $user_data['password'])) {
                redirect('user/index.php');
            }
        } else {
            $error = "Registration failed. Username or email may already be taken.";
        }
    }
}

include 'includes/header.php';
?>

<style>
    body {
        background: #f8f9fa;
    }
    
    .auth-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 4rem 2rem;
    }
    
    .auth-box {
        background: white;
        border-radius: 20px;
        padding: 3rem;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }
    
    .auth-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .auth-logo {
        font-size: 3rem;
        color: #F4A261;
        margin-bottom: 1rem;
    }
    
    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 1rem 1rem 1rem 3rem;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        border-color: #F4A261;
        box-shadow: 0 0 0 4px rgba(244, 162, 97, 0.1);
    }
    
    .input-group {
        position: relative;
    }
    
    .input-group i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        z-index: 2;
    }
    
    .password-toggle {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #999;
        cursor: pointer;
        z-index: 2;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #F4A261, #E76F51);
        border: none;
        border-radius: 50px;
        padding: 1rem 2rem;
        color: white;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(244, 162, 97, 0.4);
    }
    
    .alert {
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        background: #fee;
        color: #c33;
        border: 1px solid #fcc;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .auth-links {
        text-align: center;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #e0e0e0;
    }
    
    .auth-links a {
        color: #F4A261;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .auth-links a:hover {
        color: #E76F51;
    }
</style>

<div class="auth-container" data-aos="fade-up">
    <div class="auth-box">
        <div class="auth-header">
            <div class="auth-logo">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1 class="display-5 fw-normal">Create Account</h1>
            <p class="text-muted">Join us for an amazing experience</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" id="registerForm">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" 
                               name="first_name" 
                               class="form-control" 
                               placeholder="First Name"
                               required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" 
                               name="last_name" 
                               class="form-control" 
                               placeholder="Last Name"
                               required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="input-group">
                    <i class="fas fa-at"></i>
                    <input type="text" 
                           name="username" 
                           class="form-control" 
                           placeholder="Username"
                           required>
                </div>
            </div>

            <div class="mb-3">
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" 
                           name="email" 
                           class="form-control" 
                           placeholder="Email"
                           required>
                </div>
            </div>

            <div class="mb-3">
                <div class="input-group">
                    <i class="fas fa-phone"></i>
                    <input type="tel" 
                           name="phone" 
                           class="form-control" 
                           placeholder="Phone (Optional)">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-control" 
                               placeholder="Password"
                               required>
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <i class="fas fa-eye" id="password-icon"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" 
                               id="confirm_password" 
                               name="confirm_password" 
                               class="form-control" 
                               placeholder="Confirm Password"
                               required>
                        <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">
                            <i class="fas fa-eye" id="confirm_password-icon"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i>
                Create Account
            </button>
        </form>

        <div class="auth-links">
            <p>Already have an account? <a href="login.php">Sign in here</a></p>
            <p class="mt-2">
                <a href="index.php">
                    <i class="fas fa-arrow-left me-1"></i> Back to Home
                </a>
            </p>
        </div>
    </div>
</div>

<script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById(fieldId + '-icon');
        
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Passwords do not match!');
            return false;
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
