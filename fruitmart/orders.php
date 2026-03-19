<?php
define('INC_GUARD', true);
require_once 'config.php';

$page_title = 'Orders';
$active_nav = 'orders';
$flash = getFlash();
$db   = db();

$search = clean($_GET['q']      ?? '');
$sfilt  = clean($_GET['status'] ?? '');

$where = "WHERE 1=1";
if ($search) $where .= " AND (o.order_id LIKE '%$search%' OR c.full_name LIKE '%$search%' OR o.customer_id LIKE '%$search%')";
if ($sfilt)  $where .= " AND o.status='$sfilt'";

$rows = $db->query("
    SELECT o.*, c.full_name
    FROM orders o
    JOIN customers c ON c.customer_id=o.customer_id
    $where
    ORDER BY o.created_at DESC
");
$total   = $db->query("SELECT COUNT(*) c FROM orders o JOIN customers c ON c.customer_id=o.customer_id $where")->fetch_assoc()['c'];
$revenue = $db->query("SELECT COALESCE(SUM(o.order_amount),0) r FROM orders o JOIN customers c ON c.customer_id=o.customer_id $where AND o.status!='Cancelled'")->fetch_assoc()['r'];

$statuses = ['Pending','Confirmed','Processing','Shipped','Delivered','Cancelled'];
$sBadge   = ['Pending'=>'badge-yellow','Confirmed'=>'badge-navy','Processing'=>'badge-navy',
             'Shipped'=>'badge-orange','Delivered'=>'badge-green','Cancelled'=>'badge-red'];

include 'header.php';
?>

<div class="page-title-bar">
    <h1>Orders</h1>
    <p>All fruit orders</p>
</div>

<div class="page-wrap">

    <?php if($flash): ?>
    <div class="alert alert-<?=$flash['type']?>">
        <span><?=$flash['type']==='success'?'✅':'❌'?></span>
        <?=htmlspecialchars($flash['msg'])?>
    </div>
    <?php endif; ?>

    <!-- Summary row -->
    <div class="stat-grid" style="margin-bottom:1.5rem">
        <div class="stat-box"><div class="stat-value"><?=number_format($total)?></div><div class="stat-label">Total Orders</div></div>
        <div class="stat-box green"><div class="stat-value" style="font-size:1.1rem"><?=money($revenue)?></div><div class="stat-label">Revenue (excl. cancelled)</div></div>
    </div>

    <div class="toolbar">
        <form method="GET" class="toolbar-search">
            <input type="text" name="q" placeholder="🔍 Search orders…" value="<?=htmlspecialchars($search)?>">
            <select name="status">
                <option value="">All Statuses</option>
                <?php foreach($statuses as $s): ?>
                <option value="<?=$s?>" <?=$sfilt===$s?'selected':''?>><?=$s?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <?php if($search||$sfilt): ?>
            <a href="orders.php" class="btn btn-sm" style="background:var(--gray-100);color:var(--gray-600)">✕ Clear</a>
            <?php endif; ?>
        </form>
        <a href="create_order.php" class="btn btn-accent">🛒 Create Order</a>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="data-tbl">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Order Date</th>
                        <th>Order Amount</th>
                        <th>Status</th>
                        <th>Notes</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($rows->num_rows===0): ?>
                    <tr><td colspan="7" class="tbl-empty">
                        <span class="icon">📦</span>
                        No orders found.
                        <?php if(!$search&&!$sfilt): ?>
                        <a href="create_order.php">Create the first order →</a>
                        <?php endif; ?>
                    </td></tr>
                <?php else: while($r=$rows->fetch_assoc()): ?>
                    <tr>
                        <td><code><?=htmlspecialchars($r['order_id'])?></code></td>
                        <td>
                            <strong><?=htmlspecialchars($r['full_name'])?></strong><br>
                            <small style="color:var(--gray-400)"><?=htmlspecialchars($r['customer_id'])?></small>
                        </td>
                        <td><?=dateHuman($r['order_date'])?></td>
                        <td><strong><?=money($r['order_amount'])?></strong></td>
                        <td><span class="badge <?=$sBadge[$r['status']]??'badge-gray'?>"><?=$r['status']?></span></td>
                        <td style="max-width:150px;font-size:.8rem;color:var(--gray-600)"><?=htmlspecialchars($r['notes']??'—')?></td>
                        <td style="font-size:.8rem;color:var(--gray-400)"><?=date('d M Y H:i',strtotime($r['created_at']))?></td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
