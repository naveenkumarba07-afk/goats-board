<?php
include("db.php");

$message = "";

if(isset($_POST['reset'])){

    $email = $_POST['email'];
    $new_password = $_POST['password'];

    $check_query = "
    SELECT * FROM users
    WHERE email='$email'
    ";

    $check_result = mysqli_query($conn, $check_query);

    if(mysqli_num_rows($check_result) > 0){

        $update_query = "
        UPDATE users
        SET password='$new_password'
        WHERE email='$email'
        ";

        mysqli_query($conn, $update_query);

        $message = "Password updated successfully!";

    } else {

        $message = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Forgot Password - GOATS BOARD</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color:#111827;
            color:white;
        }

        .card{
            border-radius:20px;
        }

    </style>

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow-lg">

                <div class="card-body">

                    <h2 class="text-center mb-4">
                        Forgot Password 🔒
                    </h2>

                    <?php
                    if($message != ""){
                        echo "<div class='alert alert-info'>$message</div>";
                    }
                    ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label>Email</label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label>New Password</label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="d-grid">

                            <button type="submit"
                                    name="reset"
                                    class="btn btn-warning">

                                Reset Password

                            </button>

                        </div>

                    </form>

                    <div class="text-center mt-3">

                        <a href="login.php">
                            Back to Login
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>