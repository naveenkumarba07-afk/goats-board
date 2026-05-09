<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM sports";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - GOATS BOARD</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#111827;
            color:white;
        }

        .sport-card{
            transition:0.3s;
            border-radius:15px;
        }

        .sport-card:hover{
            transform:scale(1.03);
        }

        .navbar{
            background:black;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark px-4">
    <span class="navbar-brand mb-0 h1">GOATS BOARD</span>

    <div>
        
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</nav>

<div class="container mt-5">

    <h2 class="mb-4">
        Welcome,
        <?php echo $_SESSION['user']; ?> 👋
    </h2>

    <div class="row">

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <div class="col-md-4 mb-4">

            <div class="card sport-card shadow-lg">

                <div class="card-body">

                    <h3 class="card-title">
                        <?php echo $row['sport_name']; ?>
                    </h3>

                    <p class="card-text">
                        <?php echo $row['description']; ?>
                    </p>
<div class="d-flex gap-2 mt-3">

    <a href="sport.php?id=<?php echo $row['sport_id']; ?>"
       class="btn btn-primary custom-card-btn">
       Explore Sport
    </a>

    <a href="result.php?sport_id=<?php echo $row['sport_id']; ?>"
       class="btn btn-success custom-card-btn">
       View Results
    </a>

</div>

                </div>
            </div>

        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>