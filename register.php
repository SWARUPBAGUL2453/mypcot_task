<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Register</title>
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-lg p-4 border-0 rounded-4" style="width: 450px;">

        <h2 class="text-center mb-4 text-primary fw-bold">
            Registration
        </h2>

        <form action="registerProcess.php" method="POST">

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Full Name
                </label>

                <input 
                    type="text" 
                    name="name" 
                    class="form-control rounded-3"
                    placeholder="Enter Name"
                    required
                >
            </div>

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

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Gender
                </label>

                <select name="gender" class="form-select rounded-3" required>

                    <option value="">Select Gender</option>

                    <option value="Male">Male</option>

                    <option value="Female">Female</option>

                    <option value="Other">Other</option>

                </select>
            </div>

            <div class="d-grid mb-3">
                <input 
                    type="submit" 
                    name="register" 
                    value="Register" 
                    class="btn btn-primary btn-lg rounded-3"
                >
            </div>

            <div class="text-center">
                Already have an account?
                <a href="login.php" class="text-decoration-none fw-bold">
                    Login
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>