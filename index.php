<?php 
include 'db.php';
include 'header.php'; 

// Search Logic
$search = isset($_GET['search']) ? $_GET['search'] : "";
$sql = "SELECT * FROM products WHERE name LIKE '%$search%'";
?>

<style>
    /* LOCAL STYLES FOR INDEX PAGE */
    
    /* 1. POPUP STYLES (Same as before) */
    .popup-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.85); z-index: 9999999; display: none;
        align-items: center; justify-content: center; backdrop-filter: blur(5px);
    }
    .popup-content {
        background: linear-gradient(135deg, #ff416c, #ff4b2b);
        padding: 40px; border-radius: 20px; text-align: center; color: white;
        width: 90%; max-width: 450px; position: relative;
        box-shadow: 0 20px 50px rgba(0,0,0,0.5); border: 2px solid rgba(255,255,255,0.2);
        animation: dropIn 0.5s ease;
    }
    @keyframes dropIn { from {transform: translateY(-50px); opacity: 0;} to {transform: translateY(0); opacity: 1;} }
    .close-btn { position: absolute; top: 15px; right: 20px; font-size: 2rem; cursor: pointer; color: rgba(255,255,255,0.8); line-height: 20px; }
    .close-btn:hover { color: white; }
    .timer-box { display: flex; justify-content: center; gap: 15px; margin: 25px 0; }
    .time-unit { background: rgba(255,255,255,0.2); padding: 10px; border-radius: 10px; min-width: 70px; }
    .time-unit span { font-size: 1.8rem; font-weight: bold; display: block; }
    .time-unit small { font-size: 0.7rem; text-transform: uppercase; }

    /* 2. HERO SECTION (FIXED COLLAPSE ISSUE) */
    .home-hero {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
        height: 550px; /* Height thodi badhai */
        background-attachment: fixed; 
        background-position: center; 
        background-size: cover;
        display: flex; 
        align-items: center; 
        justify-content: center; 
        text-align: center; 
        color: white;
        padding: 20px;
    }
    
    .hero-content {
        display: flex;
        flex-direction: column; /* Ek ke niche ek */
        align-items: center;
        max-width: 800px;
    }

    .hero-content h1 { 
        font-size: 3.5rem; 
        margin-bottom: 20px; /* Title ke niche gap */
        line-height: 1.2;
        text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
    }
    
    .hero-content p {
        font-size: 1.3rem;
        color: #f1f1f1;
        margin-bottom: 50px; /* <--- YE HAI FIX (Button se doori) */
        line-height: 1.6;
    }

    /* 3. OTHER SECTIONS */
    .category-section { padding: 40px 20px; background: white; text-align: center; }
    .cat-grid { display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; margin-top: 30px; }
    .cat-icon { width: 80px; height: 80px; background: #f4f6f8; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #1e3c72; margin: 0 auto 10px auto; transition: 0.3s; }
    .cat-item:hover .cat-icon { background: #1e3c72; color: white; transform: rotate(360deg); }

    .testimonials { padding: 60px 20px; background: #f9f9f9; text-align: center; }
    .testi-grid { display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; margin-top: 30px; }
    .testi-card { background: white; padding: 30px; border-radius: 15px; width: 300px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: left; }
</style>

<div id="offerPopup" class="popup-overlay">
    <div class="popup-content">
        <span class="close-btn" onclick="closePopup()">&times;</span>
        <h2 style="font-size: 2rem;">⚡ Flash Sale!</h2>
        <p style="font-size: 1.1rem; opacity: 0.9;">Flat 20% OFF on all Arduino Kits.</p>
        
        <div class="timer-box">
            <div class="time-unit"><span id="hours">02</span><small>Hrs</small></div>
            <div class="time-unit"><span id="minutes">45</span><small>Mins</small></div>
            <div class="time-unit"><span id="seconds">30</span><small>Secs</small></div>
        </div>
        
        <button onclick="closePopup()" class="btn-hero" style="background:white; color:#ff416c; border:none; padding:12px 35px; cursor:pointer; font-weight:bold; box-shadow:0 5px 15px rgba(0,0,0,0.2);">Grab Deal</button>
    </div>
</div>

<div class="home-hero">
    <div class="hero-content">
        <h1>Innovation Starts Here</h1>
        <p>India's Most Trusted Store for Arduino, Raspberry Pi & Robotics.</p>
        
        <a href="#products" class="btn-hero" style="font-size: 1.1rem; padding: 15px 40px;">
            Start Building <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

<div class="category-section">
    <h2 class="section-title">Shop by Category</h2>
    <div class="cat-grid">
        <div class="cat-item"><div class="cat-icon"><i class="fas fa-microchip"></i></div><p>Arduino</p></div>
        <div class="cat-item"><div class="cat-icon"><i class="fab fa-raspberry-pi"></i></div><p>Raspberry Pi</p></div>
        <div class="cat-item"><div class="cat-icon"><i class="fas fa-wifi"></i></div><p>Sensors</p></div>
        <div class="cat-item"><div class="cat-icon"><i class="fas fa-robot"></i></div><p>Robotics</p></div>
    </div>
</div>

<div id="products" class="container">
    <h2 class="section-title">🔥 Trending Products</h2>
    <div class="products-container">
        <?php
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='product-card'>";
                if ($row['id'] % 2 == 0) echo "<span class='badge badge-sale'>Sale</span>";
                else echo "<span class='badge badge-new'>New</span>";
                
                echo "
                    <div class='img-box'>
                        <a href='product_details.php?id=".$row['id']."'>
                            <img src='images/".$row['image']."' alt='Product'>
                        </a>
                    </div>
                    <div class='details'>
                        <h3>".$row['name']."</h3>
                        <p class='price'>₹".$row['price']."</p>
                        <div style='display:flex; gap:10px; justify-content:center; margin-top:10px;'>
                            <a href='cart.php?action=add&id=".$row['id']."' class='btn-cart'><i class='fas fa-shopping-cart'></i> Add</a>
                            <a href='cart.php?action=buynow&id=".$row['id']."' class='btn-buy'><i class='fas fa-bolt'></i> Buy</a>
                        </div>
                    </div>
                </div>";
            }
        } else {
            echo "<p>No products found.</p>";
        }
        ?>
    </div>
</div>

<div class="testimonials">
    <h2 class="section-title">What Makers Say</h2>
    <div class="testi-grid">
        <div class="testi-card">
            <i class="fas fa-quote-left" style="color:#f59e0b;"></i>
            <p>"Best place to buy Arduino components. Delivery was super fast!"</p>
            <div class="user-info" style="display:flex; gap:10px; margin-top:10px;">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" style="width:40px; border-radius:50%;">
                <div><strong>Rahul Sharma</strong><br><small>Delhi</small></div>
            </div>
        </div>
        <div class="testi-card">
            <i class="fas fa-quote-left" style="color:#f59e0b;"></i>
            <p>"Everything worked perfectly. Highly recommended!"</p>
            <div class="user-info" style="display:flex; gap:10px; margin-top:10px;">
                <img src="https://randomuser.me/api/portraits/women/44.jpg" style="width:40px; border-radius:50%;">
                <div><strong>Priya Patel</strong><br><small>Mumbai</small></div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    window.addEventListener('load', function() {
        setTimeout(function() {
            var popup = document.getElementById('offerPopup');
            popup.style.display = 'flex'; 
        }, 1000);
        
        startTimer(7200, document.getElementById("hours"), document.getElementById("minutes"), document.getElementById("seconds"));
    });

    function closePopup() {
        document.getElementById('offerPopup').style.display = 'none';
    }

    function startTimer(duration, displayHours, displayMins, displaySecs) {
        var timer = duration, hours, minutes, seconds;
        setInterval(function () {
            hours = parseInt(timer / 3600, 10);
            minutes = parseInt((timer % 3600) / 60, 10);
            seconds = parseInt(timer % 60, 10);

            hours = hours < 10 ? "0" + hours : hours;
            minutes = minutes < 10 ? "0" + minutes : minutes;
            seconds = seconds < 10 ? "0" + seconds : seconds;

            displayHours.textContent = hours;
            displayMins.textContent = minutes;
            displaySecs.textContent = seconds;

            if (--timer < 0) timer = duration;
        }, 1000);
    }
</script>