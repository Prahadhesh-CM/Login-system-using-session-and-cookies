<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Not logged in, redirect to login page
    header('Location: login.php');
    exit();
}

// Get session data
$username = $_SESSION['username'];
$email = $_SESSION['email'];
$login_time = isset($_SESSION['login_time']) ? $_SESSION['login_time'] : 'Unknown';
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Welcome <?php echo htmlspecialchars($username); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .dashboard-container {
            max-width: 900px;
            margin: 0 auto;
            padding-top: 40px;
        }
        
        .dashboard-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 48px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.5s ease-out;
            margin-bottom: 24px;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .welcome-section {
            flex: 1;
        }
        
        .welcome-section h1 {
            font-size: 32px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .welcome-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        .welcome-icon i {
            color: white;
            font-size: 24px;
        }
        
        .welcome-section p {
            color: #718096;
            font-size: 16px;
        }
        
        .logout-btn {
            padding: 12px 28px;
            background: linear-gradient(135deg, #f56565 0%, #c53030 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(245, 101, 101, 0.4);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 101, 101, 0.5);
            color: white;
        }
        
        .logout-btn:active {
            transform: translateY(0);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }
        
        .info-card {
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            border-radius: 16px;
            padding: 24px;
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
        }
        
        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }
        
        .info-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        
        .info-card-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .info-card-icon i {
            color: white;
            font-size: 18px;
        }
        
        .info-card-title {
            font-size: 13px;
            font-weight: 600;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-card-value {
            font-size: 20px;
            font-weight: 700;
            color: #2d3748;
            word-break: break-all;
        }
        
        .session-details {
            background: #edf2f7;
            border-radius: 16px;
            padding: 28px;
            border-left: 4px solid #4299e1;
        }
        
        .session-details h3 {
            font-size: 20px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .session-details h3 i {
            color: #4299e1;
        }
        
        .session-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #cbd5e0;
        }
        
        .session-item:last-child {
            border-bottom: none;
        }
        
        .session-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 14px;
        }
        
        .session-value {
            color: #2d3748;
            font-size: 14px;
            font-family: 'Courier New', monospace;
            text-align: right;
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: #c6f6d5;
            color: #22543d;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        
        .status-badge i {
            font-size: 10px;
        }
        
        .cookie-info {
            background: #fff5f5;
            border-radius: 16px;
            padding: 20px;
            margin-top: 24px;
            border-left: 4px solid #f56565;
        }
        
        .cookie-info h4 {
            font-size: 16px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .cookie-info h4 i {
            color: #f56565;
        }
        
        .cookie-info p {
            color: #4a5568;
            font-size: 14px;
            margin: 0;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-card {
                padding: 32px 24px;
            }
            
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .welcome-section h1 {
                font-size: 24px;
            }
            
            .logout-btn {
                width: 100%;
                justify-content: center;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-card">
            <div class="dashboard-header">
                <div class="welcome-section">
                    <h1>
                        <div class="welcome-icon">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        Welcome, <?php echo htmlspecialchars($username); ?>!
                    </h1>
                    <p>You are successfully logged in to your dashboard</p>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
            
            <div class="info-grid">
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="info-card-title">Username</div>
                    </div>
                    <div class="info-card-value"><?php echo htmlspecialchars($username); ?></div>
                </div>
                
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-card-title">Email Address</div>
                    </div>
                    <div class="info-card-value"><?php echo htmlspecialchars($email); ?></div>
                </div>
                
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-card-title">Login Time</div>
                    </div>
                    <div class="info-card-value"><?php echo htmlspecialchars($login_time); ?></div>
                </div>
            </div>
            
            <div class="session-details">
                <h3>
                    <i class="fas fa-server"></i>
                    Session Details
                </h3>
                
                <div class="session-item">
                    <span class="session-label">User ID</span>
                    <span class="session-value"><?php echo htmlspecialchars($user_id); ?></span>
                </div>
                
                <div class="session-item">
                    <span class="session-label">Username</span>
                    <span class="session-value"><?php echo htmlspecialchars($username); ?></span>
                </div>
                
                <div class="session-item">
                    <span class="session-label">Email</span>
                    <span class="session-value"><?php echo htmlspecialchars($email); ?></span>
                </div>
                
                <div class="session-item">
                    <span class="session-label">Login Time</span>
                    <span class="session-value"><?php echo htmlspecialchars($login_time); ?></span>
                </div>
                
                <div class="session-item">
                    <span class="session-label">Session ID</span>
                    <span class="session-value"><?php echo htmlspecialchars(session_id()); ?></span>
                </div>
                
                <div class="session-item">
                    <span class="session-label">Status</span>
                    <span class="status-badge">
                        <i class="fas fa-circle"></i>
                        Active
                    </span>
                </div>
            </div>
            
            <?php if (isset($_COOKIE['remember_username'])): ?>
            <div class="cookie-info">
                <h4>
                    <i class="fas fa-cookie-bite"></i>
                    Cookie Information
                </h4>
                <p>
                    <strong>Remember Me</strong> is active. Your username 
                    <code><?php echo htmlspecialchars($_COOKIE['remember_username']); ?></code> 
                    is stored in a cookie for convenience.
                    <br><small>(Cookie expires in 60 seconds for testing purposes)</small>
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
