<?php
define('INC_GUARD', true);
require_once 'config.php';

$page_title = 'Transactions';
$active_nav = 'txn';
$flash = getFlash();
$db   = db();

// Filters
$search  = clean($_GET['q']      ?? '');
$method  = clean($_GET['method'] ?? '');
$status  = clean($_GET['status'] ?? '');
$from    = clean($_GET['from']   ?? '');
$to      = clean($_GET['to']     ?? '');

$where = "WHERE 1=1";
if ($search) $where .= " AND (t.txn_id LIKE '%$search%' OR t.order_id LIKE '%$search%'
                           OR c.full_name LIKE '%$search%' OR t.payment_ref LIKE '%$search%')";
if ($method) $where .= " AND t.payment_method='$method'";
if ($status) $where .= " AND t.status='$status'";
if ($from)   $where .= " AND t.txn_date>='$from'";
if ($to)     $where .= " AND t.txn_date<='$to'";

$rows = $db->query("
    SELECT t.*, c.full_name, o.order_amount,
           o.payment_status AS ord_pay_status
    FROM transactions t
    JOIN customers c ON c.customer_id = t.customer_id
    JOIN orders    o ON o.order_id    = t.order_id
    $where
    ORDER BY t.created_at DESC
");

// Summary stats (all matching filter)
$stats = $db->query("
    SELECT
        COUNT(*)                                          AS txn_count,
        COALESCE(SUM(CASE WHEN t.status='Completed' THEN t.amount END),0) AS total_received,
        COALESCE(SUM(CASE WHEN t.status='Pending'   THEN t.amount END),0) AS total_pending,
        COALESCE(SUM(CASE WHEN t.status='Refunded'  THEN t.amount END),0) AS total_refunded
    FROM transactions t
    JOIN customers c ON c.customer_id=t.customer_id
    JOIN orders    o ON o.order_id=t.order_id
    $where
")->fetch_assoc();

// Overall outstanding balance
$outstanding = $db->query("
    SELECT COALESCE(SUM(balance_due),0) bal
    FROM orders WHERE payment_status != 'Paid' AND status != 'Cancelled'
")->fetch_assoc()['bal'];

$methods  = ['Cash','Mobile Money','Bank Transfer','Card','Cheque'];
$statuses = ['Completed','Pending','Failed','Refunded'];

$sColor = ['Completed'=>'badge-green','Pending'=>'badge-yellow','Failed'=>'badge-red','Refunded'=>'badge-navy'];
$mIcon  = ['Cash'=>'💵','Mobile Money'=>'📱','Bank Transfer'=>'🏦','Card'=>'💳','Cheque'=>'📄'];

include 'header.php';
?>

<div class="page-title-bar">
    <h1>Transactions</h1>
    <p>Payment history and financial records</p>
</div>

<div class="page-wrap">

    <?php if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?>">
        <span><?= $flash['type']==='success' ? '✅' : '❌' ?></span>
        <?= htmlspecialchars($flash['msg']) ?>
    </div>
    <?php endif; ?>

    <!-- Summary Stats -->
    <div class="txn-summary">
        <div class="txn-stat green">
            <div class="s-val"><?= money($stats['total_received']) ?></div>
            <div class="s-lbl">💰 Total Received</div>
        </div>
        <div class="txn-stat orange">
            <div class="s-val"><?= money($stats['total_pending']) ?></div>
            <div class="s-lbl">⏳ Pending Payments</div>
        </div>
        <div class="txn-stat red">
            <div class="s-val"><?= money($outstanding) ?></div>
            <div class="s-lbl">⚠️ Outstanding Balance</div>
        </div>
        <div class="txn-stat">
            <div class="s-val"><?= money($stats['total_refunded']) ?></div>
            <div class="s-lbl">↩️ Refunded</div>
        </div>
        <div class="txn-stat">
            <div class="s-val"><?= number_format($stats['txn_count']) ?></div>
            <div class="s-lbl">📋 Transactions</div>
        </div>
    </div>

    <!-- Filter Bar -->
    <form method="GET" style="margin-bottom:1.25rem">
        <div style="display:flex;flex-wrap:wrap;gap:.6rem;align-items:center">
            <input type="text" name="q" class="form-control"
                   style="flex:1;min-width:180px;max-width:260px;padding:.5rem .9rem;font-size:.85rem"
                   placeholder="🔍 Search ID, order, customer…" value="<?= htmlspecialchars($search) ?>">

            <select name="method" class="form-control" style="width:160px;padding:.5rem;font-size:.85rem">
                <option value="">All Methods</option>
                <?php foreach($methods as $m): ?>
                <option value="<?= $m ?>" <?= $method===$m?'selected':'' ?>><?= $m ?></option>
                <?php endforeach; ?>
            </select>

            <select name="status" class="form-control" style="width:140px;padding:.5rem;font-size:.85rem">
                <option value="">All Statuses</option>
                <?php foreach($statuses as $s): ?>
                <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>

            <input type="date" name="from" class="form-control"
                   style="width:145px;padding:.5rem;font-size:.85rem"
                   value="<?= htmlspecialchars($from) ?>" title="From date">
            <span style="color:var(--gray-400);font-size:.85rem">to</span>
            <input type="date" name="to" class="form-control"
                   style="width:145px;padding:.5rem;font-size:.85rem"
                   value="<?= htmlspecialchars($to) ?>" title="To date">

            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <?php if($search||$method||$status||$from||$to): ?>
            <a href="transactions.php" class="btn btn-sm" style="background:var(--gray-100);color:var(--gray-600)">✕ Clear</a>
            <?php endif; ?>

            <a href="record_payment.php" class="btn btn-accent" style="margin-left:auto">💳 Record Payment</a>
        </div>
    </form>

    <!-- Transactions Table -->
    <div class="card">
        <div class="table-wrap">
            <table class="data-tbl">
                <thead>
                    <tr>
                        <th>TXN ID</th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Reference</th>
                        <th>Status</th>
                        <th>Order Payment</th>
                        <th>Receipt</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($rows->num_rows === 0): ?>
                    <tr><td colspan="10" class="tbl-empty">
                        <span class="icon">💳</span>
                        No transactions found.
                        <a href="record_payment.php">Record the first payment →</a>
                    </td></tr>
                <?php else: while ($r = $rows->fetch_assoc()):
                    $psBadge = ['Paid'=>'badge-paid','Partial'=>'badge-partial','Unpaid'=>'badge-unpaid'];
                ?>
                    <tr>
                        <td><code style="font-size:.78rem"><?= htmlspecialchars($r['txn_id']) ?></code></td>
                        <td>
                            <a href="orders.php?q=<?= urlencode($r['order_id']) ?>"
                               style="color:var(--navy);font-weight:700;font-size:.82rem">
                                <?= htmlspecialchars($r['order_id']) ?>
                            </a>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($r['full_name']) ?></strong><br>
                            <small style="color:var(--gray-400)"><?= htmlspecialchars($r['customer_id']) ?></small>
                        </td>
                        <td><?= dateHuman($r['txn_date']) ?></td>
                        <td>
                            <strong style="color:var(--green);font-size:1rem"><?= money($r['amount']) ?></strong>
                        </td>
                        <td>
                            <span class="method-pill">
                                <?= $mIcon[$r['payment_method']] ?? '💳' ?>
                                <?= htmlspecialchars($r['payment_method']) ?>
                            </span>
                        </td>
                        <td style="font-size:.82rem;color:var(--gray-600)">
                            <?= $r['payment_ref'] ? htmlspecialchars($r['payment_ref']) : '<span style="color:var(--gray-400)">—</span>' ?>
                        </td>
                        <td>
                            <span class="badge <?= $sColor[$r['status']] ?? 'badge-gray' ?>">
                                <?= $r['status'] ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?= $psBadge[$r['ord_pay_status']] ?? 'badge-gray' ?>">
                                <?= $r['ord_pay_status'] ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm"
                                    style="background:var(--blue-pale);color:var(--navy)"
                                    onclick="showReceipt(<?= htmlspecialchars(json_encode($r)) ?>)">
                                🧾 View
                            </button>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Outstanding Orders Panel -->
    <div style="margin-top:2rem">
        <div class="card">
            <div class="card-header">
                <span>⚠️</span>
                <span class="card-title">Orders with Outstanding Balance</span>
                <a href="record_payment.php" style="margin-left:auto;font-size:.82rem;color:var(--navy);font-weight:700;text-decoration:underline">Record Payment →</a>
            </div>
            <div class="table-wrap">
                <table class="data-tbl">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Order Total</th>
                            <th>Paid</th>
                            <th>Balance Due</th>
                            <th>Payment Status</th>
                            <th>Progress</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $unpaid = $db->query("
                        SELECT o.*, c.full_name
                        FROM orders o
                        JOIN customers c ON c.customer_id=o.customer_id
                        WHERE o.payment_status != 'Paid' AND o.status != 'Cancelled'
                        ORDER BY o.balance_due DESC LIMIT 20
                    ");
                    $psBadge2 = ['Paid'=>'badge-paid','Partial'=>'badge-partial','Unpaid'=>'badge-unpaid'];
                    if ($unpaid->num_rows === 0): ?>
                        <tr><td colspan="8" class="tbl-empty">
                            <span class="icon">✅</span> All orders are fully paid!
                        </td></tr>
                    <?php else: while($u=$unpaid->fetch_assoc()):
                        $pct = $u['order_amount'] > 0
                             ? min(100, ($u['amount_paid']/$u['order_amount'])*100)
                             : 0;
                    ?>
                        <tr>
                            <td><code style="font-size:.78rem"><?= htmlspecialchars($u['order_id']) ?></code></td>
                            <td><strong><?= htmlspecialchars($u['full_name']) ?></strong></td>
                            <td><?= money($u['order_amount']) ?></td>
                            <td style="color:var(--green);font-weight:700"><?= money($u['amount_paid']) ?></td>
                            <td style="color:var(--red);font-weight:700"><?= money($u['balance_due']) ?></td>
                            <td><span class="badge <?= $psBadge2[$u['payment_status']] ?? 'badge-gray' ?>"><?= $u['payment_status'] ?></span></td>
                            <td style="min-width:120px">
                                <div class="pay-bar-bg">
                                    <div class="pay-bar-fill" style="width:<?= round($pct) ?>%"></div>
                                </div>
                                <div class="pay-label"><?= round($pct) ?>% paid</div>
                            </td>
                            <td>
                                <a href="record_payment.php?order_id=<?= urlencode($u['order_id']) ?>"
                                   class="btn btn-accent btn-sm">💳 Pay</a>
                            </td>
                        </tr>
                    <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- ── RECEIPT MODAL ─── -->
<div class="modal-overlay" id="receiptModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3>🧾 Payment Receipt</h3>
            <button class="modal-close" onclick="closeReceipt()">✕</button>
        </div>
        <div class="modal-body" id="receiptBody"></div>
    </div>
</div>

<script>
const mIcon = <?= json_encode($mIcon) ?>;

function money(n) {
    return 'RWF ' + Math.round(n).toLocaleString();
}

function showReceipt(r) {
    const icon = mIcon[r.payment_method] || '💳';
    const statusColor = {Completed:'#16a34a',Pending:'#ca8a04',Failed:'#dc2626',Refunded:'#7c3aed'};
    const sc = statusColor[r.status] || '#374151';

    document.getElementById('receiptBody').innerHTML = `
        <div style="text-align:center;margin-bottom:1.25rem">
            <div style="font-size:2.5rem">🧾</div>
            <div style="font-size:.72rem;font-weight:700;letter-spacing:.08em;color:#9ca3af;text-transform:uppercase;margin-top:.5rem">
                Official Payment Receipt
            </div>
        </div>
        <div class="receipt-row"><span class="label">Transaction ID</span><span class="value" style="font-family:monospace">${r.txn_id}</span></div>
        <div class="receipt-row"><span class="label">Order ID</span><span class="value" style="font-family:monospace">${r.order_id}</span></div>
        <div class="receipt-row"><span class="label">Customer</span><span class="value">${r.full_name}</span></div>
        <div class="receipt-row"><span class="label">Date</span><span class="value">${r.txn_date}</span></div>
        <div class="receipt-row"><span class="label">Payment Method</span><span class="value">${icon} ${r.payment_method}</span></div>
        ${r.payment_ref ? `<div class="receipt-row"><span class="label">Reference</span><span class="value">${r.payment_ref}</span></div>` : ''}
        ${r.notes ? `<div class="receipt-row"><span class="label">Notes</span><span class="value" style="font-weight:500;max-width:60%;text-align:right">${r.notes}</span></div>` : ''}
        <div class="receipt-row"><span class="label">Status</span>
            <span class="value" style="color:${sc};font-weight:800">${r.status}</span>
        </div>
        <div class="receipt-total">
            <span>Amount Paid</span>
            <span>${money(r.amount)}</span>
        </div>
        <div style="text-align:center;margin-top:1rem">
            <button onclick="window.print()" class="btn btn-outline btn-sm" style="gap:.4rem">🖨️ Print</button>
        </div>`;

    document.getElementById('receiptModal').classList.add('open');
}

function closeReceipt() {
    document.getElementById('receiptModal').classList.remove('open');
}

document.getElementById('receiptModal').addEventListener('click', function(e) {
    if (e.target === this) closeReceipt();
});

document.addEventListener('keydown', e => { if(e.key==='Escape') closeReceipt(); });
</script>

<?php include 'footer.php'; ?>
