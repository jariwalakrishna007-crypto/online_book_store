<?php
session_start();
include("includes/config.php");

$order_success = null;
$order_error = null;

// Handle customer order placement from modal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $full_name   = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email       = mysqli_real_escape_string($conn, trim($_POST['email']));
    $mobile      = mysqli_real_escape_string($conn, trim($_POST['mobile']));
    $address     = mysqli_real_escape_string($conn, trim($_POST['address']));
    $book_id     = (int)$_POST['book_id'];
    $quantity    = max(1, (int)$_POST['quantity']);

    // Check book existence and stock
    $book_check = mysqli_query($conn, "SELECT * FROM books WHERE id = $book_id");
    if ($book = mysqli_fetch_assoc($book_check)) {
        if ($book['quantity'] < $quantity) {
            $order_error = "Sorry, only " . $book['quantity'] . " copies available in stock.";
        } else {
            // Find or insert customer
            $cust_check = mysqli_query($conn, "SELECT id FROM customers WHERE mobile = '$mobile' OR email = '$email' LIMIT 1");
            if ($existing_cust = mysqli_fetch_assoc($cust_check)) {
                $customer_id = $existing_cust['id'];
                // Update address if provided
                mysqli_query($conn, "UPDATE customers SET address = '$address', full_name = '$full_name' WHERE id = $customer_id");
            } else {
                mysqli_query($conn, "INSERT INTO customers (full_name, email, mobile, address) VALUES ('$full_name', '$email', '$mobile', '$address')");
                $customer_id = mysqli_insert_id($conn);
            }

            $total_price = $book['price'] * $quantity;

            // Insert order
            $insert_order = mysqli_query($conn, "INSERT INTO orders (customer_id, book_id, quantity, total_price) VALUES ($customer_id, $book_id, $quantity, $total_price)");
            
            if ($insert_order) {
                // Deduct stock
                mysqli_query($conn, "UPDATE books SET quantity = quantity - $quantity WHERE id = $book_id");
                $order_success = "Order placed successfully! Order ID #" . mysqli_insert_id($conn) . " for '" . htmlspecialchars($book['book_name']) . "' has been confirmed.";
            } else {
                $order_error = "Failed to place order: " . mysqli_error($conn);
            }
        }
    } else {
        $order_error = "Selected book was not found.";
    }
}

// Fetch categories for filtering
$cat_query = mysqli_query($conn, "SELECT * FROM categories WHERE status='Active' ORDER BY categories ASC");
$categories = [];
while ($cat = mysqli_fetch_assoc($cat_query)) {
    $categories[] = $cat;
}

// Search and category filter
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$selected_cat = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$where_clauses = ["1=1"];
if (!empty($search)) {
    $where_clauses[] = "(books.book_name LIKE '%$search%' OR books.author LIKE '%$search%')";
}
if ($selected_cat > 0) {
    $where_clauses[] = "books.category_id = $selected_cat";
}
$where_sql = implode(" AND ", $where_clauses);

