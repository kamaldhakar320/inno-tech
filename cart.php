<?php
include 'db.php';
include 'header.php';

// Initialize Cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// --- ACTION 1: ADD TO CART (Toast Version) ---
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $id = $_GET['id'];
    if (!in_array($id, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $id;
    }
    // No Alert! Redirect back to where they came from with a success message
    // If referrer exists (product page), go there, else index
    $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
    
    // Clean URL to avoid stacking params
    $redirect = strtok($redirect, '?'); 
    
    header("Location: $redirect?msg=added");
    exit();
}

// --- ACTION 2: BUY NOW (Direct Checkout) ---
if (isset($_GET['action']) && $_GET['action'] == 'buynow' && isset($_GET['id'])) {
    $id = $_GET['id'];
    if (!in_array($id, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $id;
    }
    header("Location: checkout.php");
    exit();
}

// --- ACTION 3: REMOVE FROM CART ---
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $id = $_GET['id'];
    if (($key = array_search($id, $_SESSION['cart'])) !== false) {
        unset($_SESSION['cart'][$key]);
    }
    header("Location: cart.php?msg=removed");
    exit();
}
?>

<div class="container" style="margin-top: 40px; min-height: 60vh;">
    <h2 class="section-title">Your Shopping Cart</h2>

    <?php if(empty($_SESSION['cart'])): ?>
        <div style="text-align:center; padding: 80px 20px;">
            <i class="fas fa-shopping-cart" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
            <h3 style="color: #555;">Your cart is currently empty!</h3>
            <p style="color: #777;">Looks like you haven't added any electronic components yet.</p>
            <br>
            <a href="index.php" class="btn-hero" style="font-size:1rem; padding: 10px 30px;">Start Shopping</a>
        </div>
    <?php else: ?>
        
        <div class="cart-layout" style="display:flex; gap:30px; flex-wrap:wrap; justify-content:center;">
            
            <div class="card" style="flex:2; padding: 0; overflow: hidden; min-width: 300px;">
                <table style="margin: 0; width: 100%;">
                    <tr style="background:#1e3c72; color: white;">
                        <th style="padding: 15px;">Product</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    $total = 0;
                    $ids = implode(',', $_SESSION['cart']);
                    // Fetch only items that are in the cart
                    $sql = "SELECT * FROM products WHERE id IN ($ids)";
                    $result = $conn->query($sql);
                    
                    while($row = $result->fetch_assoc()):
                        $total += $row['price'];
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; display: flex; align-items: center; gap: 15px;">
                            <img src="images/<?php echo $row['image']; ?>" style="width: 60px; height: 60px; object-fit: contain; border-radius: 5px; border: 1px solid #eee;">
                            <span style="font-weight: 500; color: #333;"><?php echo $row['name']; ?></span>
                        </td>
                        <td style="color: #27ae60; font-weight:bold; font-size: 1.1rem;">₹<?php echo $row['price']; ?></td>
                        <td>
                            <a href="cart.php?action=remove&id=<?php echo $row['id']; ?>" style="color: #e74c3c; text-decoration: none; font-size: 0.9rem; font-weight: 500;">
                                <i class="fas fa-trash-alt"></i> Remove
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>

            <div class="card" style="flex:1; height:fit-content; min-width: 280px; position: sticky; top: 100px;">
                <h3 style="color: #1e3c72; margin-top: 0;">Cart Summary</h3>
                <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>Total Items:</span>
                    <strong><?php echo count($_SESSION['cart']); ?></strong>
                </div>
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 1.2rem;">
                    <span>Total Amount:</span>
                    <strong style="color: #27ae60;">₹<?php echo $total; ?></strong>
                </div>

                <a href="checkout.php" class="btn-primary" style="display:block; text-align:center; padding: 12px; font-size: 1.1rem; box-shadow: 0 4px 10px rgba(30, 60, 114, 0.3);">
                    Proceed to Checkout <i class="fas fa-arrow-right"></i>
                </a>
                
                <br>
                <a href="index.php" style="display: block; text-align: center; color: #555; text-decoration: none; font-size: 0.9rem;">
                    <i class="fas fa-arrow-left"></i> Continue Shopping
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>