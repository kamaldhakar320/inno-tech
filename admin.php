<?php
include 'db.php';

// Security: Check if Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle Order Status Update
if (isset($_GET['update_status']) && isset($_GET['id'])) {
    $status = $_GET['update_status']; 
    $id = $_GET['id'];
    $conn->query("UPDATE orders SET status='$status' WHERE id='$id'");
    echo "<script>window.location.href='admin.php';</script>";
}

// Handle Add Product
if (isset($_POST['add_product'])) {
    $name = $_POST['p_name'];
    $price = $_POST['p_price'];
    $desc = $_POST['p_desc'];
    
    $target = "images/" . basename($_FILES['p_image']['name']);
    $image_name = $_FILES['p_image']['name'];
    
    if (move_uploaded_file($_FILES['p_image']['tmp_name'], $target)) {
        $sql = "INSERT INTO products (name, price, image, description) VALUES ('$name', '$price', '$image_name', '$desc')";
        $conn->query($sql);
        echo "<script>alert('Product Added Successfully! 🚀');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ADMIN SPECIFIC CSS */
        body { background-color: #f4f7f6; }
        
        /* Stats Cards */
        .dashboard-stats { display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap; margin-top: 20px; }
        .stat-card { 
            flex: 1; background: white; padding: 25px; border-radius: 15px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; min-width: 200px; position: relative; overflow: hidden;
            transition: 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h3 { font-size: 2.2rem; margin: 10px 0; color: #1e3c72; font-weight: 800; }
        .stat-card p { color: #888; font-size: 1rem; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; }
        .stat-icon { position: absolute; top: -10px; right: -10px; font-size: 5rem; opacity: 0.1; color: #1e3c72; transform: rotate(15deg); }

        /* Modern Table */
        .table-container { background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); padding: 20px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; color: #444; padding: 15px; text-align: left; font-weight: 600; border-bottom: 2px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #555; vertical-align: middle; }
        tr:hover { background: #fafafa; }
        
        .status-btn { padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; text-decoration: none; color: white; display: inline-block; }
        .pending { background: #f59e0b; box-shadow: 0 2px 5px rgba(245, 158, 11, 0.3); }
        .delivered { background: #27ae60; box-shadow: 0 2px 5px rgba(39, 174, 96, 0.3); }

        /* ADD PRODUCT FORM (PREMIUM UI) */
        .add-product-wrapper {
            background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            max-width: 800px; margin: 40px auto;
        }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        .input-group label { display: block; font-weight: 600; color: #444; margin-bottom: 8px; font-size: 0.9rem; }
        .input-group input, .input-group textarea {
            width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 10px;
            font-family: 'Poppins', sans-serif; transition: 0.3s;
        }
        .input-group input:focus, .input-group textarea:focus { border-color: #1e3c72; }

        /* Image Upload Box */
        .upload-box {
            border: 2px dashed #ccc; border-radius: 10px; padding: 20px;
            text-align: center; cursor: pointer; transition: 0.3s; position: relative;
            background: #fafafa;
        }
        .upload-box:hover { border-color: #f59e0b; background: #fffbf0; }
        .upload-box i { font-size: 2rem; color: #aaa; margin-bottom: 10px; }
        .upload-box p { color: #888; font-size: 0.9rem; margin: 0; }
        
        #preview-img { 
            max-width: 100%; max-height: 200px; display: none; margin-top: 15px; border-radius: 10px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
        }

        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-view-all { color: #1e3c72; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
    </style>
</head>
<body>

<nav class="navbar" style="position: sticky; top: 0;">
    <a href="#" class="logo">Admin <span>Panel</span></a>
    <div style="display:flex; gap:20px; align-items:center;">
        <a href="index.php" style="color:white; text-decoration:none; font-size:0.9rem;"><i class="fas fa-eye"></i> View Shop</a>
        <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<div class="container">
    
    <div class="dashboard-stats">
        <?php
            $sales_res = $conn->query("SELECT SUM(products.price) as total FROM orders JOIN products ON orders.product_id = products.id");
            $sales_row = $sales_res->fetch_assoc();
            $total_sales = $sales_row['total'] ? $sales_row['total'] : 0;
            
            $orders_res = $conn->query("SELECT COUNT(*) as count FROM orders");
            $total_orders = $orders_res->fetch_assoc()['count'];
            
            $products_res = $conn->query("SELECT COUNT(*) as count FROM products");
            $total_products = $products_res->fetch_assoc()['count'];
        ?>
        
        <div class="stat-card">
            <i class="fas fa-rupee-sign stat-icon"></i>
            <h3>₹<?php echo $total_sales; ?></h3>
            <p>Total Revenue</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-shopping-bag stat-icon"></i>
            <h3><?php echo $total_orders; ?></h3>
            <p>Total Orders</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-box stat-icon"></i>
            <h3><?php echo $total_products; ?></h3>
            <p>Stock Items</p>
        </div>
    </div>

    <div class="section-header">
        <h2 class="section-title" style="margin:0; text-align:left;">Recent Orders</h2>
    </div>
    
    <div class="table-container">
        <table>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php
            $sql = "SELECT orders.id, users.name as user, products.name as product, orders.status 
                    FROM orders 
                    JOIN users ON orders.user_id = users.id 
                    JOIN products ON orders.product_id = products.id 
                    ORDER BY orders.id DESC LIMIT 5";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $status_color = ($row['status'] == 'Delivered') ? 'delivered' : 'pending';
                    
                    $action_btn = "";
                    if($row['status'] != 'Delivered'){
                        $action_btn = "<a href='admin.php?update_status=Delivered&id=".$row['id']."' style='color:#27ae60; font-weight:bold; font-size:0.9rem;'><i class='fas fa-check'></i> Deliver</a>";
                    } else {
                        $action_btn = "<span style='color:#aaa;'><i class='fas fa-check-circle'></i> Done</span>";
                    }

                    echo "<tr>
                        <td>#".$row['id']."</td>
                        <td><strong>".$row['user']."</strong></td>
                        <td>".$row['product']."</td>
                        <td><span class='status-btn $status_color'>".$row['status']."</span></td>
                        <td>".$action_btn."</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center; padding:20px;'>No orders found.</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="add-product-wrapper">
        <div class="section-header">
            <h2 style="color:#1e3c72; margin:0;"><i class="fas fa-plus-circle"></i> Add New Product</h2>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="input-group">
                    <label>Product Name</label>
                    <input type="text" name="p_name" placeholder="e.g. Arduino Uno" required>
                </div>
                
                <div class="input-group">
                    <label>Price (₹)</label>
                    <input type="number" name="p_price" placeholder="e.g. 450" required>
                </div>
            </div>

            <br>
            <div class="input-group">
                <label>Product Description</label>
                <textarea name="p_desc" rows="3" placeholder="Write details about product..."></textarea>
            </div>

            <br>
            <div class="input-group">
                <label>Product Image</label>
                <label class="upload-box">
                    <input type="file" name="p_image" accept="image/*" onchange="previewImage(event)" required style="display:none;">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>Click to Upload Product Image</p>
                    <img id="preview-img">
                </label>
            </div>
            
            <button type="submit" name="add_product" class="btn-primary" style="margin-top:20px; width:100%; font-size:1.1rem; padding:12px;">
                Upload Product <i class="fas fa-rocket"></i>
            </button>
        </form>
    </div>

</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('preview-img');
            output.src = reader.result;
            output.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

</body>
</html>