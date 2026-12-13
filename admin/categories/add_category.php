<?php
session_start();
$page_title = "Add Category";
$active_menu = "categories";

include("../../includes/config.php");

$error = "";

if (isset($_POST['save'])) {
    $category_name = mysqli_real_escape_string($conn, trim($_POST['category_name']));
    $status = mysqli_real_escape_string($conn, trim($_POST['status']));

    if (empty($category_name)) {
        $error = "Category name cannot be empty.";
    } else {
        $sql = "INSERT INTO categories (categories, status) VALUES ('$category_name', '$status')";
        if (mysqli_query($conn, $sql)) {
            header("Location: view_category.php");
            exit();
        } else {
            $error = "Database Error: " . mysqli_error($conn);
        }
    }
}

include("../includes/header.php");
?>

<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="admin-card-title">
                    <i class="bi bi-folder-plus text-primary"></i> Create Category
                </h3>
                <a href="view_category.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to List
                </a>
            </div>

            <div class="admin-card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 p-3 rounded-3 mb-4">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <div><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="add_category.php">
                    <div class="mb-3">
                        <label class="form-label-custom">Category Name *</label>
                        <input type="text" 
                               name="category_name" 
                               class="form-control-admin" 
                               placeholder="e.g. Science Fiction, Technology, Biography" 
                               required 
                               autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label-custom">Publish Status *</label>
                        <select name="status" class="form-select-admin" required>
                            <option value="Active" selected>Active (Visible in Store)</option>
                            <option value="Inactive">Inactive (Hidden)</option>
                        </select>
                        <small class="text-muted">Inactive categories will not appear on the customer storefront.</small>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-2 border-top">
                        <button type="submit" name="save" class="btn btn-primary-gradient px-4">
                            <i class="bi bi-check-lg me-1"></i> Save Category
                        </button>
                        <a href="view_category.php" class="btn btn-light border px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>