<?php
define('INC_GUARD', true);
require_once 'config.php';

$page_title = 'Products';
$active_nav = 'products';
$db = db();

$search = clean($_GET['q']    ?? '');
$cat    = clean($_GET['cat']  ?? '');

$where = "WHERE is_active=1";
if ($search) $where .= " AND (product_name LIKE '%$search%' OR product_code LIKE '%$search%')";
if ($cat)    $where .= " AND category='$cat'";

$rows = $db->query("SELECT * FROM products $where ORDER BY category, product_name");
$cats = $db->query("SELECT DISTINCT category FROM products WHERE is_active=1 ORDER BY category");

$emojiMap = ['Mango'=>'🥭','Watermelon'=>'🍉','Strawberry'=>'🍓','Avocado'=>'🥑','Pineapple'=>'🍍',
             'Passion'=>'🌸','Banana'=>'🍌','Orange'=>'🍊','Papaya'=>'🍈','Lemon'=>'🍋',
             'Guava'=>'🍐','Dragon'=>'🐉'];
function fe($n){ global $emojiMap; foreach($emojiMap as $k=>$e) if(stripos($n,$k)!==false) return $e; return '🍑'; }

include 'header.php';
?>

<div class="page-title-bar">
    <h1>Products</h1>
    <p>All available fruit products</p>
</div>

<div class="page-wrap">

    <div class="toolbar">
        <form method="GET" class="toolbar-search">
            <input type="text" name="q" placeholder="🔍 Search products…" value="<?=htmlspecialchars($search)?>">
            <select name="cat">
                <option value="">All Categories</option>
                <?php while($c=$cats->fetch_assoc()): ?>
                <option value="<?=$c['category']?>" <?=$cat===$c['category']?'selected':''?>><?=$c['category']?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <?php if($search||$cat): ?>
            <a href="products.php" class="btn btn-sm" style="background:var(--gray-100);color:var(--gray-600)">✕ Clear</a>
            <?php endif; ?>
        </form>
        <a href="create_order.php" class="btn btn-accent">🛒 Place Order</a>
    </div>

    <?php if($rows->num_rows===0): ?>
    <div class="card"><div class="card-body tbl-empty">
        <span class="icon">🍑</span>No products found.
    </div></div>
    <?php else: ?>
    <div class="prod-grid">
        <?php while($p=$rows->fetch_assoc()):
            $low = $p['stock_qty'] < 50;
        ?>
        <div class="prod-card">
            <div class="prod-thumb">
                <?=fe($p['product_name'])?>
                <?php if($low): ?><span class="prod-stock-badge">Low Stock</span><?php endif; ?>
            </div>
            <div class="prod-body">
                <div class="prod-code"><?=htmlspecialchars($p['product_code'])?> · <?=htmlspecialchars($p['category'])?></div>
                <div class="prod-name"><?=htmlspecialchars($p['product_name'])?></div>
                <div class="prod-cat" style="font-size:.78rem;color:var(--gray-400)"><?=htmlspecialchars($p['description'])?></div>
                <div class="prod-foot">
                    <div>
                        <div class="prod-price"><?=money($p['price'])?> <small>/<?=$p['unit']?></small></div>
                        <div class="prod-stock" style="color:<?=$low?'var(--accent)':'var(--gray-400)'?>">
                            📦 <?=number_format($p['stock_qty'],1)?> <?=$p['unit']?> in stock
                        </div>
                    </div>
                    <a href="create_order.php" class="btn btn-primary btn-sm">Order</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>
