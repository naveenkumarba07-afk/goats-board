<?php
include("db.php");

$sport_id = $_GET['sport_id'];

$sql = "
SELECT players.name, COUNT(votes.player_id) AS total_votes
FROM players
LEFT JOIN votes ON players.player_id = votes.player_id
WHERE players.sport_id = $sport_id
GROUP BY players.player_id
ORDER BY total_votes DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Results - GOATS BOARD</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="text-center text-success mb-4">Leaderboard 🐐</h2>

    <div class="card shadow">
        <div class="card-body">

            <ol class="list-group list-group-numbered">
            <?php
            $rank = 1;
            while ($row = mysqli_fetch_assoc($result)) {

                if ($rank == 1) {
                    echo "<li class='list-group-item d-flex justify-content-between align-items-center'>
                            <b>".$row['name']." (".$row['total_votes']." votes) 🐐 GOAT</b>
                            <span class='badge bg-success'>#1</span>
                          </li>";
                } else {
                    echo "<li class='list-group-item d-flex justify-content-between align-items-center'>
                            ".$row['name']." (".$row['total_votes']." votes)
                            <span class='badge bg-secondary'>#".$rank."</span>
                          </li>";
                }

                $rank++;
            }
            ?>
            </ol>

        </div>
    </div>

    <!-- Back Button -->
    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-primary">Back to Home</a>
    </div>

</div>

</body>
</html>