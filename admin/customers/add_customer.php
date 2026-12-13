<?php
session_start();
$page_title = "Add Customer";
$active_menu = "customers";

include("../../includes/config.php");

$error = "";

if (isset($_POST['save'])) {
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email     = mysqli_real_escape_string($conn, trim($_POST['email']));
    $mobile    = mysqli_real_escape_string($conn, trim($_POST['mobile']));
    $address   = mysqli_real_escape_string($conn, trim($_POST['address']));

    if (empty($full_name) || empty($mobile)) {
        $error = "Name and mobile number are required.";
    } else {
        $sql = "INSERT INTO customers (full_name, email, mobile, address)
                VALUES ('$full_name', '$email', '$mobile', '$address')";

        if (mysqli_query($conn, $sql)) {
            header("Location: view_customer.php");
            exit();
        } else {
            $error = "Error adding customer: " . mysqli_error($conn);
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
                    <i class="bi bi-person-plus-fill text-primary"></i> Create Customer Profile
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

                <form method="POST" action="add_customer.php">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-custom">Full Name *</label>
                            <input type="text" name="full_name" class="form-control-admin" placeholder="e.g. Priyanshi Patel" required autofocus>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Email Address *</label>
                            <input type="email" name="email" class="form-control-admin" placeholder="customer@domain.com" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Mobile Number *</label>
                            <input type="tel" name="mobile" class="form-control-admin" placeholder="10-digit mobile number" maxlength="10" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label-custom">Delivery Address *</label>
                            <textarea name="address" class="form-control-admin" rows="3" placeholder="Full residential or shipping address" required></textarea>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-4 mt-3 border-top">
                        <button type="submit" name="save" class="btn btn-primary-gradient px-4">
                            <i class="bi bi-check-lg me-1"></i> Save Customer
                        </button>
                        <a href="view_customer.php" class="btn btn-light border px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>