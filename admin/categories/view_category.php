<?php
session_start();
$page_title = "Manage Categories";
$active_menu = "categories";

include("../../includes/config.php");
include("../includes/header.php");

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$where = !empty($search) ? "WHERE categories LIKE '%$search%'" : "";

$sql = "SELECT * FROM categories $where ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$total_rows = mysqli_num_rows($result);
?>

<div class="admin-card">
    <div class="admin-card-header">
        <div class="d-flex align-items-center gap-3">
            <h3 class="admin-card-title">
                <i class="bi bi-folder-fill text-primary"></i> Category Catalog
            </h3>
            <span class="badge bg-primary rounded-pill"><?php echo $total_rows; ?> Total</span>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="add_category.php" class="btn btn-primary-gradient btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Add New Category
            </a>
        </div>
    </div>

    <div class="p-3 border-bottom bg-light">
        <form method="GET" action="view_category.php" class="row g-2 align-items-center">
            <div class="col-md-5 col-sm-8">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search categories..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-dark btn-sm px-3">Filter</button>
                <?php if (!empty($search)): ?>
                    <a href="view_category.php" class="btn btn-outline-secondary btn-sm">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Category Name</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th style="width: 120px;" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total_rows > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <?php $isActive = (strtolower($row['status']) === 'active'); ?>
                        <tr>
                            <td><span class="badge bg-light text-dark border">#<?php echo $row['id']; ?></span></td>
                            <td>
                                <div class="fw-bold text-dark fs-6"><?php echo htmlspecialchars($row['categories']); ?></div>
                            </td>
                            <td>
                                <span class="badge-status <?php echo $isActive ? 'active' : 'inactive'; ?>">
                                    <i class="bi bi-circle-fill" style="font-size: 6px;"></i>
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </span>
                            </td>
                            <td class="text-muted small">
                                <?php echo date("M d, Y h:i A", strtotime($row['created_at'])); ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="edit_category.php?id=<?php echo $row['id']; ?>" class="btn-action btn-action-edit" title="Edit Category">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete_category.php?id=<?php echo $row['id']; ?>" 
                                       class="btn-action btn-action-delete" 
                                       title="Delete Category"
                                       onclick="return confirm('Are you sure you want to delete category \'<?php echo addslashes($row['categories']); ?>\'?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                            No categories found matching your query.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>