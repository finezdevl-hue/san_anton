<?php 
include 'includes/header.php'; 

// Fetch active offers
$stmt = $pdo->query("SELECT * FROM offers WHERE is_active = 1 AND (valid_until IS NULL OR valid_until >= CURDATE())");
$offers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Dummy data if empty
if(empty($offers)) {
    $offers = [
        ['title' => 'Weekend Special: 15% Off', 'description' => 'Enjoy 15% off your entire bill when you dine with us on Friday or Saturday nights. Use code: WEEKEND15', 'discount_type' => 'Percentage', 'discount_value' => '15.00', 'valid_until' => date('Y-m-d', strtotime('+30 days'))],
        ['title' => 'Happy Hour Drinks', 'description' => 'Get a flat $10 discount on all signature cocktails and premium spirits from 5 PM to 7 PM every weekday.', 'discount_type' => 'Fixed', 'discount_value' => '10.00', 'valid_until' => null]
    ];
}
?>

<!-- Page Header -->
<section class="section-padding position-relative" style="background-image: url('https://images.unsplash.com/photo-1556679343-c7306c1976bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; min-height: 400px; display: flex; align-items: center;">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-index-1 text-center fade-up mt-5">
        <h1 class="text-gold display-4 fw-bold">Exclusive Offers</h1>
        <p class="text-white lead">Indulge More. Spend Less.</p>
    </div>
</section>

<!-- Offers Section -->
<section class="section-padding bg-dark-brown">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <?php if(count($offers) > 0): ?>
                <?php foreach($offers as $index => $offer): ?>
                <div class="col-lg-5 fade-up delay-<?= ($index+1)*100 ?>">
                    <div class="glass-panel p-5 text-center position-relative overflow-hidden h-100">
                        <!-- Decorative corner -->
                        <div style="position: absolute; top: -30px; right: -30px; width: 100px; height: 100px; background: var(--primary-gold); transform: rotate(45deg); opacity: 0.1;"></div>
                        
                        <h3 class="text-gold mb-3"><?= htmlspecialchars($offer['title']) ?></h3>
                        <div class="mb-4">
                            <?php if($offer['discount_type'] == 'Percentage'): ?>
                                <span class="display-3 fw-bold text-white"><?= number_format($offer['discount_value'], 0) ?>%</span> <span class="text-white fs-4">OFF</span>
                            <?php else: ?>
                                <span class="display-3 fw-bold text-white">$<?= number_format($offer['discount_value'], 0) ?></span> <span class="text-white fs-4">OFF</span>
                            <?php endif; ?>
                        </div>
                        <p class="text-main mb-4"><?= htmlspecialchars($offer['description']) ?></p>
                        
                        <?php if($offer['valid_until']): ?>
                            <p class="small text-danger mb-4"><i class="far fa-clock me-1"></i> Valid until: <?= date('M d, Y', strtotime($offer['valid_until'])) ?></p>
                        <?php else: ?>
                            <p class="small text-success mb-4"><i class="fas fa-check-circle me-1"></i> Ongoing Offer</p>
                        <?php endif; ?>

                        <a href="reservation.php" class="btn btn-outline-premium">Redeem Now</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center fade-up">
                    <p class="text-main fs-5">There are currently no active offers. Please check back later!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
