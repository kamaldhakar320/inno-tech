<?php
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

// Handle Profile Update
if (isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    
    // Image Upload Logic
    if (!empty($_FILES['profile_pic']['name'])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["profile_pic"]["name"]);
        move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file);
        
        // Update DB with image
        $sql = "UPDATE users SET name='$name', profile_pic='$target_file' WHERE id='$user_id'";
    } else {
        // Update DB without image
        $sql = "UPDATE users SET name='$name' WHERE id='$user_id'";
    }

    if ($conn->query($sql) === TRUE) {
        $msg = "Profile updated successfully!";
    }
}

// Fetch current user data
$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<body>
    <h2>User Profile</h2>
    <p style="color:green"><?php echo $msg; ?></p>
    
    <img src="<?php echo $user['profile_pic']; ?>" width="100" height="100" style="border-radius:50%"><br>

    <form method="POST" enctype="multipart/form-data">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo $user['name']; ?>"><br><br>
        
        <label>Update Profile Picture:</label><br>
        <input type="file" name="profile_pic"><br><br>
        
        <button type="submit" name="update_profile">Update Profile</button>
    </form>
</body>
</html>