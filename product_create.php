<?php include('connection.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Product - PHP Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

 <?php include('header.php')?>


<div class="container py-5">

    <div class="card border-0 shadow-sm mx-auto" style="max-width: 750px">

        <div class="card-header bg-white p-4">
            <h4 class="fw-bold mb-1">Create Product</h4>
            <p class="text-secondary mb-0">Add a new product to your store</p>
        </div>

        <div class="card-body p-4">

        <?php 
            $media = 'images/';

            if(isset($_POST['submit'])) {
                $title = $_POST['title'];
                $price = $_POST['price'];
                $qty = $_POST['qty'];
                $desc = $_POST['description'];
                $image = null;
                if(!empty($_FILES['image'])) {
                    $image = time()."_".basename($_FILES['image']['name']);
                    move_uploaded_file($_FILES['image']['tmp_name'] , $media.$image);
                }

                $conn->query("INSERT INTO products(title, price, qty, description, image) VALUES ('$title', $price, $qty, '$desc', 'image')");
            }
        ?>

            <form method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Product Name</label>
                    <input type="text" class="form-control" placeholder="Enter product name" name="title">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea class="form-control" rows="4" placeholder="Enter product description" name="description"></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Price ($)</label>
                        <input type="number" class="form-control" placeholder="0.00" name="price">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Stock Quantity</label>
                        <input type="number" class="form-control" placeholder="0" name="qty">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Product Image</label>
                    <input type="file" class="form-control" name="image">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary" name="submit">Save Product</button>
                    <a href="product_list.php" class="btn btn-light">Cancel</a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>