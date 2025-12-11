<?php
session_start();
if(!isset($_SESSION["admin"])){
    header("Location: admin_login.php");
}

include("header.php");
include("db.php");

$book = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC");
?>

<div style="padding:40px;">
    <h2 style="color:#1A73E8;">All Bookings</h2>

    <table style="width:100%; border-collapse:collapse; margin-top:20px;">
        <tr style="background:#1A73E8; color:white;">
            <th style="padding:10px;">ID</th>
            <th>User</th>
            <th>Route</th>
            <th>Seats</th>
            <th>Status</th>
            <th>Date</th>
        </tr>

        <?php while($b = mysqli_fetch_assoc($book)){ ?>
        <tr style="background:white;">
            <td style="padding:8px;"><?php echo $b["id"]; ?></td>
            <td><?php echo $b["name"]; ?></td>
            <td><?php echo $b["route"]; ?></td>
            <td><?php echo $b["seats"]; ?></td>
            <td><?php echo $b["status"]; ?></td>
            <td><?php echo $b["date"]; ?></td>
        </tr>
        <?php } ?>
    </table>

</div>

<?php include("footer.php"); ?>