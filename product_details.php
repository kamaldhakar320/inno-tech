<?php
include 'db.php';
include 'header.php';

// Get Product ID
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $sql = "SELECT * FROM products WHERE id = $product_id";
    $result = $conn->query($sql);
    $product = $result->fetch_assoc();
} else {
    echo "<script>window.location.href='index.php';</script>";
}

// Handle Reviews
if (isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please Login to write a review');</script>";
    } else {
        $user_id = $_SESSION['user_id'];
        $rating = $_POST['rating'];
        $comment = $_POST['comment'];
        $conn->query("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES ('$product_id', '$user_id', '$rating', '$comment')");
        echo "<script>window.location.href='product_details.php?id=$product_id';</script>";
    }
}
?>

<div class="container" style="margin-top:40px;">
    
    <div class="product-detail-card" style="display:flex; gap:40px; background:white; padding:30px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); flex-wrap: wrap;">
        
        <div style="flex:1; text-align:center; min-width: 300px;">
            <img src="images/<?php echo $product['image']; ?>" style="max-width:100%; height:350px; object-fit:contain;">
        </div>

        <div style="flex:1; min-width: 300px;">
            <h1 style="color:#1e3c72; margin-top:0;"><?php echo $product['name']; ?></h1>
            <h2 style="color:#27ae60; font-size:2rem; margin:10px 0;">₹<?php echo $product['price']; ?></h2>
            
            <p style="color:#555; line-height:1.6; font-size:1.1rem;">
                <?php echo $product['description'] ? $product['description'] : "High quality electronic component for your projects. Tested and verified."; ?>
            </p>
            
            <hr style="border:0; border-top:1px solid #eee; margin:20px 0;">

            <div style="display:flex; gap:15px; margin-top:20px;">
                <a href="cart.php?action=add&id=<?php echo $product['id']; ?>" class="btn-cart" style="padding:12px 25px; font-size:1.1rem;">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </a>
                
                <a href="cart.php?action=buynow&id=<?php echo $product['id']; ?>" class="btn-buy" style="padding:12px 25px; font-size:1.1rem;">
                    <i class="fas fa-bolt"></i> Buy Now
                </a>
            </div>
        </div>
    </div>

    <div style="margin-top:40px; background:white; padding:30px; border-radius:10px; margin-bottom: 50px;">
        <h3>Customer Reviews</h3>
        <hr>

        <div class="reviews-list">
            <?php
            $rev_sql = "SELECT reviews.*, users.name FROM reviews JOIN users ON reviews.user_id = users.id WHERE product_id = $product_id ORDER BY id DESC";
            $rev_res = $conn->query($rev_sql);

            if ($rev_res->num_rows > 0) {
                while($row = $rev_res->fetch_assoc()) {
                    $stars = str_repeat("⭐", $row['rating']);
                    echo "<div style='border-bottom:1px solid #eee; padding:15px 0;'>
                        <div style='display:flex; align-items:center; gap:10px;'>
                            <strong style='font-size:1.1rem;'>".$row['name']."</strong>
                            <span style='font-size:0.9rem;'>".$stars."</span>
                        </div>
                        <p style='color:#444; margin-top:5px;'>".$row['comment']."</p>
                        <small style='color:#888;'>Posted on: ".date('d M Y', strtotime($row['created_at']))."</small>
                    </div>";
                }
            } else {
                echo "<p style='color:gray;'>No reviews yet. Be the first to share your thoughts!</p>";
            }
            ?>
        </div>

        <div style="margin-top:30px; background:#f8f9fa; padding:20px; border-radius:8px;">
            <h4>Write a Review</h4>
            <form method="POST">
                <label>Rate this product:</label>
                <select name="rating" style="padding:8px; margin-left:10px; border-radius:5px;">
                    <option value="5">5 ⭐ Excellent</option>
                    <option value="4">4 ⭐ Good</option>
                    <option value="3">3 ⭐ Average</option>
                    <option value="2">2 ⭐ Poor</option>
                    <option value="1">1 ⭐ Bad</option>
                </select>
                <br><br>
                <textarea name="comment" placeholder="Tell us about your experience..." style="width:100%; height:80px; padding:10px; border-radius:5px; border:1px solid #ccc;" required></textarea>
                <button type="submit" name="submit_review" class="btn-primary" style="margin-top:15px;">Submit Review</button>
            </form>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>