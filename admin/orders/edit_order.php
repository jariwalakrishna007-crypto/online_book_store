<?php
session_start();
$page_title = "Edit Order";
$active_menu = "orders";

include("../../includes/config.php");

if (!isset($_GET['id'])) {
    header("Location: view_order.php");
    exit();
}

$id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM orders WHERE id='$id' LIMIT 1");
if (mysqli_num_rows($result) === 0) {
    header("Location: view_order.php");
    exit();
}
$row = mysqli_fetch_assoc($result);

$customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY full_name ASC");
$books = mysqli_query($conn, "SELECT * FROM books ORDER BY book_name ASC");
$error = "";

if (isset($_POST['update'])) {
    $customer_id = (int)$_POST['customer_id'];
    $book_id     = (int)$_POST['book_id'];
    $quantity    = (int)$_POST['quantity'];
    $total_price = (float)$_POST['total_price'];

    if ($customer_id <= 0 || $book_id <= 0 || $quantity <= 0) {
        $error = "Please fill in all required fields properly.";
    } else {
        $sql = "UPDATE orders SET 
                customer_id='$customer_id',
                book_id='$book_id',
                quantity='$quantity',
                total_price='$total_price'
                WHERE id='$id'";

        if (mysqli_query($conn, $sql)) {
            header("Location: view_order.php");
            exit();
        } else {
            $error = "Error updating order: " . mysqli_error($conn);
        }
    }
}

include("../includes/header.php");
?>

<div class="row justify-content-center">
    <div class="col-lg-7 col-md-9">
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="admin-card-title">
                    <i class="bi bi-pencil-square text-warning"></i> Edit Order #<?php echo $id; ?>
                </h3>
                <a href="view_order.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Orders
                </a>
            </div>

            <div class="admin-card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 p-3 rounded-3 mb-4">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <div><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="edit_order.php?id=<?php echo $id; ?>">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-custom">Customer *</label>
                            <select name="customer_id" class="form-select-admin" required>
                                <?php while ($cust = mysqli_fetch_assoc($customers)): ?>
                                    <option value="<?php echo $cust['id']; ?>" <?php if ($cust['id'] == $row['customer_id']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($cust['full_name']); ?> (<?php echo htmlspecialchars($cust['mobile']); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label-custom">Book *</label>
                            <select name="book_id" id="bookSelect" class="form-select-admin" required>
                                <?php while ($book = mysqli_fetch_assoc($books)): ?>
                                    <option value="<?php echo $book['id']; ?>" data-price="<?php echo $book['price']; ?>" <?php if ($book['id'] == $row['book_id']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($book['book_name']); ?> - ₹<?php echo number_format($book['price'], 2); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Quantity *</label>
                            <input type="number" name="quantity" id="orderQuantity" class="form-control-admin" value="<?php echo $row['quantity']; ?>" min="1" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Total Amount (₹) *</label>
                            <input type="number" step="0.01" name="total_price" id="orderTotal" class="form-control-admin" value="<?php echo $row['total_price']; ?>" required>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-4 mt-3 border-top">
                        <button type="submit" name="update" class="btn btn-primary-gradient px-4">
                            <i class="bi bi-check2 me-1"></i> Update Order
                        </button>
                        <a href="view_order.php" class="btn btn-light border px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const bookSelect = document.getElementById("bookSelect");
    const quantityInput = document.getElementById("orderQuantity");
    const totalInput = document.getElementById("orderTotal");

    function calculateTotal() {
        const selectedOption = bookSelect.options[bookSelect.selectedIndex];
        if (selectedOption) {
            const price = parseFloat(selectedOption.getAttribute("data-price")) || 0;
            const qty = parseInt(quantityInput.value) || 1;
            totalInput.value = (price * qty).toFixed(2);
        }
    }

    bookSelect.addEventListener("change", calculateTotal);
    quantityInput.addEventListener("input", calculateTotal);
    quantityInput.addEventListener("change", calculateTotal);
});
</script>

<?php include("../includes/footer.php"); ?>