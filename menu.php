<?php 
include 'includes/header.php'; 
$categories = get_all_categories($pdo);
$specials = get_todays_specials($pdo);
$all_items = get_menu_items($pdo);
?>

<!-- Menu Section -->
<section class="pt-5 pb-5" style="background-color: var(--bg-dark); margin-top: 80px; min-height: 80vh;">
    <div class="container">
        
        <!-- Category Dropdown -->
        <div class="row justify-content-center mb-5 fade-up" style="position: relative; z-index: 1050;">
            <div class="col-md-6 col-lg-5 text-center">
                <label class="form-label text-gold mb-3 fs-5"><i class="fas fa-utensils me-2"></i><?= t('nav_menu') ?></label>
                <div class="dropdown w-100">
                    <button class="btn btn-outline-premium dropdown-toggle w-100 py-3 fs-5 d-flex justify-content-between align-items-center" type="button" id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: rgba(26,15,10,0.8); color: var(--primary-gold); border: 1px solid var(--primary-gold); box-shadow: 0 4px 15px rgba(212,160,23,0.2) !important;">
                        <span id="selectedCategoryText"><i class="fas fa-star text-gold me-2"></i><?= t('chefs_specials') ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark w-100 shadow-lg mt-2 py-2" aria-labelledby="categoryDropdown" style="border: 1px solid var(--primary-gold); background-color: var(--bg-dark); border-radius: 12px;">
                        <li><a class="dropdown-item py-2 category-option" href="#" data-value="specials" data-text="<?= t('chefs_specials') ?>"><i class="fas fa-star text-gold me-3" style="width: 20px; text-align: center;"></i><?= t('chefs_specials') ?></a></li>
                        <li><a class="dropdown-item py-2 category-option" href="#" data-value="all" data-text="<?= t('all_items') ?>"><i class="fas fa-list text-gold me-3" style="width: 20px; text-align: center;"></i><?= t('all_items') ?></a></li>
                        <li><hr class="dropdown-divider border-secondary mx-3"></li>
                        <?php foreach($categories as $category): ?>
                            <?php $catName = htmlspecialchars($lang == 'es' && !empty($category['name_es']) ? $category['name_es'] : $category['name']); ?>
                            <li><a class="dropdown-item py-2 category-option" href="#" data-value="<?= $category['id'] ?>" data-text="<?= $catName ?>"><i class="fas fa-utensils text-gold me-3" style="width: 20px; text-align: center;"></i><?= $catName ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <input type="hidden" id="categoryFilter" value="specials">
            </div>
        </div>

        <!-- Today's Special Section -->
        <div id="specialsSection">
            <div class="section-title fade-up mb-4">
                <h2 class="fs-3"><?= t('chefs_specials') ?></h2>
            </div>
            <div class="row g-4 justify-content-center pb-2">
                <?php
                if(count($specials) > 0):
                    foreach($specials as $index => $item):
                ?>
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
                            <div class="mt-1"><span class="badge bg-danger rounded-pill" style="font-size: 0.7rem; padding: 4px 8px;"><i class="fas fa-star me-1"></i>Chef's Special</span></div>
                        </div>
                    </div>
                </div>
                <?php 
                    endforeach;
                endif; 
                ?>
            </div>
        </div>

        <!-- Dynamic Menu Items Section -->
        <div id="dynamicMenuSection" style="display: none;">
            <div class="row g-4" id="menuItemsContainer">
                <!-- AJAX loaded items will appear here -->
            </div>
        </div>

    </div>
</section>

<!-- Item Modals for All Items -->
<?php
foreach($all_items as $item):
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
                        <div class="suggested-item-card" onclick="window.location.href='menu.php?cat=<?= $sug['category_id'] ?>';">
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryFilter = document.getElementById('categoryFilter');
    const specialsSection = document.getElementById('specialsSection');
    const dynamicMenuSection = document.getElementById('dynamicMenuSection');
    const menuItemsContainer = document.getElementById('menuItemsContainer');

    function loadCategory(catId) {
        if (catId === 'specials') {
            dynamicMenuSection.style.display = 'none';
            specialsSection.style.display = 'block';
        } else {
            specialsSection.style.display = 'none';
            dynamicMenuSection.style.display = 'block';
            menuItemsContainer.innerHTML = '<div class="col-12 text-center text-white py-5"><i class="fas fa-spinner fa-spin fa-3x text-gold"></i></div>';
            
            let url = 'includes/ajax_menu.php';
            if (catId !== 'all') {
                url += '?category_id=' + catId;
            }
            
            fetch(url)
                .then(response => response.text())
                .then(data => {
                    menuItemsContainer.innerHTML = data;
                })
                .catch(error => console.error('Error loading menu:', error));
        }
    }

    const categoryOptions = document.querySelectorAll('.category-option');
    const selectedCategoryText = document.getElementById('selectedCategoryText');

    categoryOptions.forEach(option => {
        option.addEventListener('click', function(e) {
            e.preventDefault();
            const val = this.getAttribute('data-value');
            const text = this.getAttribute('data-text');
            const iconHTML = this.querySelector('i').outerHTML;
            
            selectedCategoryText.innerHTML = iconHTML + ' ' + text;
            categoryFilter.value = val;
            
            loadCategory(val);
        });
    });

    // Handle initial category from URL if present
    const urlParams = new URLSearchParams(window.location.search);
    const initialCat = urlParams.get('cat');
    if (initialCat) {
        const option = document.querySelector('.category-option[data-value="' + initialCat + '"]');
        if (option) {
            option.click(); // This will trigger the click logic above
        } else {
            loadCategory('specials');
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>
