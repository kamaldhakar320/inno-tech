<?php
include 'db.php';
include 'header.php';

// Security & Cart Checks
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}
if (empty($_SESSION['cart'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

// Calculate Total
$total = 0;
$ids = implode(',', $_SESSION['cart']);
$sql = "SELECT * FROM products WHERE id IN ($ids)";
$result = $conn->query($sql);
$cart_items = [];
while($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total += $row['price'];
}

// Order Logic
if (isset($_POST['place_order'])) {
    $user_id = $_SESSION['user_id'];
    $address = $_POST['address'];
    
    foreach ($_SESSION['cart'] as $p_id) {
        $sql = "INSERT INTO orders (user_id, product_id, address, status) VALUES ('$user_id', '$p_id', '$address', 'Processing')";
        $conn->query($sql);
    }
    unset($_SESSION['cart']);
    echo "<script>window.location.href='my_orders.php';</script>";
}
?>

<style>
    /* --- FIXING THE UI ISSUES --- */

    .checkout-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        margin-top: 20px;
        align-items: flex-start;
    }

    .checkout-form-section { flex: 2; min-width: 300px; }
    .checkout-summary-section { flex: 1; min-width: 280px; position: sticky; top: 100px; }

    /* CARD DESIGN */
    .checkout-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border: 1px solid #eee;
        margin-bottom: 25px;
    }

    .section-head {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e3c72;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 2px solid #f59e0b;
        padding-bottom: 10px;
        display: inline-block;
    }

    /* FIX 1: ADDRESS INPUT (Full Width & Stacked) */
    .input-group {
        display: flex;
        flex-direction: column; /* Upar neeche karega */
        gap: 10px;
    }
    .input-group label {
        font-weight: 600;
        color: #444;
    }
    .input-group textarea {
        width: 100%; /* Box ko pura failayega */
        padding: 12px;
        border: 2px solid #eee;
        border-radius: 8px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        resize: none;
        outline: none;
        transition: 0.3s;
    }
    .input-group textarea:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 5px rgba(245, 158, 11, 0.2);
    }

    /* PAYMENT CARDS */
    .payment-options { display: flex; gap: 15px; margin-top: 10px; }
    .payment-card {
        flex: 1;
        border: 2px solid #eee;
        padding: 15px;
        border-radius: 10px;
        cursor: pointer;
        position: relative;
        transition: 0.3s;
    }
    .payment-card:hover { border-color: #f59e0b; }
    .payment-card input { position: absolute; opacity: 0; }
    .payment-card input:checked + div { color: #f59e0b; font-weight: bold; }

    /* FIX 2: PLACE ORDER BUTTON (Force Styling) */
    .btn-place-order {
        width: 100%;
        background: linear-gradient(45deg, #1e3c72, #2a5298) !important; /* Force Blue Gradient */
        color: white !important;
        border: none !important;
        padding: 15px;
        font-size: 1.1rem;
        font-weight: bold;
        border-radius: 50px;
        cursor: pointer;
        margin-top: 15px;
        box-shadow: 0 5px 15px rgba(30, 60, 114, 0.3);
        transition: 0.3s;
        display: block;
    }
    .btn-place-order:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(30, 60, 114, 0.4);
    }

    /* Order Items List */
    .item-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px dashed #eee;
        color: #555;
        font-size: 0.9rem;
    }
</style>

<div class="container" style="margin-top: 30px;">
    <h2 class="section-title">Secure Checkout</h2>

    <form method="POST" class="checkout-wrapper">
        
        <div class="checkout-form-section">
            
            <div class="checkout-card">
                <div class="section-head"><i class="fas fa-map-marker-alt"></i> Shipping Address</div>
                
                <div class="input-group">
                    <label>Enter Delivery Location</label>
                    <textarea name="address" rows="3" placeholder="House No, Street, City, Pincode..." required></textarea>
                </div>
            </div>

            <div class="checkout-card">
                <div class="section-head"><i class="fas fa-wallet"></i> Payment Method</div>
                <div class="payment-options">
                    <label class="payment-card" style="border-color: #27ae60; background: #f0fff4;">
                        <input type="radio" name="payment" value="cod" checked>
                        <div style="text-align:center;">
                            <i class="fas fa-money-bill-wave" style="font-size:1.5rem; color:#27ae60;"></i><br>
                            Cash on Delivery
                        </div>
                    </label>
                    <label class="payment-card" style="opacity: 0.6; cursor: not-allowed; background: #f9f9f9;">
                        <input type="radio" name="payment" disabled>
                        <div style="text-align:center;">
                            <i class="fas fa-credit-card" style="font-size:1.5rem; color:#888;"></i><br>
                            Online (N/A)
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <div class="checkout-summary-section">
            <div class="checkout-card">
                <div class="section-head"><i class="fas fa-shopping-bag"></i> Order Summary</div>
                
                <div style="max-height: 200px; overflow-y: auto; margin-bottom: 15px;">
                    <?php foreach($cart_items as $item): ?>
                        <div class="item-row">
                            <span><?php echo $item['name']; ?></span>
                            <span>₹<?php echo $item['price']; ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <hr style="margin: 15px 0; border:0; border-top:1px solid #ddd;">
                
                <div style="display: flex; justify-content: space-between; font-size: 1.3rem; font-weight: bold; margin-bottom: 20px;">
                    <span>Total</span>
                    <span style="color: #27ae60;">₹<?php echo $total; ?></span>
                </div>

                <button type="submit" name="place_order" class="btn-place-order">
                    Place Order Now <i class="fas fa-arrow-right"></i>
                </button>
                
                <p style="text-align:center; font-size:0.8rem; color:#888; margin-top:15px;">
                    <i class="fas fa-lock"></i> 100% Safe & Secure
                </p>
            </div>
        </div>

    </form>
</div>

<?php include 'footer.php'; ?>