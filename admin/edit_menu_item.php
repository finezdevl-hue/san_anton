<?php 
include 'includes/header.php'; 

$message = '';
$msg_type = '';
$edit_item = null;

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = (int)$_POST['category_id'];
    $name = sanitize_input($_POST['name']);
    $name_es = sanitize_input($_POST['name_es']);
    $description = sanitize_input($_POST['description']);
    $description_es = sanitize_input($_POST['description_es']);
    $price = (float)$_POST['price'];
    $is_special = isset($_POST['is_special']) ? 1 : 0;
    
    $image_name = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = '../assets/images/menu/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $image_name = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
    } else if(isset($_POST['existing_image'])) {
        $image_name = $_POST['existing_image'];
    }

    if(isset($_POST['item_id']) && !empty($_POST['item_id'])) {
        // Update
        $id = (int)$_POST['item_id'];
        $stmt = $pdo->prepare("UPDATE menu_items SET category_id=?, name=?, name_es=?, description=?, description_es=?, price=?, image=?, is_special=? WHERE id=?");
        $stmt->execute([$category_id, $name, $name_es, $description, $description_es, $price, $image_name, $is_special, $id]);
        
        echo "<script>window.location.href='menu_management.php?msg=updated';</script>";
        exit;
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO menu_items (category_id, name, name_es, description, description_es, price, image, is_special) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$category_id, $name, $name_es, $description, $description_es, $price, $image_name, $is_special]);
        
        echo "<script>window.location.href='menu_management.php?msg=added';</script>";
        exit;
    }
}

// Check if editing existing item
if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->execute([$id]);
    $edit_item = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch categories for dropdown
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-dark-brown"><?= $edit_item ? 'Edit Menu Item' : 'Add New Menu Item' ?></h2>
            <a href="menu_management.php" class="btn btn-secondary">Back to Menu List</a>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="edit_menu_item.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="item_id" value="<?= $edit_item ? $edit_item['id'] : '' ?>">
                    <?php if($edit_item): ?>
                        <input type="hidden" name="existing_image" value="<?= htmlspecialchars($edit_item['image']) ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-dark-brown">Category</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($edit_item && $edit_item['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-dark-brown">Price ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="<?= $edit_item ? $edit_item['price'] : '' ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-dark-brown">Name (English)</label>
                            <input type="text" name="name" class="form-control" value="<?= $edit_item ? htmlspecialchars($edit_item['name']) : '' ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-dark-brown">Name (Spanish)</label>
                            <input type="text" name="name_es" class="form-control" value="<?= $edit_item ? htmlspecialchars($edit_item['name_es']) : '' ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-dark-brown">Description (English)</label>
                            <textarea name="description" class="form-control" rows="4"><?= $edit_item ? htmlspecialchars($edit_item['description']) : '' ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-dark-brown">Description (Spanish)</label>
                            <textarea name="description_es" class="form-control" rows="4"><?= $edit_item ? htmlspecialchars($edit_item['description_es']) : '' ?></textarea>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark-brown">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <?php if($edit_item && $edit_item['image']): ?>
                            <div class="mt-2">
                                <small class="text-muted">Current Image:</small><br>
                                <img src="../assets/images/menu/<?= htmlspecialchars($edit_item['image']) ?>" alt="Current image" class="img-thumbnail mt-1" style="max-height: 100px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4 form-check p-3 rounded border bg-light" style="border-color: rgba(212,160,23,0.3) !important;">
                        <input type="checkbox" name="is_special" class="form-check-input ms-1 me-2" id="isSpecial" <?= ($edit_item && $edit_item['is_special']) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold text-danger ms-2" for="isSpecial">Highlight as Today's Special</label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg"><?= $edit_item ? 'Save Changes' : 'Create Menu Item' ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
