<?php
define('INC_GUARD', true);
require_once 'config.php';
require_once 'fruits_svg.php';

$page_title = 'Welcome';
$active_nav = 'home';
$flash = getFlash();
$db   = db();

$cust_count  = $db->query("SELECT COUNT(*) c FROM customers")->fetch_assoc()['c'];
$ord_count   = $db->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'];
$prod_count  = $db->query("SELECT COUNT(*) c FROM products WHERE is_active=1")->fetch_assoc()['c'];
$revenue     = $db->query("SELECT COALESCE(SUM(order_amount),0) r FROM orders WHERE status NOT IN ('Cancelled')")->fetch_assoc()['r'];
$outstanding = $db->query("SELECT COALESCE(SUM(balance_due),0) r FROM orders WHERE payment_status!='Paid' AND status!='Cancelled'")->fetch_assoc()['r'];

$recent = $db->query("
    SELECT o.order_id, c.full_name, o.order_date, o.order_amount, o.status
    FROM orders o JOIN customers c ON o.customer_id=c.customer_id
    ORDER BY o.created_at DESC LIMIT 5");

$prods = $db->query("SELECT * FROM products WHERE is_active=1 ORDER BY RAND() LIMIT 8");

function getFruitBgClass(string $name): string {
    $n = strtolower($name);
    if (str_contains($n,'mango'))      return 'fi-mango';
    if (str_contains($n,'watermelon')) return 'fi-water';
    if (str_contains($n,'strawberry')) return 'fi-straw';
    if (str_contains($n,'avocado'))    return 'fi-avocado';
    if (str_contains($n,'pineapple'))  return 'fi-pine';
    if (str_contains($n,'passion'))    return 'fi-passion';
    if (str_contains($n,'banana'))     return 'fi-banana';
    if (str_contains($n,'orange') || str_contains($n,'navel')) return 'fi-orange';
    if (str_contains($n,'papaya'))     return 'fi-papaya';
    if (str_contains($n,'lemon'))      return 'fi-lemon';
    if (str_contains($n,'guava'))      return 'fi-guava';
    if (str_contains($n,'dragon'))     return 'fi-dragon';
    return 'fi-default';
}

include 'header.php';
?>
<style>
/* ─────────────────────────────────────────────────────────
   HOME PAGE  –  Fruit-Rich Visual Style
───────────────────────────────────────────────────────── */

/* HERO */
.hero {
    background: linear-gradient(135deg, #0d2b6e 0%, #1a3fa0 45%, #0f5132 100%);
    position: relative; overflow: hidden;
    padding: 3.5rem 2rem 0;
    min-height: 420px;
    display: flex; align-items: center;
}
.hero::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse at 20% 50%, rgba(255,200,0,.08) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 30%, rgba(0,200,80,.08) 0%, transparent 60%);
}
.hero-text {
    position: relative; z-index: 2;
    max-width: 480px;
    padding-bottom: 3.5rem;
}
.hero-eyebrow {
    display: inline-flex; align-items: center; gap: .5rem;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.2);
    color: #FDD835; font-size: .78rem; font-weight: 800;
    letter-spacing: .08em; text-transform: uppercase;
    padding: .3rem 1rem; border-radius: 50px;
    margin-bottom: 1.2rem; backdrop-filter: blur(6px);
}
.hero h1 {
    font-family: 'Lora', serif;
    font-size: clamp(2rem, 4.5vw, 3rem);
    font-weight: 700; color: #fff; line-height: 1.15;
    margin-bottom: .9rem;
}
.hero h1 em { color: #FDD835; font-style: normal; }
.hero p {
    color: rgba(255,255,255,.72);
    font-size: 1rem; line-height: 1.65;
    margin-bottom: 1.8rem; max-width: 420px;
}
.hero-cta { display: flex; gap: .9rem; flex-wrap: wrap; }
.btn-cta-main {
    background: #F57F17; color: #fff;
    padding: .8rem 1.8rem; border-radius: 50px;
    font-weight: 800; font-size: .9rem; text-decoration: none;
    box-shadow: 0 4px 18px rgba(245,127,23,.5);
    transition: all .22s;
}
.btn-cta-main:hover { background: #E65100; transform: translateY(-2px); }
.btn-cta-ghost {
    background: rgba(255,255,255,.1);
    border: 1.5px solid rgba(255,255,255,.3);
    color: #fff; padding: .8rem 1.8rem; border-radius: 50px;
    font-weight: 600; font-size: .9rem; text-decoration: none;
    backdrop-filter: blur(4px); transition: all .22s;
}
.btn-cta-ghost:hover { background: rgba(255,255,255,.2); }

/* Hero fruit cluster — right side */
.hero-fruits {
    position: absolute; right: 0; bottom: 0; top: 0;
    width: 55%; pointer-events: none; z-index: 1;
    display: flex; align-items: flex-end; justify-content: flex-end;
}
.hero-fruits-inner {
    position: relative; width: 100%; height: 100%;
}
.hf {
    position: absolute;
    filter: drop-shadow(0 12px 24px rgba(0,0,0,.35));
    animation: hfloat 5s ease-in-out infinite;
}
.hf svg { display: block; }
.hf-mango    { width: 145px; bottom: 10px; right: 60px;  animation-delay: 0s;    animation-duration: 6s; }
.hf-orange   { width: 130px; bottom: 40px; right: 220px; animation-delay: .8s;   animation-duration: 7s; }
.hf-pineapple{ width: 115px; bottom: 0px;  right: 330px; animation-delay: 1.6s;  animation-duration: 5.5s; }
.hf-strawb   { width:  95px; bottom: 90px; right: 100px; animation-delay: .4s;   animation-duration: 6.5s; }
.hf-watermelon{width: 120px; bottom: 60px; right: 280px; animation-delay: 1.2s;  animation-duration: 7.5s; }
.hf-lemon    { width:  85px; bottom: 140px;right: 60px;  animation-delay: 2s;    animation-duration: 5.8s; }
.hf-banana   { width: 105px; bottom: 130px;right: 180px; animation-delay: .6s;   animation-duration: 6.2s; }
.hf-dragon   { width:  90px; bottom: 200px;right: 340px; animation-delay: 1.8s;  animation-duration: 5s; }

@keyframes hfloat {
    0%,100% { transform: translateY(0) rotate(0deg); }
    33%      { transform: translateY(-14px) rotate(3deg); }
    66%      { transform: translateY(-7px) rotate(-2deg); }
}

/* Wave divider */
.hero-wave { display: block; margin-top: -2px; background: #f1f5f9; }

/* STATS STRIP */
.stats-strip {
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
    box-shadow: 0 2px 10px rgba(0,0,0,.05);
}
.stats-strip-inner {
    max-width: 1000px; margin: 0 auto;
    display: flex; justify-content: center; flex-wrap: wrap;
}
.ss-item {
    padding: 1.1rem 2.5rem;
    text-align: center;
    border-right: 1px solid #f3f4f6;
}
.ss-item:last-child { border-right: none; }
.ss-val {
    font-family: 'Lora', serif;
    font-size: 1.5rem; font-weight: 700; line-height: 1;
    color: #1e3a8a;
}
.ss-lbl {
    font-size: .7rem; font-weight: 800; text-transform: uppercase;
    letter-spacing: .06em; color: #9ca3af; margin-top: .3rem;
}

/* SECTION */
.home-section { max-width: 1100px; margin: 0 auto; padding: 2.5rem 1.5rem; }
.sec-title {
    font-family: 'Lora', serif;
    font-size: 1.4rem; font-weight: 700; color: #1e3a8a;
    margin-bottom: .3rem;
}
.sec-sub { font-size: .85rem; color: #9ca3af; margin-bottom: 1.5rem; }
.sec-row { display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 1.35rem; flex-wrap: wrap; gap: .5rem; }
.sec-more { font-size: .82rem; font-weight: 700; color: #1e3a8a; text-decoration: underline; }
.sec-more:hover { color: #F57F17; }

/* QUICK ACTIONS */
.qa-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap: 1rem; margin-bottom: 2.5rem;
}
.qa { display: flex; align-items: center; gap: 1rem; padding: 1.1rem 1.25rem;
      border-radius: 12px; text-decoration: none; border: 1px solid transparent;
      box-shadow: 0 1px 4px rgba(0,0,0,.06); transition: all .22s; }
.qa:hover { transform: translateY(-3px); box-shadow: 0 8px 22px rgba(0,0,0,.1); }
.qa-blue   { background: #eff6ff; border-color: #bfdbfe; }
.qa-orange { background: #fff7ed; border-color: #fed7aa; }
.qa-green  { background: #f0fdf4; border-color: #bbf7d0; }
.qa-purple { background: #f5f3ff; border-color: #ddd6fe; }
.qa-ic { font-size: 1.75rem; flex-shrink: 0; }
.qa-tt { font-weight: 800; font-size: .88rem; color: #1f2937; margin-bottom: .12rem; }
.qa-st { font-size: .73rem; color: #6b7280; line-height: 1.4; }
.qa-ar { margin-left: auto; font-size: 1.1rem; color: #d1d5db; flex-shrink: 0; }

/* FRUIT PRODUCT CARDS */
.fruit-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(195px,1fr));
    gap: 1.1rem;
}
.fruit-card {
    background: #fff;
    border: 1px solid #f3f4f6;
    border-radius: 16px; overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,.06);
    transition: transform .25s, box-shadow .25s;
    cursor: pointer;
}
.fruit-card:hover { transform: translateY(-6px); box-shadow: 0 14px 36px rgba(0,0,0,.12); }
.fc-img {
    height: 162px;
    display: flex; align-items: center; justify-content: center;
    position: relative; overflow: hidden;
    /* unique gradient per card, overridden inline */
    background: linear-gradient(145deg, #f0f9ff, #fef9c3);
}
.fc-img svg {
    width: 122px; height: 122px;
    filter: drop-shadow(0 8px 16px rgba(0,0,0,.2));
    transition: transform .3s;
}
.fruit-card:hover .fc-img svg { transform: scale(1.1) translateY(-4px) rotate(-4deg); }
.fc-low {
    position: absolute; top: .6rem; right: .6rem;
    background: #F57F17; color: #fff;
    font-size: .62rem; font-weight: 900;
    padding: .18rem .55rem; border-radius: 50px;
    text-transform: uppercase; letter-spacing: .05em;
}
.fc-body { padding: .85rem 1rem 1rem; }
.fc-cat  { font-size: .67rem; font-weight: 900; text-transform: uppercase;
           letter-spacing: .07em; color: #9ca3af; margin-bottom: .2rem; }
.fc-name { font-family: 'Lora', serif; font-size: .92rem; font-weight: 700;
           color: #111827; margin-bottom: .25rem; }
.fc-desc { font-size: .73rem; color: #9ca3af; margin-bottom: .7rem; line-height: 1.4; min-height: 30px; }
.fc-foot { display: flex; align-items: flex-end; justify-content: space-between; gap: .5rem; }
.fc-price { font-weight: 800; color: #1e3a8a; font-size: .88rem; line-height: 1; }
.fc-price small { font-size: .65rem; color: #9ca3af; font-weight: 500; }
.fc-stock { font-size: .68rem; color: #6b7280; margin-top: .2rem; }
.fc-stock.low { color: #F57F17; font-weight: 700; }

/* CATEGORY PILLS */
.cat-row { display: flex; flex-wrap: wrap; gap: .75rem; margin-bottom: .5rem; }
.cat-pill {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .6rem 1.2rem; border-radius: 50px;
    text-decoration: none; font-weight: 700; font-size: .82rem;
    border: 1.5px solid; transition: all .2s;
    box-shadow: 0 1px 4px rgba(0,0,0,.05);
}
.cat-pill:hover { transform: translateY(-2px); box-shadow: 0 5px 14px rgba(0,0,0,.1); }

/* Card bg gradients by category */
.bg-tropical  { background: linear-gradient(145deg, #fff7ed, #fef3c7); }
.bg-citrus    { background: linear-gradient(145deg, #fff7ed, #fffbeb); }
.bg-berries   { background: linear-gradient(145deg, #fff1f2, #fce7f3); }
.bg-melons    { background: linear-gradient(145deg, #f0fdf4, #f7fee7); }
.bg-exotic    { background: linear-gradient(145deg, #faf5ff, #fdf2f8); }
.bg-default   { background: linear-gradient(145deg, #f0f9ff, #fef9c3); }

@media (max-width: 900px) {
    .hero-fruits { display: none; }
    .hero { min-height: unset; }
    .hero-text { max-width: 100%; }
}
@media (max-width: 600px) {
    .ss-item { padding: .8rem 1.25rem; border-right: none; border-bottom: 1px solid #f3f4f6; }
    .fruit-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>

<!-- ═══════════════ HERO ═══════════════ -->
<section class="hero">
    <div class="hero-text">
        <div class="hero-eyebrow">🌿 Rwanda's Freshest Fruit Platform</div>
        <h1>Manage Your<br>Fruit Business<br><em>All in One Place</em></h1>
        <p>Register customers, create orders, track payments and monitor your stock — faster and smarter.</p>
        <div class="hero-cta">
            <a href="products.php"          class="btn-cta-main">🛒 Browse Products</a>
            <a href="register_customer.php" class="btn-cta-ghost">➕ New Customer</a>
        </div>
    </div>

    <!-- Floating fruit cluster -->
    <div class="hero-fruits">
        <div class="hero-fruits-inner">
            <div class="hf hf-mango">    <?= getFruitSVG('mango',     145) ?></div>
            <div class="hf hf-orange">   <?= getFruitSVG('orange',    130) ?></div>
            <div class="hf hf-pineapple"><?= getFruitSVG('pineapple', 115) ?></div>
            <div class="hf hf-strawb">   <?= getFruitSVG('strawberry', 95) ?></div>
            <div class="hf hf-watermelon"><?= getFruitSVG('watermelon',120) ?></div>
            <div class="hf hf-lemon">    <?= getFruitSVG('lemon',      85) ?></div>
            <div class="hf hf-banana">   <?= getFruitSVG('banana',    105) ?></div>
            <div class="hf hf-dragon">   <?= getFruitSVG('dragon',     90) ?></div>
        </div>
    </div>
</section>

<!-- wave -->
<svg class="hero-wave" viewBox="0 0 1440 48" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="height:48px;display:block;background:linear-gradient(135deg,#0d2b6e,#0f5132)">
  <path d="M0,48 C240,0 480,48 720,24 C960,0 1200,48 1440,24 L1440,48 Z" fill="#f1f5f9"/>
</svg>

<!-- ═══════════════ STATS ═══════════════ -->
<div class="stats-strip">
    <div class="stats-strip-inner">
        <div class="ss-item"><div class="ss-val"><?= number_format($prod_count) ?></div><div class="ss-lbl">🍊 Products</div></div>
        <div class="ss-item"><div class="ss-val"><?= number_format($cust_count) ?></div><div class="ss-lbl">👥 Customers</div></div>
        <div class="ss-item"><div class="ss-val"><?= number_format($ord_count)  ?></div><div class="ss-lbl">📦 Orders</div></div>
        <div class="ss-item"><div class="ss-val" style="font-size:1.15rem"><?= money($revenue) ?></div><div class="ss-lbl">💰 Revenue</div></div>
        <div class="ss-item"><div class="ss-val" style="color:#ef4444;font-size:1.1rem"><?= money($outstanding) ?></div><div class="ss-lbl" style="color:#ef4444">⚠️ Outstanding</div></div>
    </div>
</div>

<!-- ═══════════════ MAIN ═══════════════ -->
<div class="home-section">

    <?php if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?>" style="margin-bottom:1.5rem">
        <span><?= $flash['type']==='success'?'✅':'❌' ?></span>
        <?= htmlspecialchars($flash['msg']) ?>
    </div>
    <?php endif; ?>

    <!-- Quick Actions -->
    <div class="qa-row">
        <a href="register_customer.php" class="qa qa-blue">
            <span class="qa-ic">👤</span>
            <span><div class="qa-tt">Register Customer</div><div class="qa-st">Retail, wholesale, VIP &amp; corporate</div></span>
            <span class="qa-ar">→</span>
        </a>
        <a href="create_order.php" class="qa qa-orange">
            <span class="qa-ic">📦</span>
            <span><div class="qa-tt">Create Order</div><div class="qa-st">New fruit order for a customer</div></span>
            <span class="qa-ar">→</span>
        </a>
        <a href="record_payment.php" class="qa qa-green">
            <span class="qa-ic">💳</span>
            <span><div class="qa-tt">Record Payment</div><div class="qa-st">Cash, mobile money, bank transfer</div></span>
            <span class="qa-ar">→</span>
        </a>
        <a href="transactions.php" class="qa qa-purple">
            <span class="qa-ic">📊</span>
            <span><div class="qa-tt">Transactions</div><div class="qa-st">Financial history &amp; receipts</div></span>
            <span class="qa-ar">→</span>
        </a>
    </div>

    <!-- Fresh Stock -->
    <div class="sec-row">
        <div>
            <div class="sec-title">🍑 Today's Fresh Stock</div>
            <div class="sec-sub">Farm-fresh fruits available for order right now</div>
        </div>
        <a href="products.php" class="sec-more">View all →</a>
    </div>

    <div class="fruit-grid">
    <?php
    while ($p = $prods->fetch_assoc()):
        $low   = $p['stock_qty'] < 50;
        $bgCls = getFruitBgClass($p['product_name']);
    ?>
    <div class="fruit-card">
        <div class="fc-img <?= $bgCls ?>">
            <?= getFruitSVG($p['product_name'], 122) ?>
            <?php if ($low): ?><span class="fc-low">Low Stock</span><?php endif; ?>
        </div>
        <div class="fc-body">
            <div class="fc-cat"><?= htmlspecialchars($p['category']) ?></div>
            <div class="fc-name"><?= htmlspecialchars($p['product_name']) ?></div>
            <div class="fc-desc"><?= htmlspecialchars(mb_strimwidth($p['description'] ?? '', 0, 52, '…')) ?></div>
            <div class="fc-foot">
                <div>
                    <div class="fc-price"><?= money($p['price']) ?> <small>/<?= $p['unit'] ?></small></div>
                    <div class="fc-stock <?= $low ? 'low' : '' ?>">
                        📦 <?= number_format($p['stock_qty'],1) ?> <?= $p['unit'] ?>
                    </div>
                </div>
                <a href="create_order.php" class="btn btn-primary btn-sm">Order</a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
    </div>

    <!-- Categories -->
    <div style="margin-top:2.5rem">
        <div class="sec-title" style="margin-bottom:1rem">🌿 Browse by Category</div>
        <div class="cat-row">
            <?php
            $cats = [
                ['name'=>'Tropical', 'icon'=>'🥭', 'fg'=>'#E65100', 'bg'=>'#FFF3E0', 'bc'=>'#FFCC80'],
                ['name'=>'Citrus',   'icon'=>'🍊', 'fg'=>'#BF360C', 'bg'=>'#FBE9E7', 'bc'=>'#FFAB91'],
                ['name'=>'Berries',  'icon'=>'🍓', 'fg'=>'#AD1457', 'bg'=>'#FCE4EC', 'bc'=>'#F48FB1'],
                ['name'=>'Melons',   'icon'=>'🍉', 'fg'=>'#1B5E20', 'bg'=>'#E8F5E9', 'bc'=>'#A5D6A7'],
                ['name'=>'Exotic',   'icon'=>'🌸', 'fg'=>'#4A148C', 'bg'=>'#F3E5F5', 'bc'=>'#CE93D8'],
            ];
            foreach($cats as $c): ?>
            <a href="products.php?cat=<?= urlencode($c['name']) ?>" class="cat-pill"
               style="background:<?=$c['bg']?>;border-color:<?=$c['bc']?>;color:<?=$c['fg']?>">
                <span style="font-size:1.2rem"><?=$c['icon']?></span>
                <?=$c['name']?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Recent Orders -->
    <div style="margin-top:2.5rem">
        <div class="sec-row">
            <div class="sec-title">📦 Recent Orders</div>
            <a href="orders.php" class="sec-more">View all →</a>
        </div>
        <div class="card">
            <div class="table-wrap">
                <table class="data-tbl">
                    <thead>
                        <tr><th>Order ID</th><th>Customer</th><th>Date</th><th>Amount</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    <?php if ($recent->num_rows === 0): ?>
                        <tr><td colspan="5" class="tbl-empty">
                            <span class="icon">📦</span>
                            No orders yet. <a href="create_order.php">Create the first order →</a>
                        </td></tr>
                    <?php else:
                        $sc = ['Pending'=>'badge-yellow','Confirmed'=>'badge-navy','Processing'=>'badge-navy',
                               'Shipped'=>'badge-orange','Delivered'=>'badge-green','Cancelled'=>'badge-red'];
                        while ($r = $recent->fetch_assoc()): ?>
                        <tr>
                            <td><strong style="font-family:monospace"><?= htmlspecialchars($r['order_id']) ?></strong></td>
                            <td><?= htmlspecialchars($r['full_name']) ?></td>
                            <td><?= dateHuman($r['order_date']) ?></td>
                            <td><strong><?= money($r['order_amount']) ?></strong></td>
                            <td><span class="badge <?= $sc[$r['status']]??'badge-gray' ?>"><?= $r['status'] ?></span></td>
                        </tr>
                    <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div><!-- /home-section -->

<?php include 'footer.php'; ?>
