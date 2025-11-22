
<?php
session_start();
include("connect.php");

$number = $_POST['number'];
$password = $_POST['password'];
$role = $_POST['role'];

$check = mysqli_query($connect, "SELECT * FROM user WHERE mobile = '$number' AND password = '$password' AND role = '$role'");

if (!$check) {
    die("Query Error: " . mysqli_error($connect));
}

if (mysqli_num_rows($check) > 0) {
    $userdata = mysqli_fetch_array($check, MYSQLI_ASSOC);

    $groups = mysqli_query($connect, "SELECT * FROM user WHERE role = 2");
    if ($groups === false) {
        $groupsDta = [];
    } else {
        $groupsdta = mysqli_fetch_all($groups, MYSQLI_ASSOC);
    }

    $_SESSION['userdata'] = $userdata;
    $_SESSION['groupsdta'] = $groupsdta;

    echo '<script>
        window.location="../routes/dashboard.php";
    </script>';
} else {
    echo '<script>
        alert("invalid details");
        window.location="../";
    </script>';
}
?>
