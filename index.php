<?php
session_start();
include("db.php");

$sql = "SELECT * FROM sports";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>GOATS BOARD</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color:#111827;
            color:white;
        }

        .custom-btn{
    min-width: 160px;
    height: 45px;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    white-space: nowrap;

    font-weight: 600;

    border-radius: 10px;

    margin-left: 8px;
}

        .sport-card{
            transition:0.3s;
            border-radius:15px;
        }

        .sport-card:hover{
            transform:scale(1.02);
        }

    </style>

</head>

<body>

<div class="container mt-5">

    <!-- Title -->
    <h1 class="text-center text-warning mb-5">
        GOATS BOARD 🐐
    </h1>

    <!-- Login / User Section -->
    <div class="d-flex justify-content-center mb-5">

       <?php
if (isset($_SESSION['user'])) {

    echo "<span class='me-3 mt-2'>
            Welcome <b>" . $_SESSION['user'] . "</b>
          </span>";

    // Admin Dashboard

    if($_SESSION['role'] == 'admin'){

        echo "<a href='admin_dbrd.php'
                 class='btn btn-warning custom-btn'>
                 Admin Dashboard
              </a>";

    }

    // Normal User Dashboard

    else{

        echo "<a href='dashbrd.php'
                 class='btn btn-warning custom-btn'>
                 Dashboard
              </a>";

    }

    echo "<a href='logout.php'
             class='btn btn-danger custom-btn'>
             Logout
          </a>";

}
else {

    echo "<a href='login.php'
             class='btn btn-primary custom-btn'>
             Login
          </a>";

    echo "<a href='reg.php'
             class='btn btn-success custom-btn'>
             Register
          </a>";

}
?>

    </div>

    <!-- Sports Section -->
    <h3 class="text-center mb-4">
        Select a Sport
    </h3>

    <div class="row">

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <div class="col-md-4 mb-4">

            <div class="card sport-card shadow-lg">

                <div class="card-body">

                    <h3 class="card-title">
                        <?php echo $row['sport_name']; ?>
                    </h3>

                    <p class="card-text">
                        <?php echo $row['description']; ?>
                    </p>

                    <a href="sport.php?id=<?php echo $row['sport_id']; ?>"
                       class="btn btn-outline-primary">
                       Explore
                    </a>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>