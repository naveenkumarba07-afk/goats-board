<?php
session_start();

include("db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

if($_SESSION['role'] != 'admin'){
    die("Access Denied!");
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $sport_name = $_POST['sport_name'];

    $description = $_POST['description'];

    $sql = "
    INSERT INTO sports(sport_name, description)
    VALUES('$sport_name', '$description')
    ";

    if(mysqli_query($conn, $sql)){

        header("Location: admin_dbrd.php");

    }
    else{

        echo "Error Adding Sport";

    }

}
?>