<?php
session_start();
$page_title = "Admin Dashboard";
$active_menu = "dashboard";

include("../includes/config.php");
include("includes/header.php");

// Fetch KPI statistics
$book_res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM books");
$total_books = mysqli_fetch_assoc($book_res)['total'] ?? 0;

$cat_res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories");
$total_categories = mysqli_fetch_assoc($cat_res)['total'] ?? 0;

$cust_res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM customers");
$total_customers = mysqli_fetch_assoc($cust_res)['total'] ?? 0;

$order_res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
$total_orders = mysqli_fetch_assoc($order_res)['total'] ?? 0;

$sales_res = mysqli_query($conn, "SELECT SUM(total_price) AS total FROM orders");
$sales_data = mysqli_fetch_assoc($sales_res);
$total_sales = $sales_data['total'] ? floatval($sales_data['total']) : 0.00;

// Fetch Recent Orders (Latest 6)
$recent_orders = mysqli_query($conn, "
    SELECT orders.id, orders.quantity, orders.total_price, orders.order_date,
           customers.full_name AS customer_name,
           books.book_name
    FROM orders
    LEFT JOIN customers ON orders.customer_id = customers.id
    LEFT JOIN books ON orders.book_id = books.id
    ORDER BY orders.id DESC
    LIMIT 6
");

// Fetch Low Stock Books (<= 5 quantity)
$low_stock = mysqli_query($conn, "
    SELECT books.*, categories.categories AS category_name
    FROM books
    LEFT JOIN categories ON books.category_id = categories.id
    WHERE books.quantity <= 5
    ORDER BY books.quantity ASC
    LIMIT 6
");
?>

<!-- Welcome Greeting Banner -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h2>
        <p class="text-muted mb-0">Here is the latest snapshot and performance overview of your bookstore.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="books/add_book.php" class="btn btn-primary-gradient btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Add Book
        </a>
        <a href="orders/add_order.php" class="btn btn-outline-dark btn-sm rounded-pill px-3">
            <i class="bi bi-cart-plus me-1"></i> New Order
        </a>
    </div>
</div>

<!-- KPI Stat Cards Row -->
<div class="row g-3 mb-4">
    <!-- Total Revenue -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Total Revenue</span>
                <div class="stat-icon success">
                    <i class="bi bi-currency-rupee"></i>
                </div>
            </div>
            <div class="stat-value">₹<?php echo number_format($total_sales, 2); ?></div>
            <p class="stat-desc text-success">
                <i class="bi bi-graph-up-arrow"></i> Cumulative lifetime sales
            </p>
        </div>
    </div>

    <!-- Total Books -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Total Books</span>
                <div class="stat-icon primary">
                    <i class="bi bi-journal-bookmark"></i>
                </div>
            </div>
            <div class="stat-value"><?php echo $total_books; ?></div>
            <p class="stat-desc">
                <i class="bi bi-layers text-muted"></i> Active inventory titles
            </p>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Total Orders</span>
                <div class="stat-icon info">
                    <i class="bi bi-bag-check"></i>
                </div>
            </div>
            <div class="stat-value"><?php echo $total_orders; ?></div>
            <p class="stat-desc">
                <i class="bi bi-check2-circle text-muted"></i> Completed transactions
            </p>
        </div>
    </div>

    <!-- Total Customers -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Registered Customers</span>
                <div class="stat-icon warning">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div class="stat-value"><?php echo $total_customers; ?></div>
            <p class="stat-desc">
                <i class="bi bi-person-check text-muted"></i> Total customer records
            </p>
        </div>
    </div>
</div>

<!-- Analytics Chart & Quick Links -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="admin-card mb-0 h-100">
            <div class="admin-card-header">
                <h3 class="admin-card-title">
                    <i class="bi bi-bar-chart-line-fill text-primary"></i> System Metrics Overview
                </h3>
                <span class="badge bg-light text-dark border">Live Data</span>
            </div>
            <div class="admin-card-body">
                <div style="height: 270px;">
                    <canvas id="overviewChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card mb-0 h-100">
            <div class="admin-card-header">
                <h3 class="admin-card-title">
                    <i class="bi bi-lightning-charge-fill text-warning"></i> Quick Management
                </h3>
            </div>
            <div class="admin-card-body d-flex flex-column gap-2">
                <a href="books/view_book.php" class="p-3 rounded-3 border text-decoration-none d-flex align-items-center justify-content-between hover-shadow bg-light">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon primary" style="width:38px;height:38px;font-size:1.1rem;">
                            <i class="bi bi-book"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Manage Books</div>
                            <small class="text-muted"><?php echo $total_books; ?> Available in catalog</small>
                        </div>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </a>

                <a href="categories/view_category.php" class="p-3 rounded-3 border text-decoration-none d-flex align-items-center justify-content-between hover-shadow bg-light">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon info" style="width:38px;height:38px;font-size:1.1rem;">
                            <i class="bi bi-folder2-open"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Manage Categories</div>
                            <small class="text-muted"><?php echo $total_categories; ?> Genres listed</small>
                        </div>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </a>

                <a href="orders/view_order.php" class="p-3 rounded-3 border text-decoration-none d-flex align-items-center justify-content-between hover-shadow bg-light">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon success" style="width:38px;height:38px;font-size:1.1rem;">
                            <i class="bi bi-cart3"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Review Orders</div>
                            <small class="text-muted"><?php echo $total_orders; ?> Total processed</small>
                        </div>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </a>

                <a href="customers/view_customer.php" class="p-3 rounded-3 border text-decoration-none d-flex align-items-center justify-content-between hover-shadow bg-light">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon warning" style="width:38px;height:38px;font-size:1.1rem;">
                            <i class="bi bi-person-lines-fill"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Customer Directory</div>
                            <small class="text-muted"><?php echo $total_customers; ?> Verified profiles</small>
                        </div>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Tables Row: Recent Orders & Low Stock Books -->
<div class="row g-4">
    <!-- Recent Orders Table -->
    <div class="col-xl-7">
        <div class="admin-card mb-0">
            <div class="admin-card-header">
                <h3 class="admin-card-title">
                    <i class="bi bi-clock-history text-primary"></i> Recent Orders
                </h3>
                <div class="d-flex align-items-center gap-2">
                    <div class="input-group input-group-sm" style="width: 200px;">
                        <input type="text" id="searchOrdersInput" class="form-control" placeholder="Search orders...">
                        <button class="btn btn-outline-secondary" type="button" id="clearOrdersSearch">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                    <a href="orders/view_order.php" class="btn btn-outline-primary btn-sm rounded-pill">View All</a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Book Title</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTableBody">
                        <?php if (mysqli_num_rows($recent_orders) > 0): ?>
                            <?php while ($ord = mysqli_fetch_assoc($recent_orders)): ?>
                                <tr>
                                    <td><span class="badge bg-light text-dark border">#<?php echo $ord['id']; ?></span></td>
                                    <td class="fw-semibold text-dark"><?php echo htmlspecialchars($ord['customer_name'] ?? 'Guest Customer'); ?></td>
                                    <td><?php echo htmlspecialchars($ord['book_name'] ?? 'N/A'); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo $ord['quantity']; ?></span></td>
                                    <td class="fw-bold text-primary">₹<?php echo number_format($ord['total_price'], 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No orders found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low Stock Inventory Alerts -->
    <div class="col-xl-5">
        <div class="admin-card mb-0">
            <div class="admin-card-header">
                <h3 class="admin-card-title">
                    <i class="bi bi-exclamation-triangle-fill text-danger"></i> Stock Warning
                </h3>
                <a href="books/view_book.php" class="btn btn-outline-danger btn-sm rounded-pill">Manage Books</a>
            </div>

            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Category</th>
                            <th>Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($low_stock) > 0): ?>
                            <?php while ($b = mysqli_fetch_assoc($low_stock)): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark"><?php echo htmlspecialchars($b['book_name']); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($b['author']); ?></small>
                                    </td>
                                    <td><span class="badge bg-light text-muted border"><?php echo htmlspecialchars($b['category_name'] ?? 'General'); ?></span></td>
                                    <td>
                                        <span class="badge-status low-stock">
                                            <?php echo $b['quantity']; ?> left
                                        </span>
                                    </td>
                                    <td>
                                        <a href="books/edit_book.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-primary py-1 px-2 rounded-2" title="Restock">
                                            <i class="bi bi-pencil-square"></i> Restock
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-success">
                                    <i class="bi bi-check-circle me-1"></i> All book stock levels are healthy!
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('overviewChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Books', 'Categories', 'Customers', 'Orders'],
                datasets: [{
                    label: 'System Count',
                    data: [
                        <?php echo (int)$total_books; ?>,
                        <?php echo (int)$total_categories; ?>,
                        <?php echo (int)$total_customers; ?>,
                        <?php echo (int)$total_orders; ?>
                    ],
                    backgroundColor: [
                        'rgba(79, 70, 229, 0.85)',
                        'rgba(14, 165, 233, 0.85)',
                        'rgba(245, 158, 11, 0.85)',
                        'rgba(16, 185, 129, 0.85)'
                    ],
                    borderColor: [
                        '#4f46e5',
                        '#0ea5e9',
                        '#f59e0b',
                        '#10b981'
                    ],
                    borderWidth: 1.5,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { family: 'Plus Jakarta Sans', size: 13 },
                        bodyFont: { family: 'Plus Jakarta Sans', size: 12 },
                        padding: 10,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: { stepSize: 1, color: '#64748b' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#64748b' }
                    }
                }
            }
        });
    }

    // Client-side search for Recent Orders
    const searchInput = document.getElementById("searchOrdersInput");
    const clearBtn = document.getElementById("clearOrdersSearch");
    const orderRows = document.querySelectorAll("#ordersTableBody tr");

    if (searchInput) {
        searchInput.addEventListener("keyup", function () {
            const query = this.value.toLowerCase().trim();
            orderRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? "" : "none";
            });
        });
    }

    if (clearBtn && searchInput) {
        clearBtn.addEventListener("click", function () {
            searchInput.value = "";
            orderRows.forEach(row => row.style.display = "");
            searchInput.focus();
        });
    }
});
</script>

<?php include("includes/footer.php"); ?>