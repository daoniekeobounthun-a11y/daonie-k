<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fruit Login - Pink Theme</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="bg-container">
        <div class="overlay"></div>

        <div class="login-card">
            <div class="text-center mb-8">
                <h2> Login</h2>
                <p class="subtitle">Please login to your account</p>
            </div>
            <form action="login_pc.php" method="POST">
                <div class="mb-4">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="hello@example.com" required>
                </div>   
                <div class="mb-6">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>  
                <button type="submit" class="btn-login">
                    Sign In
                </button>
            </form>
            <div class="text-center footer">
                <p>Don't have an account? <a href="#">Register here</a></p>
            </div>
        </div>
    </div>

</body>
</html>