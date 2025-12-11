<?php
session_start();
include("db.php");

$msg = "";

if(isset($_POST["login"])){

    $email = $_POST["email"];
    $password = $_POST["password"];

    $q = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email' AND password='$password' ");

    if(mysqli_num_rows($q) == 1){
        $_SESSION["admin"] = $email;
        header("Location: admin_dashboard.php");
    } else {
        $msg = "Invalid login details!";
    }
}
?>

<?php include("header.php"); ?>

<div style="width:100%; max-width:400px; margin:40px auto; background:white; padding:20px; border-radius:5px; box-shadow:0 0 5px rgba(0,0,0,0.2);">

    <h2 style="text-align:center; color:#1A73E8;">Admin Login</h2>

    <p style="color:red; text-align:center;"><?php echo $msg; ?></p>

    <form method="POST">

        <label>Email</label><br>
        <input type="text" name="email" style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc;">

        <label>Password</label><br>
        <input type="password" name="password" style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc;">

        <button type="submit" name="login" 
            style="width:100%; padding:12px; background:#1A73E8; color:white; border:none; border-radius:4px; font-size:16px;">
            Login
        </button>

    </form>

</div>

<?php include("footer.php"); ?>