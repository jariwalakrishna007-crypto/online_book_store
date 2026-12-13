<?php
session_start();
$page_title = "Manage Customers";
$active_menu = "customers";

include("../../includes/config.php");
include("../includes/header.php");

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$where = "";
if (!empty($search)) {
    $where = "WHERE full_name LIKE '%$search%' OR email LIKE '%$search%' OR mobile LIKE '%$search%'";
}

$sql = "SELECT * FROM customers $where ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$total_customers = mysqli_num_rows($result);
?>

<div class="admin-card">
    <div class="admin-card-header">
        <div class="d-flex align-items-center gap-3">
            <h3 class="admin-card-title">
                <i class="bi bi-people-fill text-primary"></i> Customer Directory
            </h3>
            <span class="badge bg-primary rounded-pill"><?php echo $total_customers; ?> Registered</span>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="add_customer.php" class="btn btn-primary-gradient btn-sm">
                <i class="bi bi-person-plus-fill me-1"></i> Add Customer
            </a>
        </div>
    </div>

    <!-- Search Toolbar -->
    <div class="p-3 border-bottom bg-light">
        <form method="GET" action="view_customer.php" class="row g-2 align-items-center">
            <div class="col-md-6 col-sm-8">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name, email, or mobile..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-dark btn-sm px-3">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="view_customer.php" class="btn btn-outline-secondary btn-sm">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Customers Table -->
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Customer Name</th>
                    <th>Email Address</th>
                    <th>Mobile</th>
                    <th>Delivery Address</th>
                    <th>Joined Date</th>
                    <th style="width: 120px;" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total_customers > 0): ?>
                    <?php while ($cust = mysqli_fetch_assoc($result)): ?>
                        <?php 
                            $initials = strtoupper(substr(trim($cust['full_name']), 0, 1));
                            if (empty($initials)) $initials = "C";
                        ?>
                        <tr>
                            <td><span class="badge bg-light text-dark border">#<?php echo $cust['id']; ?></span></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center fw-bold text-primary" style="width: 36px; height: 36px; font-size: 0.9rem;">
                                        <?php echo $initials; ?>
                                    </div>
                                    <div class="fw-bold text-dark fs-6"><?php echo htmlspecialchars($cust['full_name']); ?></div>
                                </div>
                            </td>
                            <td>
                                <a href="mailto:<?php echo htmlspecialchars($cust['email']); ?>" class="text-decoration-none text-dark">
                                    <i class="bi bi-envelope me-1 text-muted"></i><?php echo htmlspecialchars($cust['email']); ?>
                                </a>
                            </td>
                            <td>
                                <a href="tel:<?php echo htmlspecialchars($cust['mobile']); ?>" class="text-decoration-none text-dark">
                                    <i class="bi bi-telephone me-1 text-muted"></i><?php echo htmlspecialchars($cust['mobile']); ?>
                                </a>
                            </td>
                            <td>
                                <span class="text-muted small" title="<?php echo htmlspecialchars($cust['address']); ?>">
                                    <?php echo htmlspecialchars(mb_strimwidth($cust['address'], 0, 35, "...")); ?>
                                </span>
                            </td>
                            <td class="text-muted small">
                                <?php echo date("M d, Y", strtotime($cust['created_at'])); ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="edit_customer.php?id=<?php echo $cust['id']; ?>" class="btn-action btn-action-edit" title="Edit Customer">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete_customer.php?id=<?php echo $cust['id']; ?>" 
                                       class="btn-action btn-action-delete" 
                                       title="Delete Customer"
                                       onclick="return confirm('Are you sure you want to delete customer \'<?php echo addslashes($cust['full_name']); ?>\'?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                            No customer records found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>