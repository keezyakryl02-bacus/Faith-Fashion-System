<?php
session_start();
include('../app/config/db.php');

// Fetch dynamic products from the database
$products_query = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faith & Fashion Co. | Lighted Path Apparel</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">Faith & Fashion Co.</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link px-3" href="index.php">Our Story</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#shop">The Collection</a></li>
                    <div class="nav-auth-wrapper ms-lg-3">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <span class="text-light small me-2">Welcome back, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <a href="admin/index.php" class="btn btn-warning btn-sm">Admin Panel</a>
                            <?php endif; ?>
                            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-outline-light btn-sm me-2">Login</a>
                            <a href="register.php" class="btn btn-primary btn-sm px-4">Join Us</a>
                        <?php endif; ?>
                    </div>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-3 woven-text">Woven with Purpose</h1>
            <p class="lead mb-5 fst-italic">"I will lead them beside quiet waters."</p>
            <a href="#shop" class="btn btn-primary btn-lg px-5 py-3">Explore the Collection</a>
        </div>
    </header>


    <main class="container my-5 py-5" id="shop">
        <div class="text-center mb-5">
            <h2 class="fw-bold h1">Newest Arrivals</h2>
            <div class="bg-gold mx-auto my-3" style="width: 70px; height: 2px;"></div>
            <p class="text-muted">Thoughtfully made for your everyday journey.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php if (mysqli_num_rows($products_query) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($products_query)): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="position-relative">
                                <img src="assets/images/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top product-img" alt="<?php echo htmlspecialchars($row['name']); ?>">
                            </div>
                            <div class="card-body text-center p-4">
                                <h4 class="card-title fw-bold mb-2"><?php echo htmlspecialchars($row['name']); ?></h4>
                                <p class="text-muted small mb-2"><?php echo htmlspecialchars($row['description']); ?></p>
                                <p class="text-forest fw-bold h5 mb-3">₱<?php echo number_format($row['price'], 2); ?></p>
                                <button class="btn btn-outline-primary w-100 rounded-pill">View Details</button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <p class="text-muted italic">Our collection is being prepared. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="bg-dark text-white pt-5 pb-4 mt-5">
        <div class="container text-center">
            <h5 class="fw-bold mb-3">FAITH & FASHION CO.</h5>
            <p class="small text-secondary mb-4">Wearing your faith, walking your path.</p>
            <hr class="border-secondary opacity-25 w-50 mx-auto mb-4">
            <small class="text-secondary">&copy; 2026 | Kent Solomon & Keezya Bacus</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>