<?php
include 'header.php';
include 'db.php';

// Accept either driver id or route param
$driver_id = intval($_GET['driver'] ?? 0);
$route = trim($_GET['route'] ?? '');

$drivers = mysqli_query($conn, "SELECT id, name, bus_name, plate_number, route, status FROM drivers ORDER BY route, name");

?>
<div style="max-width:1000px;margin:20px auto;padding:12px;">
    <h2 style="color:#1A73E8;">Track Bus (Simulated GPS)</h2>
    <p class="small">This is a JavaScript simulation to visualize movement along a route for demo purposes.</p>

    <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="width:320px;min-width:260px;">
            <div style="background:#fff;padding:12px;border-radius:8px;border:1px solid #eee;">
                <label>Select a bus to simulate tracking</label>
                <select id="driverSelect" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:6px;margin-top:8px" onchange="startSim()">
                    <option value="">-- Choose bus --</option>
                    <?php while($d = mysqli_fetch_assoc($drivers)): ?>
                        <option value="<?=intval($d['id'])?>" data-route="<?=htmlspecialchars($d['route'])?>">
                            <?=htmlspecialchars($d['route'].' - '.$d['bus_name'].' ('.$d['plate_number'].')')?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <div style="margin-top:12px">
                    <label>Speed (simulated)</label>
                    <input id="speedRange" type="range" min="1" max="8" value="3" style="width:100%">
                </div>

                <div style="margin-top:12px;text-align:center">
                    <button onclick="startSim()" style="background:#1A73E8;color:#fff;padding:8px 12px;border:none;border-radius:6px;cursor:pointer">Start</button>
                    <button onclick="stopSim()" style="margin-left:8px;background:#eee;padding:8px 12px;border:none;border-radius:6px;cursor:pointer">Stop</button>
                </div>
            </div>
        </div>

        <div style="flex:1;min-width:320px;">
            <div style="background:#fff;padding:12px;border-radius:8px;border:1px solid #eee;">
                <div id="mapMock" style="width:100%;height:420px;background:linear-gradient(#e6f7ff,#dfefff);border-radius:6px;position:relative;overflow:hidden">
                    <!-- marker will be placed here -->
                </div>
                <div style="margin-top:8px;color:#666" id="simStatus">No simulation running</div>
            </div>
        </div>
    </div>
</div>

<script>
// Fake GPS simulation for demo.
// Predefined route coordinates (x,y) inside the map div (percent positions).
const ROUTE_PATHS = {
    "Lagos → Ibadan": [
        {x:5, y:10}, {x:15,y:20}, {x:30,y:35}, {x:50,y:48}, {x:70,y:60}, {x:85,y:75}
    ],
    "Abuja → Kaduna": [
        {x:10,y:15}, {x:25,y:30}, {x:40,y:45}, {x:60,y:55}, {x:80,y:70}
    ],
    "Benin → Lagos": [
        {x:5,y:20}, {x:20,y:30}, {x:40,y:45}, {x:60,y:58}, {x:80,y:72}
    ]
};

// marker and sim state
let simInterval = null;
let currentPath = [];
let currentIndex = 0;
let markerEl = null;

function createMarker(){
    const map = document.getElementById('mapMock');
    markerEl = document.createElement('div');
    markerEl.style.width = '24px';
    markerEl.style.height = '24px';
    markerEl.style.borderRadius = '50%';
    markerEl.style.background = '#ff4d4f';
    markerEl.style.position = 'absolute';
    markerEl.style.transform = 'translate(-50%,-50%)';
    markerEl.style.boxShadow = '0 0 8px rgba(0,0,0,0.2)';
    map.appendChild(markerEl);
}

function startSim(){
    stopSim();
    const sel = document.getElementById('driverSelect');
    const opt = sel.options[sel.selectedIndex];
    if(!opt || !opt.value) {
        alert('Choose a bus first');
        return;
    }
    const routeName = opt.getAttribute('data-route');
    currentPath = ROUTE_PATHS[routeName] || [];
    if(currentPath.length === 0){
        document.getElementById('simStatus').innerText = 'No path defined for this route. Showing default demo path.';
        currentPath = [{x:10,y:10},{x:30,y:30},{x:60,y:50},{x:80,y:75}];
    }
    currentIndex = 0;
    if(!markerEl) createMarker();
    moveMarkerTo(currentPath[0]);
    const speed = parseInt(document.getElementById('speedRange').value,10);
    const delay = Math.max(200, 1000 - (speed * 120)); // faster -> smaller delay
    document.getElementById('simStatus').innerText = 'Simulation running. Route: ' + routeName;
    simInterval = setInterval(()=> {
        currentIndex++;
        if(currentIndex >= currentPath.length) currentIndex = 0; // loop
        moveMarkerTo(currentPath[currentIndex]);
    }, delay);
}

function stopSim(){
    if(simInterval) clearInterval(simInterval);
    simInterval = null;
    document.getElementById('simStatus').innerText = 'Simulation stopped';
}

function moveMarkerTo(pt){
    const map = document.getElementById('mapMock');
    const w = map.clientWidth;
    const h = map.clientHeight;
    const left = (pt.x / 100) * w;
    const top = (pt.y / 100) * h;
    if(!markerEl) createMarker();
    markerEl.style.left = left + 'px';
    markerEl.style.top = top + 'px';
}
</script>

<?php include 'footer.php'; ?>