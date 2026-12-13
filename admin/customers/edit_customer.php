<?php
session_start();
$page_title = "Edit Customer";
$active_menu = "customers";

include("../../includes/config.php");

if (!isset($_GET['id'])) {
    header("Location: view_customer.php");
    exit();
}

$id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM customers WHERE id='$id' LIMIT 1");
if (mysqli_num_rows($result) === 0) {
    header("Location: view_customer.php");
    exit();
}
$row = mysqli_fetch_assoc($result);
$error = "";

if (isset($_POST['update'])) {
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email     = mysqli_real_escape_string($conn, trim($_POST['email']));
    $mobile    = mysqli_real_escape_string($conn, trim($_POST['mobile']));
    $address   = mysqli_real_escape_string($conn, trim($_POST['address']));

    if (empty($full_name) || empty($mobile)) {
        $error = "Name and mobile number are required.";
    } else {
        $sql = "UPDATE customers SET 
                full_name='$full_name',
                email='$email',
                mobile='$mobile',
                address='$address'
                WHERE id='$id'";

        if (mysqli_query($conn, $sql)) {
            header("Location: view_customer.php");
            exit();
        } else {
            $error = "Error updating customer: " . mysqli_error($conn);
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
                    <i class="bi bi-pencil-square text-warning"></i> Edit Customer #<?php echo $id; ?>
                </h3>
                <a href="view_customer.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Customers
                </a>
            </div>

            <div class="admin-card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 p-3 rounded-3 mb-4">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <div><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="edit_customer.php?id=<?php echo $id; ?>">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-custom">Full Name *</label>
                            <input type="text" name="full_name" class="form-control-admin" value="<?php echo htmlspecialchars($row['full_name']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Email Address *</label>
                            <input type="email" name="email" class="form-control-admin" value="<?php echo htmlspecialchars($row['email']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Mobile Number *</label>
                            <input type="tel" name="mobile" class="form-control-admin" value="<?php echo htmlspecialchars($row['mobile']); ?>" maxlength="10" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label-custom">Delivery Address *</label>
                            <textarea name="address" class="form-control-admin" rows="3" required><?php echo htmlspecialchars($row['address']); ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-4 mt-3 border-top">
                        <button type="submit" name="update" class="btn btn-primary-gradient px-4">
                            <i class="bi bi-check2 me-1"></i> Update Customer
                        </button>
                        <a href="view_customer.php" class="btn btn-light border px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>