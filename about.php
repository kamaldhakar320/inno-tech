<?php
include 'header.php';
?>

<style>
    /* LOCAL CSS FOR ABOUT PAGE */
    
    /* Hero Section (Banner) */
    .about-hero {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
        height: 350px;
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        margin-bottom: 50px;
    }
    
    .about-hero h1 { font-size: 3rem; margin-bottom: 10px; }
    .about-hero p { font-size: 1.2rem; color: #ddd; max-width: 600px; }

    /* Content Wrapper (Fixes the Wall Touching Issue) */
    .about-container {
        max-width: 1000px; /* Content jyada faila hua nahi hoga */
        margin: 0 auto;    /* Beech me layega */
        padding: 0 20px;   /* Mobile me bhi wall se gap rahega */
    }

    /* Story Section */
    .story-section {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        margin-bottom: 50px;
        text-align: center;
    }
    .story-section h2 { color: #1e3c72; margin-bottom: 20px; font-size: 2rem; }
    .story-section p { color: #555; line-height: 1.8; font-size: 1.05rem; margin-bottom: 20px; }

    /* Features Grid (Cards) */
    .features-grid {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
        justify-content: center;
        margin-bottom: 50px;
    }

    .feature-card {
        flex: 1;
        min-width: 250px;
        background: white;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: 0.3s;
        border-top: 4px solid #f59e0b; /* Orange Top Border */
    }
    .feature-card:hover { transform: translateY(-10px); }

    .feature-card i { font-size: 2.5rem; color: #1e3c72; margin-bottom: 20px; }
    .feature-card h3 { margin-bottom: 10px; color: #333; }
    .feature-card p { color: #666; font-size: 0.9rem; line-height: 1.6; }

</style>

<div class="about-hero">
    <div>
        <h1>About InnoTech</h1>
        <p>Empowering students, engineers, and makers with high-quality electronic components.</p>
    </div>
</div>

<div class="about-container">
    
    <div class="story-section">
        <h2>Who We Are</h2>
        <p>
            Started in 2025, <strong>InnoTech Store</strong> was built with a simple mission: to make electronics accessible to everyone in India. 
            Whether you are a student working on a college project, a hobbyist building a robot, or a professional engineer, 
            we have the right tools for you.
        </p>
        <p>
            We believe that innovation shouldn't be expensive. That's why we provide <strong>Arduino, Raspberry Pi, Sensors, and Motors</strong> 
            at the most affordable prices with super-fast delivery.
        </p>
    </div>

    <h2 style="text-align:center; color:#1e3c72; margin-bottom:30px; font-size:2rem;">Why Choose Us?</h2>
    
    <div class="features-grid">
        <div class="feature-card">
            <i class="fas fa-medal"></i>
            <h3>Original Products</h3>
            <p>We guarantee 100% authentic components. No fake parts, only quality that you can trust for your projects.</p>
        </div>

        <div class="feature-card">
            <i class="fas fa-shipping-fast"></i>
            <h3>Fast Delivery</h3>
            <p>We ship across India. Order today and get your components delivered safely to your doorstep within 3-4 days.</p>
        </div>

        <div class="feature-card">
            <i class="fas fa-headset"></i>
            <h3>Expert Support</h3>
            <p>Stuck on a project? Our team of engineers is here to help you choose the right components.</p>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>