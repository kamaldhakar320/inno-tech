<footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>InnoTech Store</h3>
                <p>We provide original Arduino, Raspberry Pi, Sensors, and Robotics parts at the best price in India. Build your dream project with us.</p>
            </div>

            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="my_orders.php">My Orders</a></li>
                    <li><a href="contact.php">Contact Support</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> Jaipur, Rajasthan, India</p>
                <p><i class="fas fa-phone"></i> +91 98765 43210</p>
                <p><i class="fas fa-envelope"></i> support@innotech.com</p>
            </div>

            <div class="footer-section">
                <h3>Follow Us</h3>
                <div style="font-size: 1.5rem; display: flex; gap: 15px; margin-top: 15px;">
                    <a href="#"><i class="fab fa-facebook" style="color:#3b5998;"></i></a>
                    <a href="#"><i class="fab fa-instagram" style="color:#e1306c;"></i></a>
                    <a href="#"><i class="fab fa-youtube" style="color:#ff0000;"></i></a>
                    <a href="#"><i class="fab fa-linkedin" style="color:#0077b5;"></i></a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; 2025 InnoTech Electronics | Designed with ❤️ in India
        </div>
    </footer>
    <div id="toast"><i class="fas fa-check-circle" style="color:#2ecc71;"></i> <span id="toast-msg">Success!</span></div>

<script>
    // URL se message check karne ka magic function
    function checkToast() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('msg')) {
            const msg = urlParams.get('msg');
            const toast = document.getElementById("toast");
            const toastMsg = document.getElementById("toast-msg");
            
            // Message set karo
            if(msg === 'added') toastMsg.innerText = "Item added to Cart!";
            else if(msg === 'removed') toastMsg.innerText = "Item removed from Cart!";
            else if(msg === 'login') toastMsg.innerText = "Logged in Successfully!";
            
            // Toast dikhao
            toast.className = "show";
            
            // 3 second baad hata do
            setTimeout(function(){ toast.className = toast.className.replace("show", ""); }, 3000);
            
            // URL saaf karo (taki refresh karne par wapis na aaye)
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    }
    // Page load hote hi check karo
    window.onload = checkToast;
</script>
</body>
</html>
</body>
</html>