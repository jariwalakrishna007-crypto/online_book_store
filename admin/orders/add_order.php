<?php
session_start();
$page_title = "Create New Order";
$active_menu = "orders";

include("../../includes/config.php");

$customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY full_name ASC");
$books = mysqli_query($conn, "SELECT * FROM books ORDER BY book_name ASC");
$error = "";

if (isset($_POST['save'])) {
    $customer_id = (int)$_POST['customer_id'];
    $book_id     = (int)$_POST['book_id'];
    $quantity    = (int)$_POST['quantity'];
    $total_price = (float)$_POST['total_price'];

    if ($customer_id <= 0 || $book_id <= 0 || $quantity <= 0) {
        $error = "Please fill in all required fields properly.";
    } else {
        $sql = "INSERT INTO orders (customer_id, book_id, quantity, total_price)
                VALUES ('$customer_id', '$book_id', '$quantity', '$total_price')";

        if (mysqli_query($conn, $sql)) {
            // Deduct book stock
            mysqli_query($conn, "UPDATE books SET quantity = GREATEST(0, quantity - $quantity) WHERE id = $book_id");
            header("Location: view_order.php");
            exit();
        } else {
            $error = "Error creating order: " . mysqli_error($conn);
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
                    <i class="bi bi-cart-plus-fill text-success"></i> Create New Customer Order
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

                <form method="POST" action="add_order.php">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-custom">Select Customer *</label>
                            <select name="customer_id" class="form-select-admin" required>
                                <option value="">-- Choose Customer --</option>
                                <?php while ($cust = mysqli_fetch_assoc($customers)): ?>
                                    <option value="<?php echo $cust['id']; ?>">
                                        <?php echo htmlspecialchars($cust['full_name']); ?> (<?php echo htmlspecialchars($cust['mobile']); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <small class="text-muted">Need a new customer? <a href="../customers/add_customer.php" target="_blank">Add Customer here</a></small>
                        </div>

                        <div class="col-12">
                            <label class="form-label-custom">Select Book *</label>
                            <select name="book_id" id="bookSelect" class="form-select-admin" required>
                                <option value="" data-price="0">-- Choose Book --</option>
                                <?php while ($book = mysqli_fetch_assoc($books)): ?>
                                    <option value="<?php echo $book['id']; ?>" data-price="<?php echo $book['price']; ?>" data-stock="<?php echo $book['quantity']; ?>">
                                        <?php echo htmlspecialchars($book['book_name']); ?> - ₹<?php echo number_format($book['price'], 2); ?> (In Stock: <?php echo $book['quantity']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Quantity *</label>
                            <input type="number" name="quantity" id="orderQuantity" class="form-control-admin" value="1" min="1" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Total Amount (₹) *</label>
                            <input type="number" step="0.01" name="total_price" id="orderTotal" class="form-control-admin" placeholder="0.00" required>
                            <small class="text-muted">Automatically computed based on quantity & price.</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-4 mt-3 border-top">
                        <button type="submit" name="save" class="btn btn-primary-gradient px-4">
                            <i class="bi bi-check-lg me-1"></i> Confirm & Save Order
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
        const price = parseFloat(selectedOption.getAttribute("data-price")) || 0;
        const qty = parseInt(quantityInput.value) || 1;
        totalInput.value = (price * qty).toFixed(2);
    }

    bookSelect.addEventListener("change", calculateTotal);
    quantityInput.addEventListener("input", calculateTotal);
    quantityInput.addEventListener("change", calculateTotal);
});
</script>

<?php include("../includes/footer.php"); ?>