<?php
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
    <title>Welcome to FoodPanda</title>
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
            overflow-x: hidden;
        }
        
        .welcome-container {
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 60px 50px;
            border-radius: 30px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.15), 0 0 0 1px rgba(255,255,255,0.2);
            max-width: 600px;
            width: 90%;
            position: relative;
            overflow: hidden;
        }
        
        .welcome-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,46,99,0.1), rgba(102,126,234,0.1));
            z-index: -1;
        }
        
        .logo-section {
            margin-bottom: 30px;
            position: relative;
        }
        
        .logo {
            font-size: 80px;
            margin-bottom: 10px;
            animation: float 3s ease-in-out infinite;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .brand-name {
            font-size: 36px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff2e63, #667eea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }
        
        .tagline {
            color: #64748b;
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        
        .buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 50px;
        }
        
        .btn {
            padding: 16px 32px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            min-width: 160px;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ff2e63, #ff6b6b);
            color: white;
            box-shadow: 0 8px 25px rgba(255, 46, 99, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 35px rgba(255, 46, 99, 0.4);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.9);
            color: #667eea;
            border: 2px solid rgba(102, 126, 234, 0.2);
            backdrop-filter: blur(10px);
        }
        
        .btn-secondary:hover {
            background: #667eea;
            color: white;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }
        
        .feature {
            padding: 25px 20px;
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .feature:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.8);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            font-size: 32px;
            margin-bottom: 15px;
            display: block;
        }
        
        .feature-title {
            font-size: 16px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }
        
        .feature-text {
            font-size: 14px;
            color: #64748b;
            font-weight: 400;
            line-height: 1.4;
        }
        
        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .floating-elements::before,
        .floating-elements::after {
            content: '';
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(45deg, rgba(255,46,99,0.1), rgba(102,126,234,0.1));
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-elements::before {
            top: 20%;
            left: 10%;
            animation-delay: -3s;
        }
        
        .floating-elements::after {
            bottom: 20%;
            right: 10%;
            animation-delay: -1s;
        }
        
        @media (max-width: 768px) {
            .welcome-container {
                padding: 40px 30px;
                margin: 20px;
            }
            
            .brand-name {
                font-size: 28px;
            }
            
            .tagline {
                font-size: 16px;
            }
            
            .buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 280px;
            }
            
            .features {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
        
        @media (max-width: 480px) {
            .logo {
                font-size: 60px;
            }
            
            .welcome-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <div class="floating-elements"></div>
        
        <div class="logo-section">
            <div class="logo">🍔</div>
            <h1 class="brand-name">FoodPanda VIP</h1>
            <p class="tagline">
                Premium food delivery experience with the finest restaurants<br>
                Fast • Fresh • Fabulous
            </p>
        </div>
        
        <div class="buttons">
            <a href="signup.php" class="btn btn-primary">
                <span>🚀</span>
                <span>Get Started</span>
            </a>
            <a href="login.php" class="btn btn-secondary">
                <span>🔐</span>
                <span>Sign In</span>
            </a>
        </div>
        
        <div class="features">
            <div class="feature">
                <div class="feature-icon">⚡</div>
                <div class="feature-title">Lightning Fast</div>
                <div class="feature-text">30 min delivery guarantee</div>
            </div>
            <div class="feature">
                <div class="feature-icon">🍕</div>
                <div class="feature-title">Premium Quality</div>
                <div class="feature-text">5-star rated restaurants</div>
            </div>
            <div class="feature">
                <div class="feature-icon">💳</div>
                <div class="feature-title">Secure Payment</div>
                <div class="feature-text">Multiple payment options</div>
            </div>
        </div>
    </div>
</body>
</html>
