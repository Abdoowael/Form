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
        <form action="./sign-valid.php" method="post">

            <img src="./WhatsApp Image 2025-11-29 at 21.04.03_3ec513f2.jpg" class="logo" alt="">
            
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
                          <?php } unset($_SESSION['errors']) ?>
                          <input name="password" type="password" required placeholder=" ">
                <label>Password</label>
            </div>
            
            <button type="submit" class="login-btn">Login</button>
            <p>  <a href="./index.php" >Back To Creat Accouont</a> </p>
        </form>
        </div>
    
</body>
</html>