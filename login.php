<?php
session_start() ;
$emailerr = $passerr = $email = "" ;

if($_SERVER['REQUEST_METHOD'] == 'POST'){
$email = $_POST['email'] ;
$password = $_POST['password'] ;

if(empty($email)){
    $emailerr = "email is required";
}else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $emailerr = "enter a valid email";
}
;
if(empty($password)){
    $passerr = "passwoed is required";
}else if(!preg_match("/^[A-Z][a-z][0-9]/",$password)){
    $passerr = "week password";
}
 ;
if(empty($emailerr) && empty($passerr)){
    if($email == "elmnawii@gmail.com" && $password == "Aa123456"){
    $_SESSION["user-email"]= $email;
    $_SESSION["user-pass"]= $password;
    header("LOCATION: profile.php");
    }else{
        $_SESSION["alert"] = "your account is not in database";
    }
   

    
 
};
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <title>auth</title>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-10 m-auto">
              <?php
                if(isset($_SESSION["alert"])){
                    echo '<h3 class="text-center alert alert-danger">' . $_SESSION["alert"] . '</h3>';
                    unset($_SESSION["alert"]);
                }
                ?>
                <h3 class="text-center mb-3 ">login page</h3>
                <form action="login.php" method="post" >
                    <input type="text" value="<?php echo $email; ?>" name="email" placeholder="email" class="form-control mb-3 " >
             
                <h5 class="text-center mb-3"><?php echo $emailerr  ?></h5>

                    <input type="password"         
                    name="password" placeholder="password" class="form-control mb-3">

                    <h5 class="text-center mb-3"><?php echo $passerr ?></h5>
                    <input type="submit" value="Login" class="btn btn-primary w-100">
                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
</body>
</html>

