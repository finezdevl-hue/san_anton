<?php 
include 'includes/header.php'; 

$message = '';
$msg_type = '';

// Check for success messages from edit_menu_item.php
if(isset($_GET['msg'])) {
    if($_GET['msg'] == 'added') {
        $message = "Menu item added successfully.";
        $msg_type = "success";
    } elseif($_GET['msg'] == 'updated') {
        $message = "Menu item updated successfully.";
        $msg_type = "success";
    }
}

// Handle Delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
    if($stmt->execute([$id])) {
        $message = "Menu item deleted successfully.";
        $msg_type = "success";
    }
}

// Fetch all items
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = "SELECT m.*, c.name as cat_name FROM menu_items m LEFT JOIN categories c ON m.category_id = c.id";
$params = [];

if ($search) {
    $sql .= " WHERE m.name LIKE :search OR m.name_es LIKE :search OR c.name LIKE :search";
    $params[':search'] = "%$search%";
}

$sql .= " ORDER BY m.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="row mb-4">
    <div class="col-md-5">
        <h2 class="text-dark-brown">Menu Management</h2>
        <p class="text-muted">Manage your restaurant's menu items, categories, and specials.</p>
    </div>
    <div class="col-md-7 text-md-end d-flex justify-content-md-end align-items-center gap-2 flex-wrap">
        <form method="GET" action="menu_management.php" class="d-flex mb-0" id="searchForm">
            <div class="input-group">
                <input type="text" name="search" id="searchInput" class="form-control" placeholder="Search menu items..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                <?php if($search): ?>
                    <a href="menu_management.php" class="btn btn-outline-danger" title="Clear Search"><i class="fas fa-times"></i></a>
                <?php endif; ?>
            </div>
        </form>
        <a href="edit_menu_item.php" class="btn btn-primary btn-lg"><i class="fas fa-plus"></i> Add New Menu Item</a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <?php if($message): ?>
            <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show" role="alert">
                <?= $message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <div class="card premium-admin-card shadow-sm border-0">
            <div class="card-header border-bottom py-3">
                <h5 class="mb-0 text-dark-brown">All Menu Items</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle admin-table">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 80px;" class="ps-4">Image</th>
                                <th>Name (EN / ES)</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Special</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($items as $item): ?>
                            <tr>
                                <td class="text-center ps-4">
                                    <?php if($item['image']): ?>
                                        <img src="../assets/images/menu/<?= htmlspecialchars($item['image']) ?>" alt="img" class="rounded shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center border" style="border-color: rgba(212,160,23,0.2) !important; width: 60px; height: 60px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong class="text-dark-brown"><?= htmlspecialchars($item['name']) ?></strong> <br>
                                    <small class="text-muted"><?= htmlspecialchars($item['name_es']) ?></small>
                                </td>
                                <td><span class="badge bg-secondary rounded-pill px-3"><?= htmlspecialchars($item['cat_name']) ?></span></td>
                                <td><strong class="text-gold">$<?= number_format($item['price'], 2) ?></strong></td>
                                <td><?= $item['is_special'] ? '<span class="badge bg-danger"><i class="fas fa-star"></i> Yes</span>' : '<span class="text-muted">No</span>' ?></td>
                                <td>
                                    <a href="edit_menu_item.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="menu_management.php?delete=<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this menu item?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($items)): ?>
                                <tr><td colspan="6" class="text-center py-5 text-muted">No menu items found. Click "Add New Menu Item" to get started.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('.admin-table tbody tr');
    const searchForm = document.getElementById('searchForm');

    // Prevent form submission to allow pure live search without page reload
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
    });

    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        
        tableRows.forEach(row => {
            // Skip the "no items found" row if it exists
            if (row.querySelector('td[colspan]')) return;
            
            const rowText = row.textContent.toLowerCase();
            if(rowText.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
