<?php
// index.php
require_once 'includes/header.php';

// Get current user
$user = getCurrentUser($pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MXEC Trading Platform</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Emergency styles if style.css is not found */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        .navbar {
            background: linear-gradient(to right, #0066ff, #4d94ff);
            color: white;
            padding: 1rem;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .welcome {
            text-align: center;
            padding: 50px 0;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1><i class="fas fa-chart-line"></i> MXEC Trading Platform</h1>
        </div>
    </nav>
    
    <div class="container">
        <div class="welcome">
            <h2>Welcome to MXEC Trading Platform</h2>
            <?php if ($user): ?>
                <p>Hello, <?php echo htmlspecialchars($user['username']); ?>!</p>
                <p>Your balance: $<?php echo number_format($user['balance'], 2); ?></p>
            <?php else: ?>
                <p>Please login to start trading</p>
                <a href="pages/login.php">Login</a> | 
                <a href="pages/register.php">Register</a>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 50px;">
            <h3>Quick Links:</h3>
            <div style="display: inline-block; margin: 10px;">
                <a href="pages/markets.php">Markets</a>
            </div>
            <div style="display: inline-block; margin: 10px;">
                <a href="pages/trade.php">Trade</a>
            </div>
            <div style="display: inline-block; margin: 10px;">
                <a href="pages/wallet.php">Wallet</a>
            </div>
        </div>
    </div>
    
    <script>
        // Test if files are loading
        console.log("MXEC Platform loaded successfully");
    </script>
</body>
</html>