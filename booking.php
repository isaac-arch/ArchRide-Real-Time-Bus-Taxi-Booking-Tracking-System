<?php
include 'header.php';
include 'db.php';

// handle booking POST
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $driver_id = intval($_POST['driver_id'] ?? 0);
    $seats = intval($_POST['seats'] ?? 1);

    if (!$name || !$email || !$driver_id || $seats <= 0) {
        $message = "Please fill all fields correctly.";
    } else {
        // check availability
        $q = mysqli_query($conn, "SELECT available_seats, total_seats, route FROM drivers WHERE id=$driver_id LIMIT 1");
        if (!$q || mysqli_num_rows($q) === 0) {
            $message = "Selected bus not found.";
        } else {
            $d = mysqli_fetch_assoc($q);
            if ($d['available_seats'] < $seats) {
                $message = "Only {$d['available_seats']} seat(s) available on this bus.";
            } else {
                // create a user record (lightweight, no auth)
                $resu = mysqli_query($conn, "INSERT INTO users (fullname, email, password) VALUES ('".mysqli_real_escape_string($conn,$name)."','".mysqli_real_escape_string($conn,$email)."','')");
                $uid = mysqli_insert_id($conn);

                // create booking
                $drv = mysqli_real_escape_string($conn, $d['route']);
                $ins = mysqli_query($conn, "INSERT INTO bookings (user_id, driver_id, route, seats) VALUES ($uid, $driver_id, '".mysqli_real_escape_string($conn,$drv)."', $seats)");
                if ($ins) {
                    // update seats
                    $newSeats = $d['available_seats'] - $seats;
                    mysqli_query($conn, "UPDATE drivers SET available_seats = $newSeats, last_update = NOW() WHERE id = $driver_id");
                    $message = "Booking successful. You booked $seats seat(s) on route {$d['route']}. Reference: #".mysqli_insert_id($conn);
                } else {
                    $message = "Booking failed, please try again.";
                }
            }
        }
    }
}

// fetch drivers for selection
$drivers = mysqli_query($conn, "SELECT id, name, bus_name, plate_number, route, available_seats FROM drivers ORDER BY route, name");
?>
<div style="max-width:1000px;margin:20px auto;padding:12px;">
    <h2 style="color:#1A73E8;">Book a Ride</h2>

    <?php if($message): ?>
        <div style="background:#e6f7ff;border:1px solid #b7e6ff;padding:10px;border-radius:6px;margin-bottom:12px;"><?=htmlspecialchars($message)?></div>
    <?php endif; ?>

    <div style="display:flex;gap:16px;flex-wrap:wrap;">
        <div style="flex:1;min-width:320px;">
            <div style="background:#fff;padding:14px;border-radius:8px;border:1px solid #eee;">
                <form method="post">
                    <label style="display:block;margin-bottom:6px">Full name</label>
                    <input name="name" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;margin-bottom:10px">

                    <label style="display:block;margin-bottom:6px">Email</label>
                    <input name="email" type="email" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;margin-bottom:10px">

                    <label style="display:block;margin-bottom:6px">Select Bus (Route / Bus)</label>
                    <select name="driver_id" id="driverSelect" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;margin-bottom:10px" onchange="updateAvailability()">
                        <option value="">-- Choose bus --</option>
                        <?php while($d = mysqli_fetch_assoc($drivers)): ?>
                            <option value="<?=intval($d['id'])?>" data-seats="<?=intval($d['available_seats'])?>">
                                <?=htmlspecialchars("{$d['route']} - {$d['bus_name']} ({$d['plate_number']}) - {$d['available_seats']} seats")?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <div id="availInfo" class="small" style="margin-bottom:8px;color:#333">Select a bus to view availability</div>

                    <label style="display:block;margin-bottom:6px">Seats to book</label>
                    <input name="seats" type="number" min="1" value="1" required style="width:120px;padding:10px;border:1px solid #ddd;border-radius:6px;margin-bottom:12px">

                    <div>
                        <button type="submit" style="background:#1A73E8;color:#fff;padding:10px 14px;border:none;border-radius:6px;cursor:pointer">Confirm Booking</button>
                        <a href="routes.php" style="margin-left:8px;color:#1A73E8;text-decoration:none">View routes</a>
                    </div>
                </form>
            </div>
        </div>

        <div style="width:360px;min-width:260px;">
            <div style="background:#fff;padding:14px;border-radius:8px;border:1px solid #eee;">
                <h4 style="margin:0 0 8px 0;color:#1A73E8">Live Buses & Availability</h4>
                <?php
                $live = mysqli_query($conn, "SELECT id, name, bus_name, plate_number, route, available_seats FROM drivers ORDER BY route");
                while($l = mysqli_fetch_assoc($live)){
                    echo '<div style="padding:8px;border-bottom:1px solid #f4f4f4">';
                    echo '<div style="font-weight:700">'.htmlspecialchars($l['route'].' - '.$l['bus_name']).'</div>';
                    echo '<div class="small">Seats available: <strong>'.intval($l['available_seats']).'</strong></div>';
                    echo '</div>';
                }
                ?>
                <div style="margin-top:8px;color:#666;font-size:13px">Availability updates when drivers update their status or when bookings occur.</div>
            </div>
        </div>
    </div>
</div>

<script>
function updateAvailability(){
    const sel = document.getElementById('driverSelect');
    const opt = sel.options[sel.selectedIndex];
    const seats = opt ? opt.getAttribute('data-seats') : null;
    const info = document.getElementById('availInfo');
    if(seats !== null){
        info.innerText = 'Seats available: ' + seats;
    } else {
        info.innerText = 'Select a bus to view availability';
    }
}
</script>

<?php include 'footer.php'; ?>