<?php include('connection.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Store - Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <?php include('header.php') ?>

    <!-- Hero Section -->
    <section class="bg-primary text-white py-5">
        <div class="container py-4">

            <div class="row align-items-center">

                <div class="col-md-7">

                    <span class="badge bg-warning text-dark mb-3">
                        Welcome to PHP Store
                    </span>

                    <h1 class="display-4 fw-bold">
                        Find Your Perfect Product
                    </h1>

                    <p class="lead mt-3">
                        Discover our latest products with the best quality
                        and affordable prices.
                    </p>

                    <a href="#products" class="btn btn-light btn-lg mt-3">
                        Explore Products <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                </div>

                <div class="col-md-5 text-center mt-4 mt-md-0">
                    <i class="bi bi-bag-heart" style="font-size: 150px;"></i>
                </div>

            </div>

        </div>
    </section>

    <!-- Product Section -->
    <section class="container py-5" id="products">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold mb-1">Our Products</h2>
                <p class="text-secondary mb-0">Explore our latest collection</p>
            </div>

            <a href="product_list.php" class="btn btn-outline-primary">
                Manage Products
            </a>

        </div>

        <!-- Product Cards -->
        <div class="row g-4">
            <div class="col-12 col-sm-6 col-lg-3">

                <div class="card border-0 shadow-sm h-100">

                    <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600"
                        class="card-img-top"
                        style="height: 220px; object-fit: cover;"
                        alt="MacBook Pro">

                    <div class="card-body">

                        <span class="badge bg-primary-subtle text-primary mb-2">
                            Electronics
                        </span>

                        <h5 class="card-title fw-bold">MacBook Pro</h5>

                        <p class="text-secondary small">
                            Powerful laptop for work and creativity.
                        </p>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <h5 class="text-primary fw-bold mb-0">$1,200</h5>
                        </div>

                    </div>

                </div>

            </div>

            <div class="col-12 col-sm-6 col-lg-3">

                <div class="card border-0 shadow-sm h-100">

                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80"

                        class="card-img-top"
                        style="height: 220px; object-fit: cover;"
                        alt="Accessories">
                    <div class="card-body">

                        <span class="badge bg-primary-subtle text-primary mb-2">Electronics</span>

                        <h5 class="card-title fw-bold">Wireless Headphone</h5>

                        <p class="text-secondary small">
                            Enjoy high quality sound and comfont.
                        </p>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <h5 class="text-primary fw-bold mb-0">$150</h5>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">

                <div class="card border-0 shadow-sm h-100">

                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80"
                        class="card-img-top"
                        style="height: 220px; object-fit: cover;"
                        alt="Fashion">
                    <div class="card-body">

                        <span class="badge bg-primary-subtle text-primary mb-2">Electronics</span>

                        <h5 class="card-title fw-bold">Smart Watch</h5>

                        <p class="text-secondary small">
                            Elegant design for everyday style.</p>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <h5 class="text-primary fw-bold mb-0">$200</h5>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">

        <div class="container text-center">

            <h5 class="fw-bold">
                <i class="bi bi-shop me-2"></i>PHP Store
            </h5>

            <p class="text-secondary mb-0">
                &copy; 2026 PHP Store. All Rights Reserved.
            </p>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>