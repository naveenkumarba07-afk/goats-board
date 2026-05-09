<?php
session_start();

include("db.php");

if($_SESSION['role'] != 'admin'){
    die("Access Denied!");
}

$player_id = $_POST['player_id'];

// Delete votes first
mysqli_query($conn,
"DELETE FROM votes
 WHERE player_id='$player_id'");

// Delete player
$sql = "
DELETE FROM players
WHERE player_id='$player_id'
";

if(mysqli_query($conn, $sql)){

    header("Location: admin_dbrd.php");

}
else{

    echo "Error deleting player";

}
?>