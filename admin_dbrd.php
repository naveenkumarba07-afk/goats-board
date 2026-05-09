<?php
session_start();
include("db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

if($_SESSION['role'] != 'admin'){
    die("Access Denied!");
}

$users_query = "SELECT * FROM users";
$users_result = mysqli_query($conn, $users_query);

$sports_query = "SELECT * FROM sports";
$sports_result = mysqli_query($conn, $sports_query);

$players_query = "SELECT * FROM players";
$players_result = mysqli_query($conn, $players_query);
?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: linear-gradient(to right, #0f172a, #1e293b);
            color:white;
            min-height:100vh;
        }

        .card{
            border-radius:20px;
            margin-bottom:30px;
        }

        .title{
            font-size:50px;
            font-weight:bold;
        }

        table{
            background:white;
        }

    </style>

</head>

<body>

<div class="container py-5">

    <h1 class="text-center text-warning title mb-5">
        Admin Dashboard 👑
    </h1>

    <div class="text-center mb-5">

        <a href="index.php" class="btn btn-primary me-2">
            Home
        </a>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>

    <!-- Add Sport -->

    <div class="card shadow">

        <div class="card-body">

            <h3 class="text-dark mb-4">
                Add New Sport
            </h3>

            <form action="add_sport.php" method="POST">

                <div class="mb-3">

                    <input type="text"
                           name="sport_name"
                           class="form-control"
                           placeholder="Enter Sport Name"
                           required>

                </div>

                <div class="mb-3">

                    <textarea name="description"
                              class="form-control"
                              placeholder="Enter Description"
                              required></textarea>

                </div>

                <button type="submit"
                        class="btn btn-success">

                    Add Sport

                </button>

            </form>

        </div>

    </div>

    <!-- Add Player -->

<div class="card shadow">

    <div class="card-body">

        <h3 class="text-dark mb-4">
            Add Player
        </h3>

        <form action="add_player.php" method="POST">

            <div class="mb-3">

                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Enter Player Name"
                       required>

            </div>

            <div class="mb-3">

                <select name="sport_id"
                        class="form-select"
                        required>

                    <option value="">
                        Select Sport
                    </option>

                    <?php
                    mysqli_data_seek($sports_result, 0);

                    while($sport = mysqli_fetch_assoc($sports_result)){
                    ?>

                    <option value="<?php echo $sport['sport_id']; ?>">

                        <?php echo $sport['sport_name']; ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">

                <textarea name="description"
                          class="form-control"
                          placeholder="Enter Description"
                          required></textarea>

            </div>

            <button type="submit"
                    class="btn btn-success">

                Add Player

            </button>

        </form>

    </div>

</div>

    <!-- Delete Sport -->

    <div class="card shadow">

        <div class="card-body">

            <h3 class="text-dark mb-4">
                Delete Sport
            </h3>

            <form action="del_sport.php" method="POST">

                <div class="mb-3">

                    <select name="sport_id"
                            class="form-select"
                            required>

                        <option value="">
                            Select Sport
                        </option>

                        <?php
                        mysqli_data_seek($sports_result, 0);

                        while($sport = mysqli_fetch_assoc($sports_result)){
                        ?>

                        <option value="<?php echo $sport['sport_id']; ?>">
                            <?php echo $sport['sport_name']; ?>
                        </option>

                        <?php } ?>

                    </select>

                </div>

                <button type="submit"
                        class="btn btn-danger">

                    Delete Sport

                </button>

            </form>

        </div>

    </div>

    <!-- Delete Player -->

    <div class="card shadow">

        <div class="card-body">

            <h3 class="text-dark mb-4">
                Delete Player
            </h3>

            <form action="del_player.php" method="POST">

                <div class="mb-3">

                    <select name="player_id"
                            class="form-select"
                            required>

                        <option value="">
                            Select Player
                        </option>

                        <?php
                        while($player = mysqli_fetch_assoc($players_result)){
                        ?>

                        <option value="<?php echo $player['player_id']; ?>">
                            <?php echo $player['name']; ?>
                        </option>

                        <?php } ?>

                    </select>

                </div>

                <button type="submit"
                        class="btn btn-danger">

                    Delete Player

                </button>

            </form>

        </div>

    </div>

    <!-- Users Table -->

    <div class="card shadow">

        <div class="card-body">

            <h3 class="text-dark mb-4">
                Registered Users
            </h3>

            <table class="table table-bordered table-hover">

                <tr>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>

                </tr>

                <?php
                while($user = mysqli_fetch_assoc($users_result)){
                ?>

                <tr>

                    <td><?php echo $user['user_id']; ?></td>
                    <td><?php echo $user['name']; ?></td>
                    <td><?php echo $user['email']; ?></td>
                    <td><?php echo $user['role']; ?></td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>