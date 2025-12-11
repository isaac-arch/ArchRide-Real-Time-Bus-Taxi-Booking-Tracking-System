<?php
include 'header.php';
include 'db.php';

$msg = '';
// handle add driver form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
        $bus_name = mysqli_real_escape_string($conn, trim($_POST['bus_name'] ?? ''));
        $plate = mysqli_real_escape_string($conn, trim($_POST['plate'] ?? ''));
        $total = intval($_POST['total_seats'] ?? 20);
        $route = mysqli_real_escape_string($conn, trim($_POST['route'] ?? ''));
        if ($name && $bus_name) {
            mysqli_query($conn, "INSERT INTO drivers (name,bus_name,plate_number,total_seats,available_seats,route,status) VALUES ('$name','$bus_name','$plate',$total,$total,'$route','on route')");
            $msg = "Driver added successfully.";
        } else $msg = "Name and bus name required.";
    } elseif ($action === 'update') {
        $id = intval($_POST['driver_id'] ?? 0);
        $available = intval($_POST['available_seats'] ?? 0);
        $route = mysqli_real_escape_string($conn, trim($_POST['route'] ?? ''));
        $status = mysqli_real_escape_string($conn, trim($_POST['status'] ?? ''));
        if ($id) {
            mysqli_query($conn, "UPDATE drivers SET available_seats=$available, route='$route', status='$status', last_update = NOW() WHERE id=$id");
            $msg = "Driver updated.";
        } else $msg = "Choose a driver to update.";
    }
}

// fetch list
$drivers = mysqli_query($conn, "SELECT * FROM drivers ORDER BY id DESC");
?>
<div style="max-width:1000px;margin:20px auto;padding:12px;">
    <h2 style="color:#1A73E8;">Driver Panel</h2>
    <?php if($msg): ?>
        <div style="background:#e6f7ff;border:1px solid #b7e6ff;padding:10px;border-radius:6px;margin-bottom:12px;"><?=htmlspecialchars($msg)?></div>
    <?php endif; ?>

    <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <!-- Add driver -->
        <div style="flex:1;min-width:320px;">
            <div style="background:#fff;padding:12px;border-radius:8px;border:1px solid #eee;">
                <h3>Add New Driver / Bus</h3>
                <form method="post">
                    <input type="hidden" name="action" value="add">
                    <label>Name</label><input name="name" style="width:100%;padding:8px;margin-bottom:8px">
                    <label>Bus name</label><input name="bus_name" style="width:100%;padding:8px;margin-bottom:8px">
                    <label>Plate number</label><input name="plate" style="width:100%;padding:8px;margin-bottom:8px">
                    <label>Total seats</label><input name="total_seats" type="number" value="20" style="width:120px;padding:8px;margin-bottom:8px">
                    <label>Route</label><input name="route" placeholder="e.g Lagos → Ibadan" style="width:100%;padding:8px;margin-bottom:8px">
                    <div><button type="submit" style="background:#1A73E8;color:#fff;padding:8px 10px;border-radius:6px;border:none">Add Driver</button></div>
                </form>
            </div>
        </div>

        <!-- Update driver -->
        <div style="flex:1;min-width:320px;">
            <div style="background:#fff;padding:12px;border-radius:8px;border:1px solid #eee;">
                <h3>Update Driver</h3>
                <form method="post">
                    <input type="hidden" name="action" value="update">
                    <label>Select driver</label>
                    <select name="driver_id" style="width:100%;padding:8px;margin-bottom:8px">
                        <option value="">-- pick driver --</option>
                        <?php
                        mysqli_data_seek($drivers,0);
                        while($d = mysqli_fetch_assoc($drivers)){
                            echo '<option value="'.intval($d['id']).'">'.htmlspecialchars($d['route'].' - '.$d['bus_name'].' ('.$d['plate_number'].') - Avail: '.intval($d['available_seats']).'').'</option>';
                        }
                        ?>
                    </select>
                    <label>Available seats</label>
                    <input name="available_seats" type="number" value="0" style="width:120px;padding:8px;margin-bottom:8px">
                    <label>Route</label><input name="route" style="width:100%;padding:8px;margin-bottom:8px">
                    <label>Status</label>
                    <select name="status" style="width:100%;padding:8px;margin-bottom:8px">
                        <option value="on route">On route</option>
                        <option value="boarding">Boarding</option>
                        <option value="arrived">Arrived</option>
                        <option value="offline">Offline</option>
                    </select>
                    <div><button type="submit" style="background:#1A73E8;color:#fff;padding:8px 10px;border-radius:6px;border:none">Update Driver</button></div>
                </form>
            </div>
        </div>
    </div>

    <!-- current drivers list -->
    <div style="margin-top:14px;background:#fff;padding:12px;border-radius:8px;border:1px solid #eee;">
        <h3>All Drivers</h3>
        <div style="overflow:auto">
        <table style="width:100%;border-collapse:collapse">
            <thead style="background:#fafafa"><tr><th style="padding:8px">ID</th><th>Driver</th><th>Bus</th><th>Route</th><th>Seats</th><th>Status</th><th>Last update</th></tr></thead>
            <tbody>
                <?php
                mysqli_data_seek($drivers,0);
                while($d = mysqli_fetch_assoc($drivers)){
                    echo '<tr style="border-bottom:1px solid #f4f4f4">';
                    echo '<td style="padding:8px">'.intval($d['id']).'</td>';
                    echo '<td>'.htmlspecialchars($d['name']).'</td>';
                    echo '<td>'.htmlspecialchars($d['bus_name']).' ('.htmlspecialchars($d['plate_number']).')</td>';
                    echo '<td>'.htmlspecialchars($d['route']).'</td>';
                    echo '<td>'.intval($d['available_seats']).'/'.intval($d['total_seats']).'</td>';
                    echo '<td>'.htmlspecialchars($d['status']).'</td>';
                    echo '<td>'.htmlspecialchars($d['last_update']).'</td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>