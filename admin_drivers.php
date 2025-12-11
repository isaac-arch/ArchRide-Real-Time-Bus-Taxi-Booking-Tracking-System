<?php
session_start();
if(!isset($_SESSION["admin"])){
    header("Location: admin_login.php");
}
include("header.php");
include("db.php");

$d = mysqli_query($conn, "SELECT * FROM driver_status ORDER BY id DESC");
?>

<div style="padding:40px;">
    <h2 style="color:#1A73E8;">Driver Activity</h2>

    <table style="width:100%; border-collapse:collapse; margin-top:20px;">
        <tr style="background:#1A73E8; color:white;">
            <th style="padding:10px;">ID</th>
            <th>Driver</th>
            <th>Bus No</th>
            <th>Status</th>
            <th>Last Update</th>
        </tr>

        <?php while($r = mysqli_fetch_assoc($d)){ ?>
        <tr style="background:white;">
            <td style="padding:8px;"><?php echo $r["id"]; ?></td>
            <td><?php echo $r["driver_name"]; ?></td>
            <td><?php echo $r["bus_number"]; ?></td>
            <td><?php echo $r["status"]; ?></td>
            <td><?php echo $r["time"]; ?></td>
        </tr>
        <?php } ?>
    </table>

</div>

<?php include("footer.php"); ?>