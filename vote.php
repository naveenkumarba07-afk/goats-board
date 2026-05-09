<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user'];

$user_query = "SELECT * FROM users WHERE email='$user_email'";
$user_result = mysqli_query($conn, $user_query);

$user = mysqli_fetch_assoc($user_result);

$user_id = $user['user_id'];

$player_id = $_GET['player_id'];
$sport_id = $_GET['sport_id'];

$check_query = "
SELECT * FROM votes
WHERE user_id = $user_id
AND sport_id = $sport_id
";

$check_result = mysqli_query($conn, $check_query);

if(mysqli_num_rows($check_result) > 0){

    echo "
    <script>
        alert('You have already voted in this sport!');
        window.location.href='sport.php?id=$sport_id';
    </script>
    ";

} else {

    $insert_query = "
    INSERT INTO votes(user_id, player_id, sport_id)
    VALUES($user_id, $player_id, $sport_id)
    ";

    mysqli_query($conn, $insert_query);

    echo "
    <script>
        alert('Vote Successful!');
        window.location.href='sport.php?id=$sport_id';
    </script>
    ";
}
?>