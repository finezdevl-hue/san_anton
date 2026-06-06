<?php 
include 'includes/header.php'; 

$category_id = isset($_GET['id']) ? $_GET['id'] : 0;

if($category_id === 'all') {
    $cat_name = $lang == 'es' ? 'Todos los platos' : 'All Items';
    $items = get_menu_items($pdo);
} else {
    $category_id = (int)$category_id;
    if($category_id === 0) {
        header("Location: menu.php");
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$category_id]);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$category) {
        header("Location: menu.php");
        exit;
    }

    $cat_name = $lang == 'es' && !empty($category['name_es']) ? $category['name_es'] : $category['name'];
    $items = get_menu_items($pdo, $category_id);
}
?>

<section class="pt-5 pb-5 bg-dark-brown" style="min-height: 80vh; margin-top: 80px;">
    <div class="container">
        
        <div class="d-flex align-items-center mb-4 fade-up">
            <a href="menu.php" class="btn btn-outline-premium me-3" style="padding: 8px 15px; border-radius: 12px;"><i class="fas fa-arrow-left me-2"></i><?= t('back') ?? 'Back' ?></a>
            <h2 class="text-gold mb-0 fs-3"><?= htmlspecialchars($cat_name) ?></h2>
        </div>

        <div class="row g-4">
            <?php if(count($items) > 0): ?>
                <?php foreach($items as $item): ?>
                <div class="col-lg-6 col-md-6 fade-up">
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
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-main mt-5">
                    <i class="fas fa-utensils fs-1 text-gold mb-3 opacity-50"></i>
                    <p class="fs-5"><?= t('no_menu_items') ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Item Modals -->
<?php
foreach($items as $item):
    $name = htmlspecialchars($lang == 'es' && !empty($item['name_es']) ? $item['name_es'] : $item['name']);
    $desc = htmlspecialchars($lang == 'es' && !empty($item['description_es']) ? $item['description_es'] : $item['description']);
    $img = $item['image'] ? 'assets/images/menu/'.$item['image'] : 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
    $suggestions = get_suggested_items($pdo, $item['id'], $item['category_id'], 2);
?>
<div class="modal fade dish-modal" id="itemModal<?= $item['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <img src="<?= $img ?>" class="dish-modal-img" alt="<?= $name ?>">
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="text-gold mb-0"><?= $name ?></h3>
                        <h4 class="text-white mb-0">$<?= number_format($item['price'], 2) ?></h4>
                    </div>
                    <?php if($item['is_special']): ?>
                        <span class="badge bg-danger mb-3 fs-6">Chef's Special</span>
                    <?php endif; ?>
                    <p class="text-main"><?= $desc ?></p>

                    <?php if(count($suggestions) > 0): ?>
                    <div class="mt-4 pt-3 border-top border-secondary">
                        <h5 class="text-white mb-3">Perfect Pairings</h5>
                        <?php foreach($suggestions as $sug): 
                            $sug_name = htmlspecialchars($lang == 'es' && !empty($sug['name_es']) ? $sug['name_es'] : $sug['name']);
                            $sug_img = $sug['image'] ? 'assets/images/menu/'.$sug['image'] : 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80';
                        ?>
                        <!-- We might need to make sure suggested items modals are loaded. If not loaded, we load them too or link to them. -->
                        <!-- Actually, since we only loaded items in THIS category, we might miss the modal for the suggested item if it's from another category. -->
                        <div class="suggested-item-card" onclick="window.location.href='category.php?id=<?= $sug['category_id'] ?>';">
                            <img src="<?= $sug_img ?>" class="suggested-item-img" alt="<?= $sug_name ?>">
                            <div>
                                <h6 class="text-gold mb-1"><?= $sug_name ?></h6>
                                <p class="text-main small mb-0">$<?= number_format($sug['price'], 2) ?></p>
                            </div>
                            <div class="ms-auto">
                                <i class="fas fa-chevron-right text-secondary"></i>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php include 'includes/footer.php'; ?>
