<?php 
include 'includes/header.php'; 

$message = '';
$msg_type = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $restaurant_name = sanitize_input($_POST['restaurant_name']);
    $tagline = sanitize_input($_POST['tagline']);
    $phone = sanitize_input($_POST['phone']);
    $email = sanitize_input($_POST['email']);
    $address = sanitize_input($_POST['address']);
    $facebook_url = sanitize_input($_POST['facebook_url']);
    $instagram_url = sanitize_input($_POST['instagram_url']);
    $tripadvisor_url = sanitize_input($_POST['tripadvisor_url']);
    
    $stmt = $pdo->prepare("UPDATE settings SET 
        restaurant_name = ?, tagline = ?, phone = ?, email = ?, 
        address = ?, facebook_url = ?, instagram_url = ?, tripadvisor_url = ? 
        WHERE id = 1");
        
    if($stmt->execute([$restaurant_name, $tagline, $phone, $email, $address, $facebook_url, $instagram_url, $tripadvisor_url])) {
        $message = "Site settings updated successfully.";
        $msg_type = "success";
    } else {
        $message = "Error updating settings.";
        $msg_type = "danger";
    }
}

// Fetch current settings
$settings = get_settings($pdo);
if(!$settings) {
    // Failsafe default
    $settings = [
        'restaurant_name' => 'San Antón',
        'tagline' => '',
        'phone' => '',
        'email' => '',
        'address' => '',
        'facebook_url' => '',
        'instagram_url' => '',
        'tripadvisor_url' => ''
    ];
}
?>

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <?php if($message): ?>
            <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show shadow-sm">
                <?= $message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="card premium-admin-card shadow-sm border-0 mb-5">
            <div class="card-header border-bottom border-secondary pt-4 pb-3">
                <h4 class="mb-0 fw-bold text-dark-brown"><i class="fas fa-cogs me-2 text-gold"></i>Global Site Settings</h4>
                <p class="mb-0 mt-2 small text-muted">Update the core information displayed across your website.</p>
            </div>
            <div class="card-body p-4 p-md-5">
                <form action="settings.php" method="POST">
                    
                    <h5 class="border-bottom border-secondary pb-2 mb-4 text-gold">General Information</h5>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark-brown">Restaurant Name</label>
                        <input type="text" name="restaurant_name" class="form-control form-control-lg admin-input fw-bold" value="<?= htmlspecialchars($settings['restaurant_name']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark-brown">Tagline (appears in footer)</label>
                        <textarea name="tagline" class="form-control admin-input" rows="2" required><?= htmlspecialchars($settings['tagline']) ?></textarea>
                    </div>
                    
                    <h5 class="border-bottom border-secondary pb-2 mb-4 mt-5 text-gold">Contact Details</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-dark-brown">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-secondary border-end-0"><i class="fas fa-phone-alt text-gold"></i></span>
                                <input type="text" name="phone" class="form-control admin-input border-start-0" value="<?= htmlspecialchars($settings['phone']) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-dark-brown">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-secondary border-end-0"><i class="fas fa-envelope text-gold"></i></span>
                                <input type="email" name="email" class="form-control admin-input border-start-0" value="<?= htmlspecialchars($settings['email']) ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark-brown">Physical Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-secondary border-end-0"><i class="fas fa-map-marker-alt text-gold"></i></span>
                            <input type="text" name="address" class="form-control admin-input border-start-0" value="<?= htmlspecialchars($settings['address']) ?>" required>
                        </div>
                    </div>
                    
                    <h5 class="border-bottom border-secondary pb-2 mb-4 mt-5 text-gold">Social Media Links</h5>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark-brown">Facebook URL</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-secondary border-end-0"><i class="fab fa-facebook-f text-primary"></i></span>
                            <input type="text" name="facebook_url" class="form-control admin-input border-start-0" value="<?= htmlspecialchars($settings['facebook_url']) ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark-brown">Instagram URL</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-secondary border-end-0"><i class="fab fa-instagram text-danger"></i></span>
                            <input type="text" name="instagram_url" class="form-control admin-input border-start-0" value="<?= htmlspecialchars($settings['instagram_url']) ?>">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark-brown">TripAdvisor URL</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-secondary border-end-0"><i class="fab fa-tripadvisor text-success"></i></span>
                            <input type="text" name="tripadvisor_url" class="form-control admin-input border-start-0" value="<?= htmlspecialchars($settings['tripadvisor_url']) ?>">
                        </div>
                    </div>
                    
                    <div class="mt-5 pt-4 border-top border-secondary text-end">
                        <button type="submit" class="btn btn-gold btn-lg px-5 fw-bold shadow-sm rounded-pill">
                            <i class="fas fa-check-circle me-2"></i>Save All Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
