<?php 
include 'db.php'; 
session_start(); 

// If user is already logged in, redirect to dashboard
if(isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }
        
        .back-btn {
            position: absolute;
            top: 30px;
            left: 30px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            color: white;
            padding: 12px 20px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            z-index: 10;
        }
        
        .back-btn:hover {
            background: rgba(255,255,255,0.25);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .form-container {
            max-width: 450px; 
            width: 90%;
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(20px);
            padding: 50px 40px; 
            border-radius: 25px; 
            box-shadow: 0 25px 60px rgba(0,0,0,0.15), 0 0 0 1px rgba(255,255,255,0.2);
            position: relative;
            overflow: hidden;
        }
        
        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff2e63, #667eea, #ff6b6b);
            border-radius: 25px 25px 0 0;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .form-icon {
            font-size: 60px;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
        
        h2 {
            color: #1e293b;
            margin-bottom: 10px;
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #1e293b, #475569);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .form-subtitle {
            color: #64748b;
            font-size: 16px;
            font-weight: 400;
        }
        
        .form-group {
            position: relative;
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            color: #374151;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        input { 
            width: 100%; 
            padding: 16px 20px; 
            border: 2px solid #e2e8f0; 
            border-radius: 12px; 
            font-size: 16px;
            font-weight: 400;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
        }
        
        input:focus {
            border-color: #667eea;
            outline: none;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }
        
        input::placeholder {
            color: #9ca3af;
            font-weight: 400;
        }
        
        .submit-btn { 
            background: linear-gradient(135deg, #667eea, #764ba2); 
            color: white; 
            padding: 16px 24px; 
            border: none; 
            border-radius: 12px; 
            cursor: pointer; 
            width: 100%;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 10px;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s;
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }
        
        .form-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }
        
        .form-footer p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .login-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .login-link:hover {
            background: rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
        }
        
        .floating-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .floating-shapes::before,
        .floating-shapes::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(45deg, rgba(102,126,234,0.1), rgba(255,46,99,0.1));
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-shapes::before {
            width: 150px;
            height: 150px;
            top: 10%;
            left: 10%;
            animation-delay: -3s;
        }
        
        .floating-shapes::after {
            width: 100px;
            height: 100px;
            bottom: 20%;
            right: 15%;
            animation-delay: -1s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
        
        @media (max-width: 768px) {
            .form-container {
                margin: 20px;
                padding: 40px 30px;
            }
            
            .back-btn {
                top: 20px;
                left: 20px;
                padding: 10px 15px;
            }
            
            h2 {
                font-size: 28px;
            }
        }
        
        @media (max-width: 480px) {
            .form-container {
                padding: 30px 20px;
            }
            
            .form-icon {
                font-size: 50px;
            }
            
            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
<div class="floating-shapes"></div>
<a href="welcome.php" class="back-btn">
    <span>←</span>
    <span>Back</span>
</a>

<div class="form-container">
    <div class="form-header">
        <div class="form-icon">🚀</div>
        <h2>Create Your Account</h2>
        <p class="form-subtitle">Join FoodPanda VIP and start your premium food journey</p>
    </div>
    
    <form method="post">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Choose a unique username" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email address" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Create a strong password" required>
        </div>
        
        <button type="submit" name="signup" class="submit-btn">
            Create VIP Account
        </button>
    </form>
    
    <div class="form-footer">
        <p>Already have an account?</p>
        <a href="login.php" class="login-link">Sign in here</a>
    </div>
</div>
<?php
if(isset($_POST['signup'])){
    $u = $_POST['username'];
    $e = $_POST['email'];
    $p = md5($_POST['password']);
    
    // Check if email already exists
    $check_email = $conn->query("SELECT id FROM users WHERE email='$e'");
    if($check_email->num_rows > 0) {
        echo "<script>alert('Email already exists! Please use a different email.');</script>";
    } else {
        $result = $conn->query("INSERT INTO users(username,email,password) VALUES('$u','$e','$p')");
        if($result) {
            echo "<script>alert('Account created successfully! Please login now.'); window.location.href='login.php';</script>";
        } else {
            echo "<script>alert('Error creating account. Please try again.');</script>";
        }
    }
}
?>
</body>
</html>
