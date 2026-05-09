<?php
session_start();

include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE email='$email' 
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['user'] = $email;

        $_SESSION['role'] = $row['role'];

        if($row['role'] == 'admin'){

            header("Location: admin_dbrd.php");

        }
        else{

            header("Location: dashbrd.php");

        }

        exit();

    }
    else{

        $error = "Invalid Email or Password";

    }

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - GOATS BOARD</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-body">

                    <h3 class="text-center text-primary mb-4">Login</h3>

                    <?php
                    if (isset($error)) {
                        echo "<div class='alert alert-danger'>$error</div>";
                    }
                    ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                        <div class="text-center mt-3">

    <a href="forgot_pwd.php">
        Forgot Password?
    </a>

</div>

                    </form>

                    <div class="text-center mt-3">
                        <a href="register.php">Create an account</a>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>