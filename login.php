<?php
include 'db.php';
include 'header.php';

// --- LOGIN LOGIC ---
if (isset($_POST['login_btn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if ($password == $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            // Toast Logic ke liye URL me msg bhejo
            $redirect_url = ($row['role'] == 'admin') ? 'admin.php' : 'index.php';
            echo "<script>window.location.href='$redirect_url?msg=login';</script>";
            exit();
        } else {
            $error = "Incorrect Password!";
        }
    } else {
        $error = "Email not found!";
    }
}
?>

<style>
    /* LOCAL CSS FOR LOGIN PAGE ONLY */
    .login-wrapper {
        min-height: 80vh;
        display: flex;
        justify-content: center;
        align-items: center;
        /* Cool Gradient Background */
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 20px;
    }

    .login-card {
        background: white;
        width: 100%;
        max-width: 400px;
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        text-align: center;
        border: 1px solid rgba(255,255,255,0.5);
    }

    .login-header h2 {
        color: #1e3c72;
        font-weight: 700;
        margin-bottom: 5px;
    }
    .login-header p {
        color: #777;
        font-size: 0.9rem;
        margin-bottom: 30px;
    }

    /* Input Fields Styling */
    .input-group {
        position: relative;
        margin-bottom: 20px;
        text-align: left;
    }
    .input-group label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
        display: block;
    }
    .input-wrapper {
        position: relative;
    }
    .input-wrapper i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
    }
    .input-wrapper input {
        width: 100%;
        padding: 12px 15px 12px 40px; /* Left padding icon ke liye */
        border: 2px solid #eee;
        border-radius: 10px;
        outline: none;
        transition: 0.3s;
        font-family: 'Poppins', sans-serif;
    }
    .input-wrapper input:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 8px rgba(245, 158, 11, 0.2);
    }

    /* Error Box */
    .error-msg {
        background: #ffeded;
        color: #ff4757;
        padding: 10px;
        border-radius: 5px;
        font-size: 0.9rem;
        margin-bottom: 20px;
        border-left: 4px solid #ff4757;
    }

    /* Register Link */
    .register-link {
        margin-top: 20px;
        font-size: 0.9rem;
        color: #666;
    }
    .register-link a {
        color: #1e3c72;
        font-weight: bold;
        text-decoration: none;
    }
    .register-link a:hover { text-decoration: underline; }
</style>

<div class="login-wrapper">
    <div class="login-card">
        
        <div class="login-header">
            <div style="font-size: 3rem; color: #1e3c72; margin-bottom: 10px;">
                <i class="fas fa-user-circle"></i>
            </div>
            <h2>Welcome Back!</h2>
            <p>Login to continue shopping</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Email Address</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
            </div>

            <div class="input-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
            </div>

            <button type="submit" name="login_btn" class="btn-primary" style="width: 100%; padding: 12px; font-size: 1rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(30, 60, 114, 0.3);">
                Login Securely
            </button>
        </form>

        <div class="register-link">
            Don't have an account? <a href="register.php">Register Here</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>