<?php
define('INC_GUARD', true);
require_once 'config.php';

$page_title = 'Create Order';
$active_nav = 'create';
$errors = [];
$old = [];

$db = db();

// Load customers and products for dropdowns
$all_customers = $db->query("SELECT customer_id, full_name FROM customers ORDER BY full_name");
$customers = [];
while($r = $all_customers->fetch_assoc()) $customers[] = $r;

$all_products = $db->query("SELECT product_id, product_code, product_name, price, unit FROM products WHERE is_active=1 ORDER BY product_name");
$products = [];
while($r = $all_products->fetch_assoc()) $products[] = $r;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;

    $oid     = clean($_POST['order_id']     ?? '');
    $cid     = clean($_POST['customer_id']  ?? '');
    $odate   = clean($_POST['order_date']   ?? '');
    $status  = clean($_POST['status']       ?? 'Pending');
    $notes   = clean($_POST['notes']        ?? '');
    $pids    = $_POST['product_id'] ?? [];
    $qtys    = $_POST['qty']        ?? [];

    // Validate header
    if (!$oid)   $errors[] = 'Order ID is required.';
    if (!$cid)   $errors[] = 'Please select a Customer.';
    if (!$odate) $errors[] = 'Order Date is required.';

    // Build items
    $items = [];
    $total = 0;
    foreach ($pids as $i => $pid) {
        $pid = intval($pid);
        $qty = floatval($qtys[$i] ?? 0);
        if ($pid > 0 && $qty > 0) {
            $pr = $db->query("SELECT price, product_name FROM products WHERE product_id=$pid");
            if ($pr && $pr->num_rows > 0) {
                $prow    = $pr->fetch_assoc();
                $sub     = round($prow['price'] * $qty, 2);
                $total  += $sub;
                $items[] = ['pid'=>$pid,'qty'=>$qty,'price'=>$prow['price'],'sub'=>$sub,'name'=>$prow['product_name']];
            }
        }
    }
    if (empty($items)) $errors[] = 'Add at least one product with a quantity.';

    if (empty($errors)) {
        // Check duplicate order ID
        $chk = $db->query("SELECT order_id FROM orders WHERE order_id='$oid'");
        if ($chk->num_rows > 0) {
            $errors[] = "Order ID '$oid' already exists.";
        } else {
            $db->begin_transaction();
            try {
                $db->query("INSERT INTO orders (order_id,customer_id,order_date,order_amount,status,notes)
                            VALUES ('$oid','$cid','$odate',$total,'$status','$notes')");
                foreach ($items as $it) {
                    $db->query("INSERT INTO order_items (order_id,product_id,qty,unit_price,subtotal)
                                VALUES ('$oid',{$it['pid']},{$it['qty']},{$it['price']},{$it['sub']})");
                }
                $db->commit();
                flash('success', "Order '$oid' created successfully! Total: " . money($total));
                header('Location: orders.php');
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
    <h1>Create Order</h1>
    <p>Place a fruit order for a registered customer</p>
</div>

<div class="form-outer" style="max-width:780px">

    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <span>❌</span>
        <div><strong>Please fix:</strong>
        <ul><?php foreach($errors as $e): ?><li><?=htmlspecialchars($e)?></li><?php endforeach; ?></ul>
        </div>
    </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="" id="orderForm">

            <div class="form-row">
                <!-- Order ID -->
                <div class="form-group">
                    <label class="form-label">Order ID <span class="req">*</span></label>
                    <input type="text" name="order_id" class="form-control"
                           placeholder="Enter Order ID"
                           value="<?=htmlspecialchars($old['order_id']??'ORD-'.date('Ymd').'-'.rand(100,999))?>" required>
                    <span class="form-hint">e.g. ORD-20240301-001</span>
                </div>

                <!-- Customer -->
                <div class="form-group">
                    <label class="form-label">Customer ID <span class="req">*</span></label>
                    <select name="customer_id" class="form-control" required>
                        <option value="">Enter Customer ID</option>
                        <?php foreach($customers as $c): ?>
                        <option value="<?=$c['customer_id']?>"
                            <?=($old['customer_id']??'')===$c['customer_id']?'selected':''?>>
                            <?=htmlspecialchars($c['customer_id'])?> — <?=htmlspecialchars($c['full_name'])?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <!-- Order Date -->
                <div class="form-group">
                    <label class="form-label">Order Date <span class="req">*</span></label>
                    <input type="date" name="order_date" class="form-control"
                           value="<?=htmlspecialchars($old['order_date']??date('Y-m-d'))?>" required>
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <?php foreach(['Pending','Confirmed','Processing','Shipped','Delivered'] as $s): ?>
                        <option value="<?=$s?>" <?=($old['status']??'Pending')===$s?'selected':''?>><?=$s?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Notes -->
            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" placeholder="Delivery instructions, special requests…"><?=htmlspecialchars($old['notes']??'')?></textarea>
            </div>

            <!-- Order Amount label (mirrors screenshot) -->
            <div class="form-group">
                <label class="form-label">Order Amount <span class="req">*</span></label>
                <div class="items-box">
                    <div id="itemsList">
                        <div class="item-row">
                            <div class="form-group">
                                <label class="form-label" style="font-size:.72rem">Product</label>
                                <select name="product_id[]" class="form-control prod-sel">
                                    <option value="">-- Select Product --</option>
                                    <?php foreach($products as $p): ?>
                                    <option value="<?=$p['product_id']?>" data-price="<?=$p['price']?>">
                                        <?=htmlspecialchars($p['product_name'])?> (<?=money($p['price']).'/'.$p['unit']?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label" style="font-size:.72rem">Qty</label>
                                <input type="number" name="qty[]" class="form-control qty-inp"
                                       placeholder="0" min="0.1" step="0.1">
                            </div>
                            <div class="form-group">
                                <label class="form-label" style="font-size:.72rem">Subtotal</label>
                                <input type="text" class="form-control sub-disp" placeholder="0.00" readonly>
                            </div>
                            <button type="button" class="btn-del-row" onclick="delRow(this)" title="Remove">✕</button>
                        </div>
                    </div>
                    <button type="button" class="btn-add-row" onclick="addRow()">+ Add Product</button>

                    <div class="order-total-bar">
                        <span class="label">Enter Amount (Total)</span>
                        <span class="value" id="totalVal">RWF 0</span>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Order</button>
                <a href="index.php" class="back-link">Back to Home</a>
            </div>

        </form>
    </div>
</div>

<!-- Product options template for JS -->
<script>
const prodOptions = `<?php
    $opts = '<option value="">-- Select Product --</option>';
    foreach($products as $p)
        $opts .= '<option value="'.$p['product_id'].'" data-price="'.$p['price'].'">'.
                 htmlspecialchars($p['product_name']).' ('.number_format($p['price']).' RWF/'.$p['unit'].')</option>';
    echo $opts;
?>`;

function addRow() {
    const list = document.getElementById('itemsList');
    const div  = document.createElement('div');
    div.className = 'item-row';
    div.innerHTML = `
        <div class="form-group">
            <label class="form-label" style="font-size:.72rem">Product</label>
            <select name="product_id[]" class="form-control prod-sel">${prodOptions}</select>
        </div>
        <div class="form-group">
            <label class="form-label" style="font-size:.72rem">Qty</label>
            <input type="number" name="qty[]" class="form-control qty-inp" placeholder="0" min="0.1" step="0.1">
        </div>
        <div class="form-group">
            <label class="form-label" style="font-size:.72rem">Subtotal</label>
            <input type="text" class="form-control sub-disp" placeholder="0.00" readonly>
        </div>
        <button type="button" class="btn-del-row" onclick="delRow(this)" title="Remove">✕</button>`;
    list.appendChild(div);
    bindRow(div);
}

function delRow(btn) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length > 1) { btn.closest('.item-row').remove(); recalc(); }
}

function bindRow(row) {
    row.querySelector('.prod-sel').addEventListener('change', () => recalcRow(row));
    row.querySelector('.qty-inp').addEventListener('input',  () => recalcRow(row));
}

function recalcRow(row) {
    const sel   = row.querySelector('.prod-sel');
    const price = parseFloat(sel.options[sel.selectedIndex]?.dataset?.price || 0);
    const qty   = parseFloat(row.querySelector('.qty-inp').value || 0);
    const sub   = price * qty;
    row.querySelector('.sub-disp').value = sub > 0 ? 'RWF ' + sub.toLocaleString() : '';
    recalc();
}

function recalc() {
    let tot = 0;
    document.querySelectorAll('.sub-disp').forEach(el => {
        const v = parseFloat(el.value.replace(/[^0-9.]/g,'') || 0);
        tot += v;
    });
    document.getElementById('totalVal').textContent = 'RWF ' + tot.toLocaleString();
}

document.querySelectorAll('.item-row').forEach(bindRow);
</script>

<?php include 'footer.php'; ?>
