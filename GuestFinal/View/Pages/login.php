<?php
require_once __DIR__ . "/../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/login.css">
    <title>Login</title>
</head>

<body>

    <header class="navbar">
        <h1>Event Board</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="Register.php">Register</a>
        </nav>
    </header>

    <main class="login-container">
        <div class="login-box">

            <h2>LOGIN</h2>

            <?php if ($SuccessMessage !== ""): ?>
                <div class="form-success">
                    <?php echo htmlspecialchars($SuccessMessage); ?>
                </div>
            <?php endif; ?>

            <?php if ($FormError !== ""): ?>
                <div class="form-error">
                    <?php echo htmlspecialchars($FormError); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="">

                <input type="email" id="email" name="email"
                    placeholder="Email"
                    value="<?php echo htmlspecialchars($Email); ?>">
                <p class="error"><?php echo htmlspecialchars($EmailError); ?></p>

                <div class="password-box">
                    <input type="password" id="password" name="password" placeholder="Password">
                    <button type="button" id="togglePassword">Show</button>
                </div>
                <p class="error"><?php echo htmlspecialchars($PasswordError); ?></p>

                <label class="remember-row">
                    <input type="checkbox" name="remember" id="remember" <?php if ($Remember) echo "checked"; ?>>
                    Remember me
                </label>

                <button type="submit" class="login-button">Login</button>

            </form>

            <p class="register-link">
                No account? <a href="Register.php">Register here</a>
            </p>

        </div>
    </main>

    <script>
        const pwd = document.getElementById("password");
        const btn = document.getElementById("togglePassword");
        btn.addEventListener("click", () => {
            const isHidden = pwd.type === "password";
            pwd.type = isHidden ? "text" : "password";
            btn.textContent = isHidden ? "Hide" : "Show";
        });
    </script>

</body>

</html>