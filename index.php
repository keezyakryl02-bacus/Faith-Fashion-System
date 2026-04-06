<?php
session_start();
include('CONFIG/db.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faith & Fashion Co. | Lighted Path Apparel</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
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
                            <span class="text-light small me-2">Peace be with you, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                            <a href="logout.php" class="btn btn-outline-light btn-sm">Sign Out</a>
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
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-3 fw-bold mb-3">Woven with Purpose</h1>
                    <p class="lead mb-5 fst-italic">"I will lead them beside quiet waters."</p>
                    <a href="#shop" class="btn btn-primary btn-lg px-5 py-3">Explore the Collection</a>
                </div>
            </div>
        </div>
    </header>

    <main class="container my-5 py-5" id="shop">
        <div class="text-center mb-5">
            <h2 class="fw-bold h1">Newest Arrivals</h2>
            <div class="bg-gold mx-auto my-3" style="width: 70px; height: 2px;"></div>
            <p class="text-muted">Thoughtfully made for your everyday journey.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="position-relative">
                        <img src="images/left_the_99_tee.png" class="card-img-top product-img" alt="The Shepherd's Call Tee">
                        <span class="badge bg-forest position-absolute top-0 end-0 m-3 px-3 py-2">Just In</span>
                    </div>
                    <div class="card-body text-center p-4">
                        <h4 class="card-title fw-bold mb-2">The Shepherd's Call</h4>
                        <p class="text-muted small mb-2">Embroidered cotton tee</p>
                        <p class="text-forest fw-bold h5 mb-3">₱599.00</p>
                        <button class="btn btn-outline-primary w-100 rounded-pill">View Details</button>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="position-relative">
                        <img src="images/peace_be_still_tee.png" class="card-img-top product-img" alt="Peace Hoodie">
                        <span class="badge bg-forest position-absolute top-0 end-0 m-3 px-3 py-2">Coming Soon</span>
                    </div>
                    <div class="card-body text-center p-4">
                        <h4 class="card-title fw-bold mb-2">Peace Be Still Hoodie</h4>
                        <p class="text-muted small mb-2">Cozy fleece hoodie</p>
                        <p class="text-forest fw-bold h5 mb-3">₱1,299.00</p>
                        <button class="btn btn-outline-primary w-100 rounded-pill">Notify Me</button>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="position-relative">
                        <img src="images/saved_by_grace_cap.png" class="card-img-top product-img" alt="Faith Cap">
                        <span class="badge bg-forest position-absolute top-0 end-0 m-3 px-3 py-2">Best Seller</span>
                    </div>
                    <div class="card-body text-center p-4">
                        <h4 class="card-title fw-bold mb-2">Saved by Grace Cap</h4>
                        <p class="text-muted small mb-2">Structured dad cap</p>
                        <p class="text-forest fw-bold h5 mb-3">₱350.00</p>
                        <button class="btn btn-outline-primary w-100 rounded-pill">View Details</button>
                    </div>
                </div>
            </div>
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