<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="section-padding position-relative" style="background-image: url('https://images.unsplash.com/photo-1514933651103-005eec06c04b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; min-height: 400px; display: flex; align-items: center;">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-index-1 text-center fade-up mt-5">
        <h1 class="text-gold display-4 fw-bold"><?= t('our_story') ?></h1>
        <p class="text-white lead"><?= t('legacy_subtitle') ?></p>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section-padding bg-dark-brown">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0 slide-right">
                <div class="section-title text-start mb-4">
                    <h2 class="text-gold"><?= t('our_mission') ?></h2>
                </div>
                <p class="mb-4 text-main"><?= t('mission_text') ?></p>
                
                <div class="section-title text-start mb-4 mt-5">
                    <h2 class="text-gold"><?= t('our_vision') ?></h2>
                </div>
                <p class="mb-4 text-main"><?= t('vision_text') ?></p>
            </div>
            <div class="col-lg-6 slide-left">
                <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Restaurant Interior" class="img-fluid rounded-4 shadow-lg border border-secondary" style="border-color: rgba(212, 160, 23, 0.3) !important;">
            </div>
        </div>
    </div>
</section>

<!-- Chef Profile -->
<section class="section-padding" style="background-color: var(--bg-dark);">
    <div class="container">
        <div class="section-title text-center mb-5 fade-up">
            <h2><?= t('meet_chef') ?></h2>
            <p><?= t('chef_subtitle') ?></p>
        </div>
        
        <div class="row align-items-center">
            <div class="col-lg-5 text-center slide-right">
                <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Master Chef" class="img-fluid rounded-circle shadow-lg mb-4 mb-lg-0 border border-3 border-warning" style="max-width: 350px; border-color: var(--primary-gold) !important;">
            </div>
            <div class="col-lg-7 slide-left">
                <h3 class="text-gold mb-3">Chef Rajeev Sharma</h3>
                <h5 class="text-white mb-4"><?= t('exec_chef') ?></h5>
                <p class="text-main mb-4"><?= t('chef_p1') ?></p>
                <p class="text-main mb-4"><?= t('chef_p2') ?></p>
                <div class="glass-panel p-4 mt-4 d-inline-block">
                    <h5 class="text-gold mb-3"><?= t('signature_dishes_list') ?></h5>
                    <ul class="text-main mb-0 list-unstyled">
                        <li><i class="fas fa-check text-gold me-2"></i> Smoked Dal Makhani</li>
                        <li><i class="fas fa-check text-gold me-2"></i> Truffle Infused Butter Chicken</li>
                        <li><i class="fas fa-check text-gold me-2"></i> Saffron Malai Tikka</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
