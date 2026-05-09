<?php
session_start();

include("db.php");

if($_SESSION['role'] != 'admin'){
    die("Access Denied!");
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];

    $sport_id = $_POST['sport_id'];

    $description = $_POST['description'];

    $sql = "
    INSERT INTO players(name, sport_id, description)
    VALUES('$name', '$sport_id', '$description')
    ";

    if(mysqli_query($conn, $sql)){

        header("Location: admin_dbrd.php");

    }
    else{

        echo "Error Adding Player";

    }

}
?>