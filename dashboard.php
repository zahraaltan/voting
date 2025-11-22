<?php
session_start();
if(!isset($_SESSION['userdata'])){
   header("location: ../");
    exit();
}
$user = $_SESSION['userdata'];
$groupsdta = $_SESSION['groupsdta'];
if($_SESSION['userdata']['status' ]==0){
    $status = '<b style="color:red">Not Voted</b>';
}else{
    $status = '<b style="color:green">Voted</b>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<style>
    *{
        text-transform: capitalize;
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: Arial, Helvetica, sans-serif;
    }
    .submain{
        display: flex;
    }
    img{
        height: 5rem;
        width: 5rem;
    }
    h1{
        display: inline;
    }
    button{
        margin: 1rem;
        border: none;
        padding: 0.7rem 2.5rem;
        border-radius: 0.2rem;
        background-color: rgb(11, 98, 50);
        transition: background 180ms ease, color 180ms ease, transform 180ms ease
    }
    button:hover{
        background-color: rgb(8, 72, 36);
    }
    .profile{
        margin: 1.3rem;
        box-shadow:2px 3px 9px;
        width:30%;
        padding:1rem;
    }
    .image{
        width: 200px;
        height: 200px;
        border-radius: 100%;
    }
    .globe{
        margin: 1.3rem;
        box-shadow:2px 3px 9px;
        width:70%;
        padding:1rem;
    }
    .vlogo{
        width: 100px;
        height: 100px;
        border-radius: 100%;
        float: right;
    }
    #vbtn{
         margin: 1rem;
        border: none;
        padding: 0.7rem 2.5rem;
        border-radius: 0.2rem;
        background-color: rgb(11, 98, 50);
        transition: background 180ms ease, color 180ms ease, transform 180ms ease
    }
    #vbtn:hover{
        background-color: rgb(8, 72, 36);
    }
    #voted{
          margin: 1rem;
        border: none;
        padding: 0.7rem 2.5rem;
        border-radius: 0.2rem;
        background-color: rgb(11, 98, 50);
    }
</style>
<body>
 <div class="main">
      <center>
  <div class="header">
   
   <a href="../"><button>back</button></a>
   <a href="logout.php"> <button> logOut</button></a> <br>
   
   
    <img src="logo.png" alt="logo">
    <h1>online regestration</h1>
  </div><br> </center>
    <div class="submain">
        <div class="profile">
        <img class="image" src="../uploads/<?php echo $user['photo']; ?>" alt="photo">
        <p><b>name:</b><?php echo $user['name']; ?> </p><br>
        <p><b>mobile:</b> <?php echo $user['mobile']; ?></p><br>
        <p><b>address:</b><?php echo $user['address']; ?> </p><br>
        <p><b>status:</b> <?php echo $status; ?></p>

    </div>
    <div class="globe">
        <?php
        if($_SESSION['groupsdta']){
           for($i=0; $i<count($groupsdta); $i++){
            ?>
            <div>
                <img class="vlogo" src="../uploads/<?php echo $groupsdta[$i]["photo"]?>" alt="photo">
                <p><b>group name: <br></b> <?php echo $groupsdta[$i]["name"]?></p><br>
                <p><b>votes: <br></b> <?php echo $groupsdta[$i]["votes"]?></p>
                <form action="../api/votes.php" method="post">
                    <input type="hidden" name="gvotes" value="<?php echo $groupsdta[$i]['votes']?>"><br>
                    <input type="hidden" name="gid" value="<?php echo $groupsdta[$i]['id']?>"><br>
                    <?php
                    if($_SESSION['userdata']['status']==0){
                        ?>
                        <input type="submit" name="votebtn" value="Vote" id="vbtn">
                        <?php
                        }
                        else{
                            ?>
                            <button disabled id="voted" type="button" name="votebtn" value="Vote" >voted<button/>
                            <?php
                        }
                            ?>
                </form>
            </div>
            <?php
           }
        }else{

        }
        ?>
    </div>
    </div>
     
</div>
 

</body>
</html>