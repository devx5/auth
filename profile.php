
 <?php 
 session_start() ;
 if(isset($_SESSION["user-email"]) && isset($_SESSION["user-pass"])){
   echo $_SESSION["user-email"] ." <br>";
   echo $_SESSION["user-pass"];
 }else{
     $_SESSION["alert"] = "log in first";
    header("LOCATION: login.php");
   
 }
 
 ?>
 <h1>hiiii</h1>
 <br>
 <a href="logout.php">logout</a>