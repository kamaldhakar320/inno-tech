<?php
include 'db.php';
include 'header.php'; // Professional Header Add kiya

if (isset($_POST['register_btn'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password']; 

    // 1. Check if email already exists
    $check = $conn->query("SELECT email FROM users WHERE email='$email'");
    
    if ($check->num_rows > 0) {
        // Error message using JS alert
        echo "<script>alert('This Email is already registered! Please Login.');</script>";
    } else {
        // 2. Insert User with role='customer'
        // Note: Password hash nahi use kar rahe kyunki purana login logic simple password mangta hai
        $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', 'customer')";
        
        if ($conn->query($sql) === TRUE) {
            // Success Message and Redirect
            echo "<script>
                alert('Account Created Successfully! Please Login.');
                window.location.href='login.php';
            </script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    }
}
?>

<div class="container" style="display:flex; justify-content:center; align-items:center; min-height:80vh;">
    <div class="card" style="width:400px; padding:30px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
        
        <h2 style="text-align:center; color:#1e3c72; margin-bottom:20px;">Create Account</h2>
        
        <form method="POST">
            <label style="font-weight:bold;">Full Name</label>
            <input type="text" name="name" placeholder="Enter your full name" required>

            <label style="font-weight:bold;">Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label style="font-weight:bold;">Password</label>
            <input type="password" name="password" placeholder="Create a password" required>

            <button type="submit" name="register_btn" class="btn-primary" style="width:100%; margin-top:10px;">Register Now</button>
            
            <p style="text-align:center; margin-top:20px;">
                Already have an account? <a href="login.php" style="color:#f59e0b; font-weight:bold;">Login here</a>
            </p>
        </form>
    </div>
</div>

<?php include 'footer.php'; // Footer Add kiya ?>