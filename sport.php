<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$sport_id = $_GET['id'];

$sport_query = "SELECT * FROM sports WHERE sport_id=$sport_id";
$sport_result = mysqli_query($conn, $sport_query);
$sport = mysqli_fetch_assoc($sport_result);

$players_query = "
SELECT players.*, COUNT(votes.vote_id) AS total_votes
FROM players
LEFT JOIN votes ON players.player_id = votes.player_id
WHERE players.sport_id = $sport_id
GROUP BY players.player_id
";
$players_result = mysqli_query($conn, $players_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $sport['sport_name']; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#111827;
            color:white;
        }

        .player-card{
            border-radius:15px;
            transition:0.3s;
        }

        .player-card:hover{
            transform:scale(1.03);
        }

        .navbar{
            background:black;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark px-4">
    <span class="navbar-brand">
        GOATS BOARD
    </span>

    <div>
        <a href="dashbrd.php" class="btn btn-warning">
            Dashboard
        </a>

        <a href="result.php?sport_id=<?php echo $sport_id; ?>" 
   class="btn btn-success">
   Results
</a>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>
    </div>
</nav>

<div class="container mt-5">

    <h1 class="mb-3">
        <?php echo $sport['sport_name']; ?>
    </h1>

    <p class="mb-5">
        <?php echo $sport['description']; ?>
    </p>

    <div class="row">

        <?php while($player = mysqli_fetch_assoc($players_result)) { ?>

        <div class="col-md-4 mb-4">

            <div class="card player-card shadow-lg">

                <div class="card-body">

                    <h3>
                        <?php echo $player['name']; ?>
                    </h3>

                    <p>
                        <?php echo $player['description']; ?>
                    </p>
<h5>
    Votes: <?php echo $player['total_votes']; ?>
</h5>
                    <a href="vote.php?player_id=<?php echo $player['player_id']; ?>&sport_id=<?php echo $sport_id; ?>"
                       class="btn btn-primary">
                       Vote
                    </a>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>