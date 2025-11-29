<?php
    session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stomach Support</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <div class="container">
        <form action="./insert.php" method="post">

            <img src="./WhatsApp Image 2025-11-29 at 21.04.03_3ec513f2.jpg" class="logo" alt="">
            <!-- <h2>S</h2> -->
            
            <!-- <input type="text" class="input-box" id="User Name" placeholder="Enter Your Name"> -->
            <div class="input-group">
                 <?php if( isset($_SESSION['errors']['name'])){ ?>
                          <p style="color: red;"><?= $_SESSION['errors']['name'] ?></p>
                          <?php } ?>
                <input name="name" type="text"  required placeholder=" ">
                <label>UserName</label>
            </div>
            <div class="input-group">
                <?php if( isset($_SESSION['errors']['email'])){ ?>
                          <p style="color: red;"><?= $_SESSION['errors']['email'] ?></p>
                          <?php } ?>
                <input name="email" type="email"  required placeholder=" ">
                <label>Email</label>
            </div>
            
            <div class="input-group">
                 <?php if( isset($_SESSION['errors']['password'])){ ?>
                          <p style="color: red;"><?= $_SESSION['errors']['password'] ?></p>
                          <?php } ?>
                <input name="password" type="password" required placeholder=" ">
                <label>Password</label>
            </div>
            
            <div class="input-group">
                <?php if( isset($_SESSION['errors']['confirm'])){ ?>
                          <p style="color: red;"><?= $_SESSION['errors']['confirm'] ?></p>
                          <?php }  unset($_SESSION['errors'])  ?>
            <input name="confirm" type="password"   required placeholder=" ">
            <label>Confirm Password</label>
        </div>
        
        <button type="submit" class="login-btn">Sign In</button>
        <p>Already Have An Accouont? <a href="./Sign-in.php" >Login</a></p>
    </form>
    </div>
    
</body>
</html>