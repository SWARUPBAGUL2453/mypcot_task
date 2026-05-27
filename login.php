<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Login</title>
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-lg p-4 border-0 rounded-4" style="width: 400px;">

        <h2 class="text-center mb-4 text-primary fw-bold">
            Login
        </h2>

        <?php
        session_start();

        if(isset($_SESSION["error"])){
            ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php
                echo $_SESSION["error"];
                unset($_SESSION["error"]);
                ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php
        }

        if(isset($_SESSION["success"])){
            ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php
                echo $_SESSION["success"];
                unset($_SESSION["success"]);
                ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php
        }
        ?>

        <form action="loginProcess.php" method="POST">

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Email Address
                </label>

                <input 
                    type="email" 
                    name="email" 
                    class="form-control rounded-3"
                    placeholder="Enter Email"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Password
                </label>

                <input 
                    type="password" 
                    name="password" 
                    class="form-control rounded-3"
                    placeholder="Enter Password"
                    required
                >
            </div>

            <div class="d-grid mb-3">
                <input 
                    type="submit" 
                    name="login" 
                    value="Login" 
                    class="btn btn-primary btn-lg rounded-3"
                >
            </div>

            <div class="text-center">
                Don't have an account?
                <a href="register.php" class="text-decoration-none fw-bold">
                    Register
                </a>
            </div>

        </form>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>