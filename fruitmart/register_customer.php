<?php
define('INC_GUARD', true);
require_once 'config.php';

$page_title = 'Customer Registration';
$active_nav = 'reg';
$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;
    $db  = db();

    $cid   = clean($_POST['customer_id'] ?? '');
    $name  = clean($_POST['full_name']   ?? '');
    $phone = clean($_POST['phone']       ?? '');
    $email = clean($_POST['email']       ?? '');
    $addr  = clean($_POST['address']     ?? '');
    $date  = clean($_POST['reg_date']    ?? '');
    $type  = clean($_POST['customer_type'] ?? '');

    // Validate
    if (!$cid)                                          $errors[] = 'Customer ID is required.';
    if (!$name)                                         $errors[] = 'Full Name is required.';
    if (!$phone)                                        $errors[] = 'Phone number is required.';
    if (!$email || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL))
                                                        $errors[] = 'A valid Email is required.';
    if (!$addr)                                         $errors[] = 'Address is required.';
    if (!$date)                                         $errors[] = 'Registration Date is required.';
    if (!in_array($type,['Retail','Wholesale','VIP','Corporate']))
                                                        $errors[] = 'Please select a valid Customer Type.';

    if (empty($errors)) {
        // Duplicate check
        $chk = $db->query("SELECT customer_id FROM customers WHERE customer_id='$cid' OR email='$email'");
        if ($chk->num_rows > 0) {
            $errors[] = 'Customer ID or Email already exists in the system.';
        } else {
            $sql = "INSERT INTO customers (customer_id,full_name,phone,email,address,reg_date,customer_type)
                    VALUES ('$cid','$name','$phone','$email','$addr','$date','$type')";
            if ($db->query($sql)) {
                flash('success', "Customer '{$name}' (ID: {$cid}) registered successfully!");
                header('Location: customers.php');
                exit;
            } else {
                $errors[] = 'Database error: ' . $db->error;
            }
        }
    }
}

include 'header.php';
?>

<div class="page-title-bar">
    <h1>Customer Registration</h1>
    <p>Add a new customer to the system</p>
</div>

<div class="form-outer">

    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <span>❌</span>
        <div><strong>Please correct the following errors:</strong>
        <ul><?php foreach($errors as $e): ?><li><?=htmlspecialchars($e)?></li><?php endforeach; ?></ul>
        </div>
    </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="" novalidate>

            <div class="form-row">
                <!-- Customer ID -->
                <div class="form-group">
                    <label class="form-label">Customer ID <span class="req">*</span></label>
                    <input type="text" name="customer_id" class="form-control"
                           placeholder="Enter Customer ID"
                           value="<?=htmlspecialchars($old['customer_id']??'')?>" required>
                    <span class="form-hint">e.g. CUST-001</span>
                </div>

                <!-- Full Name -->
                <div class="form-group">
                    <label class="form-label">Name <span class="req">*</span></label>
                    <input type="text" name="full_name" class="form-control"
                           placeholder="Enter Full Name"
                           value="<?=htmlspecialchars($old['full_name']??'')?>" required>
                </div>
            </div>

            <div class="form-row">
                <!-- Phone -->
                <div class="form-group">
                    <label class="form-label">Phone <span class="req">*</span></label>
                    <input type="tel" name="phone" class="form-control"
                           placeholder="Enter Phone Number"
                           value="<?=htmlspecialchars($old['phone']??'')?>" required>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label">Email <span class="req">*</span></label>
                    <input type="email" name="email" class="form-control"
                           placeholder="Enter Email Address"
                           value="<?=htmlspecialchars($old['email']??'')?>" required>
                </div>
            </div>

            <!-- Address -->
            <div class="form-group">
                <label class="form-label">Address <span class="req">*</span></label>
                <input type="text" name="address" class="form-control"
                       placeholder="Enter Address"
                       value="<?=htmlspecialchars($old['address']??'')?>" required>
            </div>

            <div class="form-row">
                <!-- Registration Date -->
                <div class="form-group">
                    <label class="form-label">Registration Date <span class="req">*</span></label>
                    <input type="date" name="reg_date" class="form-control"
                           value="<?=htmlspecialchars($old['reg_date']??date('Y-m-d'))?>" required>
                </div>

                <!-- Customer Type -->
                <div class="form-group">
                    <label class="form-label">Customer Type <span class="req">*</span></label>
                    <select name="customer_type" class="form-control" required>
                        <option value="">-- Select Type --</option>
                        <?php foreach(['Retail','Wholesale','VIP','Corporate'] as $t): ?>
                            <option value="<?=$t?>" <?=($old['customer_type']??'')===$t?'selected':''?>><?=$t?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Register</button>
                <a href="index.php" class="back-link">Back to Home</a>
            </div>

        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
