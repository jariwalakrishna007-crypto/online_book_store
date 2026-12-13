<?php
session_start();
$page_title = "Edit Category";
$active_menu = "categories";

include("../../includes/config.php");

if (!isset($_GET['id'])) {
    header("Location: view_category.php");
    exit();
}

$id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM categories WHERE id='$id' LIMIT 1");
if (mysqli_num_rows($result) === 0) {
    header("Location: view_category.php");
    exit();
}
$row = mysqli_fetch_assoc($result);
$error = "";

if (isset($_POST['update'])) {
    $category_name = mysqli_real_escape_string($conn, trim($_POST['category_name']));
    $status = mysqli_real_escape_string($conn, trim($_POST['status']));

    if (empty($category_name)) {
        $error = "Category name cannot be empty.";
    } else {
        $sql = "UPDATE categories SET categories='$category_name', status='$status' WHERE id='$id'";
        if (mysqli_query($conn, $sql)) {
            header("Location: view_category.php");
            exit();
        } else {
            $error = "Error updating category: " . mysqli_error($conn);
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
                    <i class="bi bi-pencil-square text-warning"></i> Edit Category #<?php echo $id; ?>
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

                <form method="POST" action="edit_category.php?id=<?php echo $id; ?>">
                    <div class="mb-3">
                        <label class="form-label-custom">Category Name *</label>
                        <input type="text" 
                               name="category_name" 
                               class="form-control-admin" 
                               value="<?php echo htmlspecialchars($row['categories']); ?>" 
                               required 
                               autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label-custom">Publish Status *</label>
                        <select name="status" class="form-select-admin" required>
                            <option value="Active" <?php if ($row['status'] === 'Active') echo 'selected'; ?>>Active (Visible in Store)</option>
                            <option value="Inactive" <?php if ($row['status'] === 'Inactive') echo 'selected'; ?>>Inactive (Hidden)</option>
                        </select>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-2 border-top">
                        <button type="submit" name="update" class="btn btn-primary-gradient px-4">
                            <i class="bi bi-check2 me-1"></i> Update Category
                        </button>
                        <a href="view_category.php" class="btn btn-light border px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>