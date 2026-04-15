<?php session_start(); ?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="index_style.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
<div class="login-wrapper">

    <!-- LOGIN -->
    <form class="login-card" action="action.php" method="POST">
        <h2>Welcome back</h2>
        <p class="subtitle">Please log in to continue</p>

        <label>
            Username
            <input type="text" name="username" maxlength="48" placeholder="Enter username" required>
        </label>

        <label>
            Password
            <input type="password" name="password" placeholder="••••••••" required>
        </label>

        <button type="submit" name="action" value="login">Log in</button>

        <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
            <p class="error">Wrong username or password!</p>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] == 3): ?>
            <p class="error">Please log in first!</p>
        <?php endif; ?>
    </form>

    <!-- REGISTER -->
    <form class="register-card" action="action.php" method="POST">
        <h2>Create account</h2>
        <p class="subtitle">New here? Register below</p>

        <label>
            Username
            <input type="text" name="username1" placeholder="Choose username" required>
        </label>

        <label>
            Password
            <input type="password" name="password" placeholder="Choose password" required>
        </label>

        <button class="secondary" type="submit" name="action" value="register">
            Register
        </button>

        <?php if (isset($_GET['error']) && $_GET['error'] == 2): ?>
            <p class="error">Please fill out all fields!</p>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] == 4): ?>
            <p class="error">Username already taken</p>
        <?php endif; ?>

        <?php if (isset($_GET['registered']) && $_GET['registered'] == 1): ?>
            <p class="success">Sign up successful! Please log in now.</p>
        <?php endif; ?>
    </form>

</div>

</body>
</html>
