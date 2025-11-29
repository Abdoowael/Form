<?php 
session_start();
require  './conection.php' ;
if($_SERVER['REQUEST_METHOD'] == "POST"){
    extract($_POST);
    $errors=[];

// *name
    if (empty($name)) {
        $errors['name']="plz enter ur name";
    }elseif (is_numeric($name)) {
        $errors['name']="plz enter Avalid name";
    }elseif (strlen($name) < 4) {
        $errors['name']="plz enter Avalid name";
    }
    // email
    if(empty($email)){
        $errors['email']="plz enter ur email";
    }elseif(! filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['email']="plz enter ur email";
    }
    // *password
    if (empty($password)) {
        $errors['password']="plz enter ur password";
    }elseif (strlen($password) < 5) {
        $errors['password']="plz enter Avalid password";
    }elseif($password != $confirm){
        $errors['password']="Not matching";
        $errors['confirm']="Not matching";
    }
    
    
    if (empty($errors)) {
        // if ($gender=="male") {
            //     $gender=1;
            // }else{
                //     $gender=0;
                // }
                
                
                $password=password_hash($password , PASSWORD_DEFAULT);
    $query="INSERT INTO `users`
    ( `name`, `email`, `password`, `age`, `gender`, `phone`, `role`)
     VALUES 
    ('$name','$email','$password','$age','$gender','$phone','$role')";
    $run=mysqli_query($connection , $query);
    if($run){
       
        header("location: ./hallo.php");

    }

    
}else{
    $_SESSION['errors']=$errors ;
    header("location: ./index.php");
}
}else {
    header("location: ./index.php");
    
}












?>