$books_query = mysqli_query($conn, "
    SELECT books.*, categories.categories AS category_name 
    FROM books 
    LEFT JOIN categories ON books.category_id = categories.id 
    WHERE $where_sql 
    ORDER BY books.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookStore - Discover & Read Bestselling Books</title>
    <meta name="description" content="Explore and buy curated books across science, biography, technology, and fiction at the best prices.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Storefront Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Top Navigation Bar -->
    <nav class="navbar-custom">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="index.php" class="navbar-brand-custom">
                <div class="brand-icon">
                    <i class="bi bi-book-half"></i>
                </div>
                <span>BookStore</span>
            </a>

            <div class="d-none d-md-flex align-items-center gap-2">
                <a href="index.php" class="nav-link-custom <?php echo (empty($search) && $selected_cat == 0) ? 'active' : ''; ?>">Home</a>
                <a href="#catalog" class="nav-link-custom">Browse Books</a>
                <a href="#features" class="nav-link-custom">Why Us</a>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="login.php" class="btn btn-primary-gradient btn-sm px-3">
                    <i class="bi bi-shield-lock me-1"></i> Admin Portal
                </a>
            </div>
        </div>
    </nav>

    <!-- Alert Notifications -->
    <?php if ($order_success): ?>
    <div class="container mt-4">
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-4 d-flex align-items-center gap-3 p-3" role="alert">
            <i class="bi bi-check-circle-fill fs-3 text-success"></i>
            <div>
                <strong>Congratulations!</strong> <?php echo $order_success; ?>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($order_error): ?>
    <div class="container mt-4">
        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-4 d-flex align-items-center gap-3 p-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-3 text-danger"></i>
            <div>
                <strong>Order Failed:</strong> <?php echo $order_error; ?>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>

    <!-- Hero Banner -->
    <section class="store-hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="hero-pill">
                        <i class="bi bi-stars"></i> Curated Literary Collection
                    </div>
                    <h1 class="hero-title">
                        Discover Your Next <span class="gradient-text">Favorite Story</span> Today.
                    </h1>
                    <p class="hero-lead">
                        Dive into thousands of premium handpicked titles from renowned authors worldwide. From gripping biographies to cutting-edge technology guides, find it all here.
                    </p>

                    <!-- Search Box -->
                    <form action="index.php" method="GET" class="hero-search-box mb-3">
                        <i class="bi bi-search text-muted fs-5"></i>
                        <input type="text" name="search" placeholder="Search by title, author, or keywords..." value="<?php echo htmlspecialchars($search); ?>">
                        <?php if ($selected_cat > 0): ?>
                            <input type="hidden" name="category" value="<?php echo $selected_cat; ?>">
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary-gradient px-4">Search</button>
                    </form>
                    <?php if (!empty($search)): ?>
                        <div class="d-flex align-items-center gap-2 mt-2">
                            <span class="text-muted small">Showing results for: <strong>"<?php echo htmlspecialchars($search); ?>"</strong></span>
                            <a href="index.php" class="badge bg-secondary text-decoration-none rounded-pill">Reset Filter</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-lg-5 d-none d-lg-block text-center">
                    <div class="position-relative d-inline-block">
                        <img src="assets/images/book-placeholder.svg" alt="Featured Book" class="rounded-4 shadow-lg" style="width: 280px; height: 380px; object-fit: cover; transform: rotate(-4deg); transition: transform 0.3s ease;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Highlights / Features Bar -->
    <section class="py-5" id="features">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="feature-badge-card">
                        <div class="feature-icon-box">
                            <i class="bi bi-truck"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Free Express Delivery</h6>
                            <p class="mb-0 text-muted small">On all prepaid orders</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="feature-badge-card">
                        <div class="feature-icon-box">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">100% Genuine Copies</h6>
                            <p class="mb-0 text-muted small">Directly from publishers</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="feature-badge-card">
                        <div class="feature-icon-box">
                            <i class="bi bi-credit-card"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Secure Checkout</h6>
                            <p class="mb-0 text-muted small">UPI, Cards & COD available</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="feature-badge-card">
                        <div class="feature-icon-box">
                            <i class="bi bi-headset"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Dedicated Support</h6>
                            <p class="mb-0 text-muted small">Always here to help you</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Books Catalog Section -->
    <section class="py-5 bg-white border-top border-bottom" id="catalog">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Available Books</h2>
                    <p class="text-muted mb-0">Browse through our current inventory and place quick orders.</p>
                </div>
                <div class="text-muted small">
                    Showing <strong><?php echo mysqli_num_rows($books_query); ?></strong> books available
                </div>
            </div>

            <!-- Category Filter Pills -->
            <div class="d-flex flex-wrap gap-2 mb-5">
                <a href="index.php<?php echo !empty($search) ? '?search=' . urlencode($search) : ''; ?>" 
                   class="filter-pill <?php echo ($selected_cat == 0) ? 'active' : ''; ?>">
                    All Genres
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="index.php?category=<?php echo $cat['id']; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                       class="filter-pill <?php echo ($selected_cat == $cat['id']) ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat['categories']); ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Book Grid -->
            <div class="row g-4">
                <?php if (mysqli_num_rows($books_query) > 0): ?>
                    <?php while ($book = mysqli_fetch_assoc($books_query)): ?>
                        <?php
                            $cover_src = "assets/images/book-placeholder.svg";
                            if (!empty($book['image']) && file_exists(__DIR__ . "/uploads/books/" . $book['image'])) {
                                $cover_src = "uploads/books/" . htmlspecialchars($book['image']);
                            }
                            $is_low = ($book['quantity'] > 0 && $book['quantity'] <= 5);
                            $is_out = ($book['quantity'] <= 0);
                        ?>
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="book-card">
                                <div class="book-cover-wrap">
                                    <img src="<?php echo $cover_src; ?>" alt="<?php echo htmlspecialchars($book['book_name']); ?>" class="book-cover-img" onerror="this.src='assets/images/book-placeholder.svg'">
                                    
                                    <span class="book-badge-category">
                                        <?php echo htmlspecialchars($book['category_name'] ?? 'General'); ?>
                                    </span>

                                    <?php if ($is_out): ?>
                                        <span class="book-badge-stock stock-out">Out of Stock</span>
                                    <?php elseif ($is_low): ?>
                                        <span class="book-badge-stock stock-low">Only <?php echo $book['quantity']; ?> left</span>
                                    <?php else: ?>
                                        <span class="book-badge-stock stock-in">In Stock (<?php echo $book['quantity']; ?>)</span>
                                    <?php endif; ?>
                                </div>

                                <div class="book-body">
                                    <h3 class="book-title" title="<?php echo htmlspecialchars($book['book_name']); ?>">
                                        <?php echo htmlspecialchars($book['book_name']); ?>
                                    </h3>
                                    <div class="book-author">
                                        <i class="bi bi-pen me-1"></i> By <?php echo htmlspecialchars($book['author']); ?>
                                    </div>

                                    <div class="book-meta">
                                        <div>
                                            <span class="text-muted small d-block">Price</span>
                                            <span class="book-price">₹<?php echo number_format($book['price'], 2); ?></span>
                                        </div>

                                        <button type="button" 
                                                class="btn btn-primary-gradient btn-sm order-btn" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#orderModal"
                                                data-id="<?php echo $book['id']; ?>"
                                                data-name="<?php echo htmlspecialchars($book['book_name']); ?>"
                                                data-author="<?php echo htmlspecialchars($book['author']); ?>"
                                                data-price="<?php echo $book['price']; ?>"
                                                data-max="<?php echo $book['quantity']; ?>"
                                                <?php echo ($is_out) ? 'disabled' : ''; ?>>
                                            <i class="bi bi-bag-plus"></i> <?php echo ($is_out) ? 'Sold Out' : 'Order Now'; ?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 py-5 text-center">
                        <div class="py-5">
                            <i class="bi bi-journal-x text-muted display-1"></i>
                            <h4 class="mt-3 fw-bold">No Books Found</h4>
                            <p class="text-muted">We couldn't find any books matching your criteria. Try adjusting your search query or category filter.</p>
                            <a href="index.php" class="btn btn-outline-primary rounded-pill px-4 mt-2">View All Books</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Quick Order Modal -->
    <div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-custom">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title fw-bold text-white d-flex align-items-center gap-2" id="orderModalLabel">
                        <i class="bi bi-cart-plus-fill text-primary"></i> Complete Your Book Order
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="index.php">
                    <input type="hidden" name="place_order" value="1">
                    <input type="hidden" name="book_id" id="modalBookId" value="">
                    
                    <div class="modal-body p-4">
                        <!-- Book Preview Box -->
                        <div class="p-3 bg-light rounded-3 mb-4 border d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-bold" id="modalBookName">Book Name</h6>
                                <small class="text-muted" id="modalBookAuthor">Author</small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-primary fs-6" id="modalBookPriceBadge">₹0.00</span>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Your Full Name *</label>
                                <input type="text" name="full_name" class="form-control form-control-custom" placeholder="e.g. Rahul Sharma" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Mobile Number *</label>
                                <input type="tel" name="mobile" class="form-control form-control-custom" placeholder="10-digit mobile number" maxlength="10" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Email Address *</label>
                                <input type="email" name="email" class="form-control form-control-custom" placeholder="yourname@gmail.com" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold small">Delivery Address *</label>
                                <textarea name="address" class="form-control form-control-custom" rows="3" placeholder="Full street address, city, pincode" required></textarea>
                            </div>

                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center p-3 bg-white rounded-3 border">
                                    <div>
                                        <label class="form-label fw-bold mb-0">Quantity</label>
                                        <div class="small text-muted">Copies to order</div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2" style="width: 140px;">
                                        <input type="number" name="quantity" id="modalQuantity" class="form-control text-center fw-bold" value="1" min="1" max="10" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 text-end">
                                <div class="fs-5 fw-bold text-dark">
                                    Total Amount: <span class="text-primary" id="modalTotalPrice">₹0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer p-3 border-top bg-light">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-gradient px-4">
                            <i class="bi bi-bag-check-fill me-1"></i> Confirm & Place Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Storefront Footer -->
    <footer class="store-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="brand-icon" style="width:36px;height:36px;font-size:1rem;">
                            <i class="bi bi-book-half"></i>
                        </div>
                        <h5 class="text-white mb-0 fw-bold">BookStore</h5>
                    </div>
                    <p class="text-muted small">
                        Your premier destination for reading, learning, and expanding your horizons. We bring stories and knowledge straight to your doorstep.
                    </p>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="footer-title">Navigation</h6>
                    <a href="index.php" class="footer-link">Home</a>
                    <a href="#catalog" class="footer-link">Browse Books</a>
                    <a href="#features" class="footer-link">Services</a>
                    <a href="login.php" class="footer-link">Staff Login</a>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-title">Top Genres</h6>
                    <?php foreach (array_slice($categories, 0, 4) as $c): ?>
                        <a href="index.php?category=<?php echo $c['id']; ?>" class="footer-link">
                            <?php echo htmlspecialchars($c['categories']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-title">Admin Access</h6>
                    <p class="small text-muted">Bookstore staff can login to track inventory, update books, and manage orders.</p>
                    <a href="login.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
                        <i class="bi bi-lock-fill me-1"></i> Admin Dashboard
                    </a>
                </div>
            </div>

            <div class="footer-bottom text-center text-muted">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Online Book Store Management System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Modal Dynamic Computation Script -->
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        let currentPrice = 0;
        const modalBookId = document.getElementById("modalBookId");
        const modalBookName = document.getElementById("modalBookName");
        const modalBookAuthor = document.getElementById("modalBookAuthor");
        const modalBookPriceBadge = document.getElementById("modalBookPriceBadge");
        const modalQuantity = document.getElementById("modalQuantity");
        const modalTotalPrice = document.getElementById("modalTotalPrice");

        document.querySelectorAll(".order-btn").forEach(button => {
            button.addEventListener("click", function () {
                const id = this.getAttribute("data-id");
                const name = this.getAttribute("data-name");
                const author = this.getAttribute("data-author");
                const price = parseFloat(this.getAttribute("data-price"));
                const maxStock = parseInt(this.getAttribute("data-max"));

                modalBookId.value = id;
                modalBookName.textContent = name;
                modalBookAuthor.textContent = "By " + author;
                currentPrice = price;
                modalBookPriceBadge.textContent = "₹" + price.toFixed(2);
                modalQuantity.value = 1;
                modalQuantity.max = maxStock;
                updateTotal();
            });
        });

        function updateTotal() {
            const qty = parseInt(modalQuantity.value) || 1;
            const total = currentPrice * qty;
            modalTotalPrice.textContent = "₹" + total.toFixed(2);
        }

        modalQuantity.addEventListener("input", updateTotal);
        modalQuantity.addEventListener("change", updateTotal);
    });
    </script>
</body>
</html>