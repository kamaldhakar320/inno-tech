<?php
include 'header.php';

// Handle Form Submit
if(isset($_POST['send_msg'])){
    // Real website me yahan mail() function use hota hai
    echo "<script>alert('Message Sent Successfully! We will contact you soon. 🚀');</script>";
}
?>

<style>
    /* LOCAL CSS FOR CONTACT PAGE */

    /* 1. Hero Section (Banner) */
    .contact-hero {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1423666639041-f142fcb9449f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
        height: 300px;
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        margin-bottom: 50px;
    }
    .contact-hero h1 { font-size: 3rem; margin-bottom: 5px; }
    .contact-hero p { font-size: 1.1rem; color: #ddd; }

    /* 2. Main Container (Centers the content) */
    .contact-container {
        max-width: 1000px; /* Content jyada faila hua nahi hoga */
        margin: 0 auto;    /* Beech me layega */
        padding: 0 20px;
    }

    /* 3. Split Layout (Form + Info) */
    .contact-wrapper {
        display: flex;
        flex-wrap: wrap;
        background: white;
        border-radius: 15px;
        overflow: hidden; /* Corners round rakhne ke liye */
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    /* Left Side: Form */
    .contact-form {
        flex: 3; /* Jyada jagah lega */
        padding: 40px;
    }
    .contact-form h2 { color: #1e3c72; margin-bottom: 20px; }
    
    .input-box { margin-bottom: 20px; }
    .input-box label { font-weight: 600; color: #555; display: block; margin-bottom: 5px; }
    .input-box input, .input-box textarea {
        width: 100%;
        padding: 12px;
        border: 2px solid #eee;
        border-radius: 8px;
        outline: none;
        transition: 0.3s;
        font-family: 'Poppins', sans-serif;
    }
    .input-box input:focus, .input-box textarea:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 5px rgba(245, 158, 11, 0.2);
    }

    /* Right Side: Info Card */
    .contact-info {
        flex: 2; /* Kam jagah lega */
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); /* Dark Blue Theme */
        color: white;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .contact-info h3 { font-size: 1.5rem; margin-bottom: 20px; border-bottom: 2px solid #f59e0b; display: inline-block; padding-bottom: 10px; }
    
    .info-item { display: flex; align-items: flex-start; gap: 15px; margin-bottom: 25px; }
    .info-item i { font-size: 1.2rem; color: #f59e0b; margin-top: 5px; }
    .info-item p { margin: 0; line-height: 1.6; font-size: 0.95rem; }

    /* Social Icons */
    .social-links { margin-top: auto; }
    .social-links a {
        display: inline-flex;
        align-items: center; justify-content: center;
        width: 40px; height: 40px;
        background: rgba(255,255,255,0.1);
        color: white;
        border-radius: 50%;
        text-decoration: none;
        margin-right: 10px;
        transition: 0.3s;
    }
    .social-links a:hover { background: #f59e0b; transform: translateY(-3px); }

</style>

<div class="contact-hero">
    <div>
        <h1>Get in Touch</h1>
        <p>Have a question about your project? We are here to help.</p>
    </div>
</div>

<div class="contact-container">
    <div class="contact-wrapper">
        
        <div class="contact-form">
            <h2>Send us a Message</h2>
            <form method="POST">
                <div class="input-box">
                    <label>Your Name</label>
                    <input type="text" name="name" placeholder="John Doe" required>
                </div>
                
                <div class="input-box">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="john@example.com" required>
                </div>

                <div class="input-box">
                    <label>Message</label>
                    <textarea name="message" rows="5" placeholder="How can we help you?" required></textarea>
                </div>

                <button type="submit" name="send_msg" class="btn-primary" style="padding:12px 30px; font-size:1rem; width:100%;">
                    Send Message <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>

        <div class="contact-info">
            <h3>Contact Information</h3>
            
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <p><strong>Head Office:</strong><br>123, Tech Park, Malviya Nagar,<br>Jaipur, Rajasthan - 302017</p>
            </div>

            <div class="info-item">
                <i class="fas fa-phone-alt"></i>
                <p><strong>Phone:</strong><br>+91 98765 43210</p>
            </div>

            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <p><strong>Email:</strong><br>support@innotech.com</p>
            </div>

            <div class="social-links">
                <p style="margin-bottom:15px; font-weight:bold;">Follow us:</p>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>