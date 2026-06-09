<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BrewHaven</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Dashboard Styles */
        body {
            background: var(--dark-black);
            color: var(--text-light);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding-top: 80px;
        }
        
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header */
        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px;
            background: var(--coffee-dark);
            border-radius: 15px;
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            background: var(--coffee-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: var(--coffee-dark);
            font-weight: bold;
        }
        
        .welcome-message {
            font-size: 28px;
            color: var(--text-light);
            margin: 10px 0;
        }
        
        .username {
            color: var(--coffee-gold);
        }
        
        /* Stats Cards */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: rgba(111, 78, 55, 0.2);
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }
        
        .stat-icon {
            font-size: 30px;
            color: var(--coffee-gold);
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: var(--text-light);
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: var(--coffee-light);
            font-size: 14px;
        }
        
        /* Dashboard Content */
        .dashboard-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .card {
            background: rgba(22, 21, 21, 0.8);
            padding: 25px;
            border-radius: 10px;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }
        
        .card-title {
            color: var(--coffee-gold);
            font-size: 20px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(212, 175, 55, 0.3);
        }
        
        /* Orders List */
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .order-name {
            color: var(--text-light);
            margin-bottom: 5px;
        }
        
        .order-date {
            color: var(--coffee-light);
            font-size: 13px;
        }
        
        .order-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-completed {
            background: rgba(76, 175, 80, 0.2);
            color: #4CAF50;
        }
        
        .status-pending {
            background: rgba(255, 193, 7, 0.2);
            color: #FFC107;
        }
        
        /* Quick Actions */
        .quick-actions {
            display: grid;
            gap: 15px;
        }
        
        .action-btn {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: rgba(111, 78, 55, 0.2);
            border-radius: 8px;
            text-decoration: none;
            color: var(--text-light);
            transition: 0.3s;
        }
        
        .action-btn:hover {
            background: rgba(111, 78, 55, 0.3);
            transform: translateX(5px);
        }
        
        .action-icon {
            font-size: 20px;
            color: var(--coffee-gold);
        }
        
        /* Logout */
        .logout-section {
            text-align: center;
            margin-top: 40px;
        }
        
        .logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 30px;
            background: rgba(244, 67, 54, 0.2);
            color: #f44336;
            border: 1px solid #f44336;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
        
        .logout-btn:hover {
            background: rgba(244, 67, 54, 0.3);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .stats {
                grid-template-columns: 1fr;
            }
            
            .dashboard-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <header>
        <div class="container header-container">
            <a href="index.html" class="logo">
                <i class="fa-solid fa-mug-hot logo-icon"></i>
                <div class="logo-text">Brew<span>Haven</span></div>
            </a>
            <nav>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="index.html#products">Menu</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <!-- Welcome Section -->
        <div class="dashboard-header">
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
            </div>
            <h1 class="welcome-message">
                Welcome, <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </h1>
            <p>Your coffee dashboard</p>
        </div>

        <!-- Stats -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-mug-hot"></i>
                </div>
                <div class="stat-number">12</div>
                <div class="stat-label">Cups Ordered</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-star"></i>
                </div>
                <div class="stat-number">156</div>
                <div class="stat-label">Reward Points</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-trophy"></i>
                </div>
                <div class="stat-number">Gold</div>
                <div class="stat-label">Member Tier</div>
            </div>
        </div>

        <!-- Dashboard Grid -->
        <div class="dashboard-content">
            <!-- Recent Orders -->
            <div class="card">
                <h3 class="card-title">Recent Orders</h3>
                <div class="order-item">
                    <div>
                        <div class="order-name">Dark Roast Espresso</div>
                        <div class="order-date">Today, 10:30 AM</div>
                    </div>
                    <span class="order-status status-completed">Completed</span>
                </div>
                <div class="order-item">
                    <div>
                        <div class="order-name">Cappuccino & Croissant</div>
                        <div class="order-date">Yesterday, 3:15 PM</div>
                    </div>
                    <span class="order-status status-completed">Completed</span>
                </div>
                <div class="order-item">
                    <div>
                        <div class="order-name">Colombian Supremo</div>
                        <div class="order-date">Oct 15, 9:00 AM</div>
                    </div>
                    <span class="order-status status-pending">Pending</span>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <h3 class="card-title">Quick Actions</h3>
                <div class="quick-actions">
                    <a href="order.html" class="action-btn">
                        <i class="fa-solid fa-coffee action-icon"></i>
                        <span>Order Coffee</span>
                    </a>
                    <a href="index.html#locations" class="action-btn">
                        <i class="fa-solid fa-map-marker-alt action-icon"></i>
                        <span>Find Cafe</span>
                    </a>
                    <a href="index.html#products" class="action-btn">
                        <i class="fa-solid fa-gift action-icon"></i>
                        <span>Rewards</span>
                    </a>
                    <a href="#" class="action-btn">
                        <i class="fa-solid fa-user action-icon"></i>
                        <span>Profile</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Logout Button -->
        <div class="logout-section">
            <a href="logout.php" class="logout-btn">
                <i class="fa-solid fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </div>
</body>
</html>
