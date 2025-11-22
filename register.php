<?php

include('connect.php');
$name=$_POST['name'];
$mobile=$_POST['mobile'];
$password=$_POST['password'];
$cpassword=$_POST['cpassword'];
$address=$_POST['address'];
$photo = $_FILES['photo']['name'];
$tmp_name = $_FILES['photo']['tmp_name'];
$role = $_POST['role'];
if($password==$cpassword){
    move_uploaded_file($tmp_name, "../uploads/$photo");
    $insert = mysqli_query($connect,"INSERT INTO user(name, mobile, password, role, address,photo,status,votes) VALUES ('$name','$mobile','$password','$role','$address','$photo',0,0)");
    if($insert){
       echo'
    <script>
     alert("registration successfull!");
     window.location="../";
    </script>
    ';
    }else{
        echo'
    <script>
     alert("not successfully register");
     window.location="../routes/register.html"
    </script>
    ';
    }
}else{
    echo'
    <script>
     alert("passwords does not match!");
     window.location="../routes/register.html"
    </script>
    ';
   
}

?>



