<?php
session_start();
$page_title = "Add New Book";
$active_menu = "books";

include("../../includes/config.php");

$categories = mysqli_query($conn, "SELECT * FROM categories WHERE status='Active' ORDER BY categories ASC");
$error = "";

if (isset($_POST['save'])) {
    $category_id = (int)$_POST['category_id'];
    $book_name   = mysqli_real_escape_string($conn, trim($_POST['book_name']));
    $author      = mysqli_real_escape_string($conn, trim($_POST['author']));
    $price       = (float)$_POST['price'];
    $quantity    = (int)$_POST['quantity'];

    $image_name = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = "../../uploads/books/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($file_ext, $allowed)) {
            $image_name = time() . "_" . preg_replace('/[^a-zA-Z0-9_\.]/', '', $_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
        }
    }

    $sql = "INSERT INTO books (category_id, book_name, author, price, quantity, image)
            VALUES ('$category_id', '$book_name', '$author', '$price', '$quantity', '$image_name')";

    if (mysqli_query($conn, $sql)) {
        header("Location: view_book.php");
        exit();
    } else {
        $error = "Error adding book: " . mysqli_error($conn);
    }
}

include("../includes/header.php");
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="admin-card-title">
                    <i class="bi bi-journal-plus text-primary"></i> Add Book to Inventory
                </h3>
                <a href="view_book.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Books
                </a>
            </div>

            <div class="admin-card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 p-3 rounded-3 mb-4">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <div><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="add_book.php" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Category *</label>
                            <select name="category_id" class="form-select-admin" required>
                                <option value="">Select Category</option>
                                <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                                    <option value="<?php echo $cat['id']; ?>">
                                        <?php echo htmlspecialchars($cat['categories']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Book Title *</label>
                            <input type="text" name="book_name" class="form-control-admin" placeholder="e.g. Clean Code, To Kill a Mockingbird" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Author Name *</label>
                            <input type="text" name="author" class="form-control-admin" placeholder="e.g. Robert C. Martin" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label-custom">Price (₹) *</label>
                            <input type="number" step="0.01" name="price" class="form-control-admin" placeholder="0.00" min="0" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label-custom">Stock Quantity *</label>
                            <input type="number" name="quantity" class="form-control-admin" placeholder="Available copies" min="0" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label-custom">Cover Image (Optional)</label>
                            <input type="file" name="image" id="bookImageInput" class="form-control-admin" accept="image/*">
                            <small class="text-muted">Supported formats: JPG, PNG, WEBP. Recommended size: 600x800px.</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-4 mt-3 border-top">
                        <button type="submit" name="save" class="btn btn-primary-gradient px-4">
                            <i class="bi bi-check-lg me-1"></i> Save Book
                        </button>
                        <a href="view_book.php" class="btn btn-light border px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>