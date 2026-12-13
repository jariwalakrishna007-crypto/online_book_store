<?php
session_start();
$page_title = "Edit Book";
$active_menu = "books";

include("../../includes/config.php");

if (!isset($_GET['id'])) {
    header("Location: view_book.php");
    exit();
}

$id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM books WHERE id='$id' LIMIT 1");
if (mysqli_num_rows($result) === 0) {
    header("Location: view_book.php");
    exit();
}
$row = mysqli_fetch_assoc($result);

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY categories ASC");
$error = "";

if (isset($_POST['update'])) {
    $category_id = (int)$_POST['category_id'];
    $book_name   = mysqli_real_escape_string($conn, trim($_POST['book_name']));
    $author      = mysqli_real_escape_string($conn, trim($_POST['author']));
    $price       = (float)$_POST['price'];
    $quantity    = (int)$_POST['quantity'];

    $image_update_sql = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = "../../uploads/books/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($file_ext, $allowed)) {
            $new_image = time() . "_" . preg_replace('/[^a-zA-Z0-9_\.]/', '', $_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_image)) {
                // Delete old image if exists
                if (!empty($row['image']) && file_exists($upload_dir . $row['image'])) {
                    unlink($upload_dir . $row['image']);
                }
                $image_update_sql = ", image='$new_image'";
            }
        }
    }

    $update = "UPDATE books SET 
               category_id='$category_id',
               book_name='$book_name',
               author='$author',
               price='$price',
               quantity='$quantity'
               $image_update_sql
               WHERE id='$id'";

    if (mysqli_query($conn, $update)) {
        header("Location: view_book.php");
        exit();
    } else {
        $error = "Error updating book: " . mysqli_error($conn);
    }
}

include("../includes/header.php");
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="admin-card-title">
                    <i class="bi bi-pencil-square text-warning"></i> Edit Book #<?php echo $id; ?>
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

                <form method="POST" action="edit_book.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Category *</label>
                            <select name="category_id" class="form-select-admin" required>
                                <option value="">Select Category</option>
                                <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $row['category_id']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($cat['categories']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Book Title *</label>
                            <input type="text" name="book_name" class="form-control-admin" value="<?php echo htmlspecialchars($row['book_name']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Author Name *</label>
                            <input type="text" name="author" class="form-control-admin" value="<?php echo htmlspecialchars($row['author']); ?>" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label-custom">Price (₹) *</label>
                            <input type="number" step="0.01" name="price" class="form-control-admin" value="<?php echo $row['price']; ?>" min="0" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label-custom">Stock Quantity *</label>
                            <input type="number" name="quantity" class="form-control-admin" value="<?php echo $row['quantity']; ?>" min="0" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label-custom">Current Cover</label>
                            <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 border mb-2">
                                <?php
                                    $cover_src = "../../assets/images/book-placeholder.svg";
                                    if (!empty($row['image']) && file_exists(__DIR__ . "/../../uploads/books/" . $row['image'])) {
                                        $cover_src = "../../uploads/books/" . htmlspecialchars($row['image']);
                                    }
                                ?>
                                <img src="<?php echo $cover_src; ?>" alt="Cover" class="rounded-2 border shadow-sm" style="width: 55px; height: 75px; object-fit: cover;" onerror="this.src='../../assets/images/book-placeholder.svg'">
                                <div>
                                    <div class="fw-semibold text-dark small">
                                        <?php echo !empty($row['image']) ? htmlspecialchars($row['image']) : "No custom cover uploaded"; ?>
                                    </div>
                                    <small class="text-muted">Upload a new image below to replace this cover.</small>
                                </div>
                            </div>
                            
                            <label class="form-label-custom">Upload Replacement Cover (Optional)</label>
                            <input type="file" name="image" class="form-control-admin" accept="image/*">
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-4 mt-3 border-top">
                        <button type="submit" name="update" class="btn btn-primary-gradient px-4">
                            <i class="bi bi-check2 me-1"></i> Update Book
                        </button>
                        <a href="view_book.php" class="btn btn-light border px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>