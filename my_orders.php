<?php
include 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<div class="container" style="margin-top:40px; min-height:60vh;">
    <h2 class="section-title">My Orders</h2>

    <div class="card">
        <table>
            <tr>
                <th>Order ID</th>
                <th>Product Image</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
            <?php
            // Join Orders and Products table to show details
            $sql = "SELECT orders.id as order_id, products.name, products.price, products.image, orders.order_date 
                    FROM orders 
                    JOIN products ON orders.product_id = products.id 
                    WHERE orders.user_id = '$user_id' 
                    ORDER BY orders.id DESC";
            
            $result = $conn->query($sql);

            if($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>#".$row['order_id']."</td>
                        <td><img src='images/".$row['image']."' width='50'></td>
                        <td>".$row['name']."</td>
                        <td>₹".$row['price']."</td>
                        <td><span style='background:orange; color:white; padding:3px 8px; border-radius:10px; font-size:0.8rem;'>Processing</span></td>
                        <td>".date('d M Y', strtotime($row['order_date']))."</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>No orders found.</td></tr>";
            }
            ?>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>