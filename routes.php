<?php
include 'header.php';
include 'db.php';

// fetch distinct routes and summary info
$res = mysqli_query($conn, "SELECT route, COUNT(*) AS buses, SUM(available_seats) AS seats FROM drivers GROUP BY route ORDER BY route");
?>
<div style="max-width:1000px;margin:20px auto;padding:12px;">
    <h2 style="color:#1A73E8;">Routes & Available Buses</h2>
    <p class="small">Choose a route to see available buses and their seat counts.</p>

    <div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:12px;">
        <?php while($r = mysqli_fetch_assoc($res)): ?>
            <div style="flex:1 1 280px;background:#fff;padding:12px;border-radius:8px;border:1px solid #eee;">
                <h3 style="margin:0 0 6px 0;"><?=htmlspecialchars($r['route'])?></h3>
                <div class="small">Buses: <?=intval($r['buses'])?> • Seats available: <?=intval($r['seats'])?></div>
                <div style="margin-top:8px">
                    <a href="track.php?route=<?=urlencode($r['route'])?>" style="background:#1A73E8;color:#fff;padding:8px 10px;border-radius:6px;text-decoration:none">Track route</a>
                    <a href="booking.php?route=<?=urlencode($r['route'])?>" style="margin-left:8px;color:#1A73E8;text-decoration:none">Book on this route</a>
                </div>

                <?php
                // list buses on this route
                $routeEsc = mysqli_real_escape_string($conn, $r['route']);
                $buses = mysqli_query($conn, "SELECT id, name, bus_name, plate_number, available_seats, status FROM drivers WHERE route='$routeEsc' ORDER BY name");
                echo '<div style="margin-top:10px">';
                while($b = mysqli_fetch_assoc($buses)){
                    echo '<div style="padding:8px;border-top:1px solid #f4f4f4">';
                    echo '<div style="font-weight:700">'.htmlspecialchars($b['bus_name'].' ('.$b['plate_number'].')').'</div>';
                    echo '<div class="small">Driver: '.htmlspecialchars($b['name']).' • Seats: '.intval($b['available_seats']).' • Status: '.htmlspecialchars($b['status']).'</div>';
                    echo '</div>';
                }
                echo '</div>';
                ?>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'footer.php'; ?>