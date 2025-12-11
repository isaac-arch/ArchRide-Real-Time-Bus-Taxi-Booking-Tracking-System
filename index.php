<?php include("header.php"); ?>
<?php include("db.php"); ?>

<!-- HERO SECTION -->
<div style="width:100%; padding:60px 0; text-align:center; background:white;">
    <h1 style="font-size:35px; color:#1A73E8; margin-bottom:10px;">Welcome to ArchRide</h1>
    <p style="font-size:18px; color:#333; margin-bottom:25px;">
        Book buses, track drivers, and travel safely — Real-time and reliable.
    </p>

    <a href="booking.php" 
        style="padding:12px 25px; background:#1A73E8; color:white; text-decoration:none; font-size:18px; border-radius:4px;">
        Book a Ride
    </a>
</div>


<!-- ROUTES SECTION -->
<div style="padding:40px 20px;">
    <h2 style="text-align:center; color:#1A73E8;">Popular Routes</h2>

    <div style="display:flex; justify-content:center; flex-wrap:wrap; margin-top:20px;">

        <div class="route-card">
            <h3>Lagos → Ibadan</h3>
            <p>₦3,500 | 15 Available Buses</p>
        </div>

        <div class="route-card">
            <h3>Abuja → Kaduna</h3>
            <p>₦4,000 | 8 Available Buses</p>
        </div>

        <div class="route-card">
            <h3>Benin → Lagos</h3>
            <p>₦5,200 | 12 Available Buses</p>
        </div>

    </div>
</div>


<!-- TRACKING INFORMATION -->
<div style="padding:50px 20px; background:white;">
    <h2 style="text-align:center; color:#1A73E8;">Real-Time GPS Tracking</h2>
    <p style="text-align:center; font-size:16px;">
        Track buses in real-time using simulated GPS routes.
    </p>

    <div style="text-align:center; margin-top:20px;">
        <a href="track.php" 
        style="padding:12px 25px; background:#1A73E8; color:white; text-decoration:none; font-size:18px; border-radius:4px;">
            Track a Bus
        </a>
    </div>
</div>

<?php include("footer.php"); ?>