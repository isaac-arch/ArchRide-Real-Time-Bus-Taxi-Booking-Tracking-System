<?php
session_start();
if(!isset($_SESSION["admin"])){
    header("Location: admin_login.php");
}
include("header.php");
?>

<div style="padding:40px;">
    <h2 style="color:#1A73E8;">Admin Dashboard</h2>
    <p>Welcome Admin: <b><?php echo $_SESSION["admin"]; ?></b></p>

    <div style="margin-top:20px;">
        <a href="admin_bookings.php" class="admin-btn">View Bookings</a>
        <a href="admin_drivers.php" class="admin-btn">Manage Drivers</a>
        <a href="admin_logout.php" class="admin-btn" style="background:red;">Logout</a>
    </div>
</div>

<?php include("footer.php"); ?>