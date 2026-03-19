<?php
define('INC_GUARD', true);
require_once 'config.php';

$page_title = 'Record Payment';
$active_nav = 'txn';
$errors = [];
$old    = [];
$db     = db();

// Pre-select order from query string
$pre_order = clean($_GET['order_id'] ?? '');

// Load orders that still have a balance
$open_orders = $db->query("
    SELECT o.order_id, o.customer_id, c.full_name,
           o.order_amount, o.amount_paid,
           (o.order_amount - o.amount_paid) AS balance
    FROM orders o
    JOIN customers c ON c.customer_id = o.customer_id
    WHERE o.payment_status != 'Paid'
      AND o.status != 'Cancelled'
    ORDER BY o.order_date DESC
");
$orders_list = [];
while ($r = $open_orders->fetch_assoc()) $orders_list[] = $r;

// ── Process POST ───────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;

    $txn_id  = clean($_POST['txn_id']         ?? '');
    $ord_id  = clean($_POST['order_id']        ?? '');
    $txn_dt  = clean($_POST['txn_date']        ?? '');
    $amount  = floatval($_POST['amount']       ?? 0);
    $method  = clean($_POST['payment_method']  ?? '');
    $ref     = clean($_POST['payment_ref']     ?? '');
    $status  = clean($_POST['txn_status']      ?? 'Completed');
    $notes   = clean($_POST['notes']           ?? '');

    // Validate
    if (!$txn_id)  $errors[] = 'Transaction ID is required.';
    if (!$ord_id)  $errors[] = 'Please select an Order.';
    if (!$txn_dt)  $errors[] = 'Transaction Date is required.';
    if ($amount <= 0) $errors[] = 'Amount must be greater than zero.';
    if (!$method)  $errors[] = 'Payment Method is required.';

    // Fetch order details for validation
    $ord_row = null;
    if ($ord_id) {
        $res = $db->query("SELECT * FROM orders WHERE order_id='$ord_id'");
        if ($res->num_rows === 0) $errors[] = "Order '$ord_id' not found.";
        else $ord_row = $res->fetch_assoc();
    }

    if ($ord_row && $amount > ($ord_row['order_amount'] - $ord_row['amount_paid']) && $status === 'Completed') {
        $balance = $ord_row['order_amount'] - $ord_row['amount_paid'];
        $errors[] = 'Amount exceeds outstanding balance of ' . money($balance) . '.';
    }

    if (empty($errors)) {
        // Duplicate txn_id check
        $chk = $db->query("SELECT txn_id FROM transactions WHERE txn_id='$txn_id'");
        if ($chk->num_rows > 0) {
            $errors[] = "Transaction ID '$txn_id' already exists.";
        } else {
            $db->begin_transaction();
            try {
                // Insert transaction
                $cust_id = $ord_row['customer_id'];
                $db->query("INSERT INTO transactions
                    (txn_id, order_id, customer_id, txn_date, amount, payment_method, payment_ref, status, notes)
                    VALUES ('$txn_id','$ord_id','$cust_id','$txn_dt',$amount,'$method','$ref','$status','$notes')");

                // Update order payment fields only if Completed
                if ($status === 'Completed') {
                    $new_paid = $ord_row['amount_paid'] + $amount;
                    $balance  = $ord_row['order_amount'] - $new_paid;
                    $pay_stat = $balance <= 0 ? 'Paid'
                              : ($new_paid > 0 ? 'Partial' : 'Unpaid');
                    $db->query("UPDATE orders
                                SET amount_paid=$new_paid,
                                    balance_due=$balance,
                                    payment_status='$pay_stat'
                                WHERE order_id='$ord_id'");
                }

                $db->commit();
                flash('success', "Payment of " . money($amount) . " recorded for order '$ord_id' (TXN: $txn_id).");
                header('Location: transactions.php');
                exit;
            } catch (Exception $e) {
                $db->rollback();
                $errors[] = 'Transaction failed: ' . $e->getMessage();
            }
        }
    }
}

include 'header.php';
?>

<div class="page-title-bar">
    <h1>Record Payment</h1>
    <p>Record a payment transaction against an order</p>
</div>

<div class="form-outer" style="max-width:700px">

    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <span>❌</span>
        <div><strong>Please fix the following:</strong>
        <ul><?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
        </div>
    </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="" id="txnForm">

            <div class="form-row">
                <!-- Transaction ID -->
                <div class="form-group">
                    <label class="form-label">Transaction ID <span class="req">*</span></label>
                    <input type="text" name="txn_id" class="form-control"
                           placeholder="e.g. TXN-20240301-001"
                           value="<?= htmlspecialchars($old['txn_id'] ?? 'TXN-'.date('Ymd').'-'.rand(100,999)) ?>" required>
                </div>

                <!-- Transaction Date -->
                <div class="form-group">
                    <label class="form-label">Transaction Date <span class="req">*</span></label>
                    <input type="date" name="txn_date" class="form-control"
                           value="<?= htmlspecialchars($old['txn_date'] ?? date('Y-m-d')) ?>" required>
                </div>
            </div>

            <!-- Order Selection -->
            <div class="form-group">
                <label class="form-label">Order <span class="req">*</span></label>
                <select name="order_id" class="form-control" id="orderSel" required onchange="fillOrderInfo(this)">
                    <option value="">-- Select Order --</option>
                    <?php foreach($orders_list as $o): ?>
                    <option value="<?= $o['order_id'] ?>"
                            data-balance="<?= $o['balance'] ?>"
                            data-total="<?= $o['order_amount'] ?>"
                            data-paid="<?= $o['amount_paid'] ?>"
                            data-customer="<?= htmlspecialchars($o['full_name']) ?>"
                        <?= (($old['order_id'] ?? $pre_order) === $o['order_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($o['order_id']) ?> — <?= htmlspecialchars($o['full_name']) ?>
                        (Balance: <?= money($o['balance']) ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Order Info Panel -->
            <div id="orderInfo" style="display:none;background:var(--blue-pale);border-radius:var(--radius-sm);padding:1rem 1.25rem;margin-bottom:1rem;font-size:.875rem">
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;text-align:center">
                    <div>
                        <div style="color:var(--gray-400);font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em">Order Total</div>
                        <div id="infoTotal" style="font-weight:800;color:var(--navy);font-size:1.05rem"></div>
                    </div>
                    <div>
                        <div style="color:var(--gray-400);font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em">Paid So Far</div>
                        <div id="infoPaid" style="font-weight:800;color:var(--green);font-size:1.05rem"></div>
                    </div>
                    <div>
                        <div style="color:var(--gray-400);font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em">Balance Due</div>
                        <div id="infoBalance" style="font-weight:800;color:var(--red);font-size:1.05rem"></div>
                    </div>
                </div>
                <div class="pay-progress" style="margin-top:.75rem">
                    <div class="pay-bar-bg"><div class="pay-bar-fill" id="infoBar" style="width:0%"></div></div>
                </div>
            </div>

            <div class="form-row">
                <!-- Amount -->
                <div class="form-group">
                    <label class="form-label">Amount (<?= CURRENCY ?>) <span class="req">*</span></label>
                    <input type="number" name="amount" id="amountInp" class="form-control"
                           placeholder="0"
                           min="1" step="1"
                           value="<?= htmlspecialchars($old['amount'] ?? '') ?>" required>
                    <span class="form-hint" id="maxHint"></span>
                </div>

                <!-- Payment Method -->
                <div class="form-group">
                    <label class="form-label">Payment Method <span class="req">*</span></label>
                    <select name="payment_method" class="form-control" required>
                        <option value="">-- Select Method --</option>
                        <?php foreach(['Cash','Mobile Money','Bank Transfer','Card','Cheque'] as $m): ?>
                        <option value="<?= $m ?>"
                            <?= (($old['payment_method'] ?? '') === $m) ? 'selected' : '' ?>><?= $m ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <!-- Payment Reference -->
                <div class="form-group">
                    <label class="form-label">Payment Reference / Receipt No.</label>
                    <input type="text" name="payment_ref" class="form-control"
                           placeholder="e.g. MM Txn ID, Cheque No."
                           value="<?= htmlspecialchars($old['payment_ref'] ?? '') ?>">
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label class="form-label">Transaction Status</label>
                    <select name="txn_status" class="form-control">
                        <?php foreach(['Completed','Pending','Failed','Refunded'] as $s): ?>
                        <option value="<?= $s ?>"
                            <?= (($old['txn_status'] ?? 'Completed') === $s) ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Notes -->
            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control"
                          placeholder="Any additional payment notes…"><?= htmlspecialchars($old['notes'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💳 Record Payment</button>
                <a href="transactions.php" class="back-link">← Back to Transactions</a>
                <a href="index.php" class="back-link">Back to Home</a>
            </div>

        </form>
    </div>
</div>

<script>
function money(n) {
    return 'RWF ' + Math.round(n).toLocaleString();
}

function fillOrderInfo(sel) {
    const opt = sel.options[sel.selectedIndex];
    const panel = document.getElementById('orderInfo');
    if (!opt.value) { panel.style.display = 'none'; return; }

    const total   = parseFloat(opt.dataset.total   || 0);
    const paid    = parseFloat(opt.dataset.paid    || 0);
    const balance = parseFloat(opt.dataset.balance || 0);
    const pct     = total > 0 ? Math.min(100, (paid/total)*100) : 0;

    document.getElementById('infoTotal').textContent   = money(total);
    document.getElementById('infoPaid').textContent    = money(paid);
    document.getElementById('infoBalance').textContent = money(balance);
    document.getElementById('infoBar').style.width     = pct + '%';
    document.getElementById('maxHint').textContent     = 'Max payable: ' + money(balance);
    document.getElementById('amountInp').max           = balance;
    panel.style.display = 'block';
}

// Trigger on load if pre-selected
window.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('orderSel');
    if (sel.value) fillOrderInfo(sel);
});
</script>

<?php include 'footer.php'; ?>
