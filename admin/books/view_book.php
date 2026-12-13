<?php
session_start();
$page_title = "Manage Books";
$active_menu = "books";

include("../../includes/config.php");
include("../includes/header.php");

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$where_clauses = ["1=1"];
if (!empty($search)) {
    $where_clauses[] = "(books.book_name LIKE '%$search%' OR books.author LIKE '%$search%')";
}
if ($category_filter > 0) {
    $where_clauses[] = "books.category_id = $category_filter";
}
$where_sql = implode(" AND ", $where_clauses);

$sql = "
    SELECT books.*, categories.categories AS category_name
    FROM books
    LEFT JOIN categories ON books.category_id = categories.id
    WHERE $where_sql
    ORDER BY books.id DESC
";
$result = mysqli_query($conn, $sql);
$total_books = mysqli_num_rows($result);

// Get all categories for filter dropdown
$cat_query = mysqli_query($conn, "SELECT * FROM categories ORDER BY categories ASC");
?>

<div class="admin-card">
    <div class="admin-card-header">
        <div class="d-flex align-items-center gap-3">
            <h3 class="admin-card-title">
                <i class="bi bi-journal-bookmark-fill text-primary"></i> Books Inventory
            </h3>
            <span class="badge bg-primary rounded-pill"><?php echo $total_books; ?> Books</span>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="add_book.php" class="btn btn-primary-gradient btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Add New Book
            </a>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="p-3 border-bottom bg-light">
        <form method="GET" action="view_book.php" class="row g-2 align-items-center">
            <div class="col-md-5 col-sm-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search book title or author..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <select name="category" class="form-select">
                    <option value="0">All Categories</option>
                    <?php while ($cat = mysqli_fetch_assoc($cat_query)): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php if ($category_filter == $cat['id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($cat['categories']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-dark btn-sm px-3">Filter</button>
                <?php if (!empty($search) || $category_filter > 0): ?>
                    <a href="view_book.php" class="btn btn-outline-secondary btn-sm">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Books Table -->
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th style="width: 90px;">Cover</th>
                    <th>Book Title & Author</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock Level</th>
                    <th style="width: 120px;" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total_books > 0): ?>
                    <?php while ($book = mysqli_fetch_assoc($result)): ?>
                        <?php
                            $cover_src = "../../assets/images/book-placeholder.svg";
                            if (!empty($book['image']) && file_exists(__DIR__ . "/../../uploads/books/" . $book['image'])) {
                                $cover_src = "../../uploads/books/" . htmlspecialchars($book['image']);
                            }
                            $is_low = ($book['quantity'] > 0 && $book['quantity'] <= 5);
                            $is_out = ($book['quantity'] <= 0);
                        ?>
                        <tr>
                            <td><span class="badge bg-light text-dark border">#<?php echo $book['id']; ?></span></td>
                            <td>
                                <img src="<?php echo $cover_src; ?>" 
                                     alt="Cover" 
                                     class="rounded-2 shadow-sm border" 
                                     style="width: 50px; height: 68px; object-fit: cover;"
                                     onerror="this.src='../../assets/images/book-placeholder.svg'">
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-6"><?php echo htmlspecialchars($book['book_name']); ?></div>
                                <div class="text-muted small"><i class="bi bi-pen me-1"></i><?php echo htmlspecialchars($book['author']); ?></div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <?php echo htmlspecialchars($book['category_name'] ?? 'Uncategorized'); ?>
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-primary fs-6">₹<?php echo number_format($book['price'], 2); ?></span>
                            </td>
                            <td>
                                <?php if ($is_out): ?>
                                    <span class="badge bg-danger">Out of Stock (0)</span>
                                <?php elseif ($is_low): ?>
                                    <span class="badge-status low-stock">
                                        <i class="bi bi-exclamation-triangle-fill"></i> Low Stock (<?php echo $book['quantity']; ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="badge-status active">
                                        <i class="bi bi-check-circle-fill"></i> In Stock (<?php echo $book['quantity']; ?>)
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn-action btn-action-edit" title="Edit Book">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete_book.php?id=<?php echo $book['id']; ?>" 
                                       class="btn-action btn-action-delete" 
                                       title="Delete Book"
                                       onclick="return confirm('Are you sure you want to delete \'<?php echo addslashes($book['book_name']); ?>\'?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                            No books found in the inventory.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>