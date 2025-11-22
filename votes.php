<?php
session_start();
include("connect.php");
$gvotes=$_POST['gvotes'];
$totalvotes = $gvotes+1;
$gid=$_POST['gid'];
$uid = $_SESSION['userdata']['id'];
$update_votes = mysqli_query($connect, "UPDATE user SET votes='$totalvotes' WHERE id='$gid' ");
$update_user_status = mysqli_query($connect, "UPDATE user SET status=1 WHERE id='$uid'");

if($update_votes and $update_user_status) {
$groups = mysqli_query($connect, "SELECT * FROM user WHERE role=2");
$groupsdta = mysqli_fetch_all($groups, MYSQLI_ASSOC);
 $_SESSION['userdata']['status'] = 1;
$_SESSION['groupsdta'] = $groupsdta;
echo'
    <script>
    alert("vote added!!");
    window.location = "../routes/dashboard.php";
    </script>';
}else{
    echo'
    <script>
    alert("Some error occured!!");
    window.location = "../routes/dashboard.php";
    </script>';
    }
?>