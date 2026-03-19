<?php
define('INC_GUARD', true);
require_once 'config.php';

$page_title = 'Customers';
$active_nav = 'customers';
$flash = getFlash();
$db   = db();

$search  = clean($_GET['q']    ?? '');
$filter  = clean($_GET['type'] ?? '');

$where = "WHERE 1=1";
if ($search) $where .= " AND (c.customer_id LIKE '%$search%' OR c.full_name LIKE '%$search%'
                          OR c.email LIKE '%$search%' OR c.phone LIKE '%$search%')";
if ($filter) $where .= " AND c.customer_type='$filter'";

$rows = $db->query("
    SELECT c.*,
           COUNT(o.order_id)               AS ord_count,
           COALESCE(SUM(o.order_amount),0) AS total_spent
    FROM customers c
    LEFT JOIN orders o ON o.customer_id=c.customer_id
    $where
    GROUP BY c.customer_id
    ORDER BY c.created_at DESC
");
$total = $db->query("SELECT COUNT(*) c FROM customers c $where")->fetch_assoc()['c'];

$typeBadge = ['Retail'=>'badge-green','Wholesale'=>'badge-navy','VIP'=>'badge-orange','Corporate'=>'badge-yellow'];

include 'header.php';
?>

<div class="page-title-bar">
    <h1>Customers</h1>
    <p>All registered customers</p>
</div>

<div class="page-wrap">

    <?php if($flash): ?>
    <div class="alert alert-<?=$flash['type']?>">
        <span><?=$flash['type']==='success'?'✅':'❌'?></span>
        <?=htmlspecialchars($flash['msg'])?>
    </div>
    <?php endif; ?>

    <div class="toolbar">
        <form method="GET" class="toolbar-search">
            <input type="text" name="q" placeholder="🔍 Search customers…" value="<?=htmlspecialchars($search)?>">
            <select name="type">
                <option value="">All Types</option>
                <?php foreach(['Retail','Wholesale','VIP','Corporate'] as $t): ?>
                <option value="<?=$t?>" <?=$filter===$t?'selected':''?>><?=$t?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <?php if($search||$filter): ?>
            <a href="customers.php" class="btn btn-sm" style="background:var(--gray-100);color:var(--gray-600)">✕ Clear</a>
            <?php endif; ?>
        </form>
        <a href="register_customer.php" class="btn btn-accent">➕ Register Customer</a>
    </div>

    <p style="font-size:.82rem;color:var(--gray-400);margin-bottom:1rem">
        Showing <strong><?=$total?></strong> customer<?=$total!==1?'s':''?>
    </p>

    <div class="card">
        <div class="table-wrap">
            <table class="data-tbl">
                <thead>
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Reg. Date</th>
                        <th>Type</th>
                        <th>Orders</th>
                        <th>Total Spent</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($rows->num_rows===0): ?>
                    <tr><td colspan="9" class="tbl-empty">
                        <span class="icon">👥</span>
                        No customers found.
                        <?php if(!$search&&!$filter): ?>
                        <a href="register_customer.php">Register the first customer →</a>
                        <?php endif; ?>
                    </td></tr>
                <?php else: while($r=$rows->fetch_assoc()): ?>
                    <tr>
                        <td><code><?=htmlspecialchars($r['customer_id'])?></code></td>
                        <td><strong><?=htmlspecialchars($r['full_name'])?></strong></td>
                        <td><?=htmlspecialchars($r['phone'])?></td>
                        <td style="color:var(--navy)"><?=htmlspecialchars($r['email'])?></td>
                        <td style="max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?=htmlspecialchars($r['address'])?></td>
                        <td><?=dateHuman($r['reg_date'])?></td>
                        <td><span class="badge <?=$typeBadge[$r['customer_type']]??'badge-gray'?>"><?=$r['customer_type']?></span></td>
                        <td style="text-align:center"><strong><?=$r['ord_count']?></strong></td>
                        <td><strong><?=money($r['total_spent'])?></strong></td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
