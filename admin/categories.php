<?php 
include 'includes/header.php'; 

$message = '';
$msg_type = '';

// Handle Delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    if($stmt->execute([$id])) {
        $message = "Category deleted successfully.";
        $msg_type = "success";
    }
}

// Handle Add/Edit
$edit_item = null;
if(isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $edit_item = $stmt->fetch(PDO::FETCH_ASSOC);
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize_input($_POST['name']);
    $name_es = sanitize_input($_POST['name_es']);
    $display_order = (int)$_POST['display_order'];
    
    $image_name = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = '../assets/images/categories/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
    } else if(isset($_POST['existing_image'])) {
        $image_name = $_POST['existing_image'];
    }

    if(isset($_POST['category_id']) && !empty($_POST['category_id'])) {
        // Update
        $id = (int)$_POST['category_id'];
        $stmt = $pdo->prepare("UPDATE categories SET name=?, name_es=?, image=?, display_order=? WHERE id=?");
        $stmt->execute([$name, $name_es, $image_name, $display_order, $id]);
        $message = "Category updated successfully.";
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO categories (name, name_es, image, display_order) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $name_es, $image_name, $display_order]);
        $message = "Category added successfully.";
    }
    $msg_type = "success";
    $edit_item = null; // Clear edit form
}

// Fetch all categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY display_order ASC, name ASC")->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="row">
    <div class="col-md-4">
        <div class="card premium-admin-card shadow-sm border-0 mb-4">
            <div class="card-header bg-gradient-gold text-dark border-0">
                <h5 class="mb-0 fw-bold"><i class="fas <?= $edit_item ? 'fa-edit' : 'fa-plus-circle' ?> me-2"></i><?= $edit_item ? 'Edit Category' : 'Add New Category' ?></h5>
            </div>
            <div class="card-body rounded-bottom">
                <?php if($message && $_SERVER['REQUEST_METHOD'] == 'POST'): ?>
                    <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
                        <?= $message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form action="categories.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="category_id" value="<?= $edit_item ? $edit_item['id'] : '' ?>">
                    <?php if($edit_item): ?>
                        <input type="hidden" name="existing_image" value="<?= htmlspecialchars($edit_item['image'] ?? '') ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark-brown">Category Name (English)</label>
                        <input type="text" name="name" class="form-control form-control-lg admin-input" value="<?= $edit_item ? htmlspecialchars($edit_item['name']) : '' ?>" required placeholder="e.g. Starters">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark-brown">Category Name (Spanish)</label>
                        <input type="text" name="name_es" class="form-control form-control-lg admin-input" value="<?= $edit_item ? htmlspecialchars($edit_item['name_es']) : '' ?>" required placeholder="e.g. Entrantes">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark-brown">Category Image</label>
                        <input type="file" name="image" class="form-control admin-input" accept="image/*">
                        <?php if($edit_item && $edit_item['image']): ?>
                            <div class="mt-2 p-2 border rounded text-center">
                                <p class="small text-muted mb-1">Current Image:</p>
                                <img src="../assets/images/categories/<?= htmlspecialchars($edit_item['image']) ?>" alt="Current" class="img-thumbnail" style="max-height: 80px;">
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark-brown">Display Order</label>
                        <input type="number" name="display_order" class="form-control admin-input" value="<?= $edit_item ? $edit_item['display_order'] : '0' ?>">
                        <small class="text-muted">Lower numbers appear first.</small>
                    </div>
                    
                    <button type="submit" class="btn btn-gold btn-lg w-100 fw-bold shadow-sm rounded-pill">
                        <i class="fas fa-save me-2"></i><?= $edit_item ? 'Update Category' : 'Save Category' ?>
                    </button>
                    
                    <?php if($edit_item): ?>
                        <a href="categories.php" class="btn btn-secondary w-100 mt-3 rounded-pill">Cancel Edit</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <?php if($message && isset($_GET['delete'])): ?>
            <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
                <?= $message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="card premium-admin-card shadow-sm border-0">
            <div class="card-header border-bottom pb-3 pt-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark-brown"><i class="fas fa-list-ul me-2 text-gold"></i>All Categories</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th class="ps-4">Image</th>
                                <th>Name (EN / ES)</th>
                                <th>Display Order</th>
                                <th>Total Items</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($categories as $cat): 
                                // Get count
                                $stmt = $pdo->prepare("SELECT COUNT(*) FROM menu_items WHERE category_id = ?");
                                $stmt->execute([$cat['id']]);
                                $count = $stmt->fetchColumn();
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <?php if($cat['image']): ?>
                                        <img src="../assets/images/categories/<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['name']) ?>" class="rounded shadow-sm object-fit-cover" width="50" height="50">
                                    <?php else: ?>
                                        <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted border" style="border-color: rgba(212,160,23,0.2) !important; width: 50px; height: 50px;">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-dark-brown">
                                    <?= htmlspecialchars($cat['name']) ?> <br>
                                    <small class="text-muted fw-normal"><?= htmlspecialchars($cat['name_es']) ?></small>
                                </td>
                                <td><span class="badge bg-secondary rounded-pill px-3"><?= $cat['display_order'] ?></span></td>
                                <td><span class="badge bg-info text-dark rounded-pill px-3"><?= $count ?></span></td>
                                <td class="text-end pe-4">
                                    <div class="btn-group shadow-sm rounded-pill">
                                        <a href="categories.php?edit=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="categories.php?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('WARNING: Deleting a category will also delete all menu items inside it. Are you sure?')"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if(empty($categories)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-folder-open fs-1 text-light mb-3"></i><br>
                                        No categories found. Start by adding one!
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
