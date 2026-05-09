<?php
session_start();

include("db.php");

if($_SESSION['role'] != 'admin'){
    die("Access Denied!");
}

$sport_id = $_POST['sport_id'];

// Delete votes of that sport
mysqli_query($conn,
"DELETE FROM votes
 WHERE sport_id='$sport_id'");

// Delete players of that sport
mysqli_query($conn,
"DELETE FROM players
 WHERE sport_id='$sport_id'");

// Delete sport
$sql = "
DELETE FROM sports
WHERE sport_id='$sport_id'
";

if(mysqli_query($conn, $sql)){

    header("Location: admin_dbrd.php");

}
else{

    echo "Error deleting sport";

}
?>