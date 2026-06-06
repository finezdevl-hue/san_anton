<?php
require_once 'db_connect.php';
require_once 'functions.php';

$category_id = isset($_GET['category_id']) && !empty($_GET['category_id']) ? (int)$_GET['category_id'] : null;

$items = get_menu_items($pdo, $category_id);

if(count($items) > 0):
    foreach($items as $item):
?>
<div class="col-lg-6 col-md-6 fade-up visible">
    <div class="menu-item-card" data-bs-toggle="modal" data-bs-target="#itemModal<?= $item['id'] ?>">
        <div class="menu-img-wrap">
            <img src="<?= $item['image'] ? 'assets/images/menu/'.$item['image'] : 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80' ?>" alt="<?= htmlspecialchars($item['name']) ?>">
        </div>
        <div class="menu-content">
            <div class="d-flex justify-content-between align-items-start">
                <h5 class="menu-title"><?= htmlspecialchars($lang == 'es' && !empty($item['name_es']) ? $item['name_es'] : $item['name']) ?></h5>
                <span class="menu-price">$<?= number_format($item['price'], 2) ?></span>
            </div>
            <p class="menu-desc"><?= htmlspecialchars($lang == 'es' && !empty($item['description_es']) ? $item['description_es'] : $item['description']) ?></p>
            <?php if($item['is_special']): ?>
                <div class="mt-1"><span class="badge bg-danger rounded-pill" style="font-size: 0.7rem; padding: 4px 8px;"><i class="fas fa-star me-1"></i>Chef's Special</span></div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php 
    endforeach;
else:
?>
<div class="col-12 text-center text-main">
    <p><?= t('no_menu_items') ?></p>
</div>
<?php endif; ?>
