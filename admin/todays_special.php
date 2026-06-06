<?php
include 'includes/header.php';

$message = '';
$msg_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // First, set all items to NOT special
    $pdo->query("UPDATE menu_items SET is_special = 0");
    
    // Then, set the checked items to special
    if (isset($_POST['specials']) && is_array($_POST['specials'])) {
        $special_ids = $_POST['specials'];
        
        // Ensure all are integers to prevent SQL injection
        $special_ids = array_map('intval', $special_ids);
        
        if (!empty($special_ids)) {
            $in_query = implode(',', array_fill(0, count($special_ids), '?'));
            $stmt = $pdo->prepare("UPDATE menu_items SET is_special = 1 WHERE id IN ($in_query)");
            $stmt->execute($special_ids);
        }
    }
    
    $message = "Today's Specials updated successfully.";
    $msg_type = "success";
}

// Fetch all menu items categorized
$items = $pdo->query("SELECT m.*, c.name as cat_name FROM menu_items m LEFT JOIN categories c ON m.category_id = c.id ORDER BY c.name, m.name")->fetchAll(PDO::FETCH_ASSOC);

// Group items by category
$grouped_items = [];
foreach ($items as $item) {
    $cat = $item['cat_name'] ?: 'Uncategorized';
    $grouped_items[$cat][] = $item;
}
?>

<div class="row">
    <div class="col-12">
        <?php if($message): ?>
            <div class="alert alert-<?= $msg_type ?>"><?= $message ?></div>
        <?php endif; ?>
        
        <div class="card premium-admin-card border-0">
            <div class="card-header border-bottom py-3">
                <h5 class="mb-0 text-dark-brown"><i class="fas fa-star text-gold me-2"></i>Select Today's Specials</h5>
                <p class="text-muted small mb-0 mt-1">Check the boxes next to the items you want to feature on the homepage as Today's Specials.</p>
            </div>
            <div class="card-body">
                <form action="todays_special.php" method="POST">
                    
                    <div class="row">
                        <?php foreach($grouped_items as $category => $category_items): ?>
                            <div class="col-md-6 mb-4">
                                <h6 class="border-bottom pb-2 mb-3 text-gold"><?= htmlspecialchars($category) ?></h6>
                                <?php foreach($category_items as $item): ?>
                                    <div class="form-check mb-2 p-2 rounded" style="background-color: rgba(0,0,0,0.02);">
                                        <input class="form-check-input ms-1" type="checkbox" name="specials[]" value="<?= $item['id'] ?>" id="special_<?= $item['id'] ?>" <?= $item['is_special'] ? 'checked' : '' ?>>
                                        <label class="form-check-label d-flex justify-content-between align-items-center w-100 ms-2" for="special_<?= $item['id'] ?>" style="cursor: pointer;">
                                            <span class="text-dark-brown"><?= htmlspecialchars($item['name']) ?></span>
                                            <span class="badge bg-light border text-dark-brown">$<?= number_format($item['price'], 2) ?></span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                        
                        <?php if(empty($grouped_items)): ?>
                            <div class="col-12 text-center py-4">
                                <p class="text-muted">No menu items found. Please add items in Menu Management first.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if(!empty($grouped_items)): ?>
                        <div class="mt-4 border-top pt-4 text-end">
                            <button type="submit" class="btn btn-gold btn-lg px-5 rounded-pill fw-bold">Save Specials</button>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
