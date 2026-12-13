<?php
session_start();
$page_title = "Manage Orders";
$active_menu = "orders";

include("../../includes/config.php");
include("../includes/header.php");

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$where = "";
if (!empty($search)) {
    $where = "WHERE customers.full_name LIKE '%$search%' OR books.book_name LIKE '%$search%'";
}

$sql = "
    SELECT orders.*, customers.full_name, customers.mobile, books.book_name, books.price AS unit_price
    FROM orders
    LEFT JOIN customers ON orders.customer_id = customers.id
    LEFT JOIN books ON orders.book_id = books.id
    $where
    ORDER BY orders.id DESC
";
$result = mysqli_query($conn, $sql);
$total_orders = mysqli_num_rows($result);
?>

<div class="admin-card">
    <div class="admin-card-header">
        <div class="d-flex align-items-center gap-3">
            <h3 class="admin-card-title">
                <i class="bi bi-cart-check-fill text-primary"></i> Customer Orders
            </h3>
            <span class="badge bg-primary rounded-pill"><?php echo $total_orders; ?> Total Orders</span>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="add_order.php" class="btn btn-primary-gradient btn-sm">
                <i class="bi bi-cart-plus-fill me-1"></i> Add New Order
            </a>
        </div>
    </div>

    <!-- Search Toolbar -->
    <div class="p-3 border-bottom bg-light">
        <form method="GET" action="view_order.php" class="row g-2 align-items-center">
            <div class="col-md-6 col-sm-8">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by customer name or book title..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-dark btn-sm px-3">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="view_order.php" class="btn btn-outline-secondary btn-sm">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 80px;">Order ID</th>
                    <th>Customer Name</th>
                    <th>Book Title</th>
                    <th>Qty</th>
                    <th>Total Price</th>
                    <th>Order Date</th>
                    <th style="width: 120px;" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total_orders > 0): ?>
                    <?php while ($ord = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><span class="badge bg-light text-dark border">#<?php echo $ord['id']; ?></span></td>
                            <td>
                                <div class="fw-bold text-dark fs-6"><?php echo htmlspecialchars($ord['full_name'] ?? 'Unknown Customer'); ?></div>
                                <?php if (!empty($ord['mobile'])): ?>
                                    <small class="text-muted"><i class="bi bi-telephone me-1"></i><?php echo htmlspecialchars($ord['mobile']); ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="text-dark fw-semibold"><?php echo htmlspecialchars($ord['book_name'] ?? 'Deleted Book'); ?></div>
                            </td>
                            <td>
                                <span class="badge bg-secondary rounded-pill px-3 py-1"><?php echo $ord['quantity']; ?></span>
                            </td>
                            <td>
                                <span class="fw-bold text-primary fs-6">₹<?php echo number_format($ord['total_price'], 2); ?></span>
                            </td>
                            <td class="text-muted small">
                                <?php echo date("M d, Y h:i A", strtotime($ord['order_date'])); ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="edit_order.php?id=<?php echo $ord['id']; ?>" class="btn-action btn-action-edit" title="Edit Order">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete_order.php?id=<?php echo $ord['id']; ?>" 
                                       class="btn-action btn-action-delete" 
                                       title="Delete Order"
                                       onclick="return confirm('Are you sure you want to delete order #<?php echo $ord['id']; ?>?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                            No orders found matching your search.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>