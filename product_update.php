<?php include('connection.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Product - PHP Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <?php include('header.php') ?>


    <div class="container py-5">

        <div class="card border-0 shadow-sm mx-auto" style="max-width: 750px">

            <div class="card-header bg-white p-4">
                <h4 class="fw-bold mb-1">Update Product</h4>
                <p class="text-secondary mb-0">Edit product information</p>
            </div>

            <div class="card-body p-4">

                <?php
                $id = $_GET['id'];
                $product = $conn->query("SELECT * FROM products WHERE id=$id");
                $item = $product->fetch_assoc();
                ?>

                <?php
                $media = 'images/';

                if (isset($_POST['submit'])) {
                    $title = $_POST['title'];
                    $price = $_POST['price'];
                    $qty = $_POST['qty'];
                    $desc = $_POST['description'];
                    $image = null;
                    if (!empty($_FILES['image'])) {
                        $image = time() . "_" . basename($_FILES['image']['name']);
                        move_uploaded_file($_FILES['image']['tmp_name'], $media . $image);
                    }

                    $conn->query("UPDATE products SET title='$title', price =$price, qty=$qty, description='$desc', image='$image' WHERE id=$id");
                    header("location:product_list.php");
                }
                ?>

                <form method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Product Name</label>
                        <input type="text" class="form-control" name="title" value="<?php echo $item['title'] ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" name="description" rows="4"><?php echo $item['description'] ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Price ($)</label>
                            <input type="number" class="form-control" name="price" value="<?php echo $item['price'] ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Stock Quantity</label>
                            <input type="number" class="form-control" name="qty" value="<?php echo $item['qty'] ?>">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Product Image</label>
                        <input type="file" class="form-control" name="image">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" name="submit">Update Product</button>
                        <a href="product_list.php" class="btn btn-light">Cancel</a>
                    </div>

                </form>

            </div>
        </div>

    </div>

</body>

</html>