<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-fluid d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="registration-card p-5 shadow-lg rounded-4">

        <h2 class="text-center mb-4 fw-bold text-primary">Register Now</h2>
        <p class="text-center text-muted mb-4">Fill in your details to complete your registration</p>

        <form action="submit.php" method="POST">

            <div class="form-floating mb-3">
                <input type="text" name="fullname" class="form-control" placeholder="Full Name" required>
                <label>Full Name</label>
            </div>

            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
                <label>Email</label>
            </div>

            <div class="form-floating mb-3">
                <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
                <label>Phone Number</label>
            </div>

            <div class="form-floating mb-3">
                <select name="gender" class="form-select" required>
                    <option value="" selected hidden>Select gender</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>
                <label>Gender</label>
            </div>

            <button class="btn btn-primary w-100 py-2 mt-3 rounded-3">Submit</button>

        </form>
    </div>
</div>

</body>
</html>
