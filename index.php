<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section" style="background-image: url('https://images.unsplash.com/photo-1565557623262-b51c2513a641?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-index-1">
        <div class="row align-items-center">
            <div class="col-12 text-center fade-up">
                <h1 class="hero-title"><?= t('hero_title_1') ?> <br><span class="text-gold"><?= t('hero_title_2') ?></span></h1>
                <p class="hero-subtitle"><?= t('hero_subtitle') ?></p>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="reservation.php" class="btn btn-premium"><?= t('btn_book_table') ?></a>
                    <a href="menu.php" class="btn btn-outline-premium"><?= t('btn_view_menu') ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section-padding bg-dark-brown">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0 slide-right">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Restaurant Interior" class="img-fluid rounded-4 shadow-lg">
                    <div class="glass-panel p-4 position-absolute bottom-0 end-0 translate-middle-y d-none d-md-block" style="margin-right: -50px;">
                        <h3 class="text-gold mb-0">25+</h3>
                        <p class="mb-0"><?= t('years_excellence') ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5 slide-left">
                <div class="section-title text-start mb-4">
                    <h2><?= t('our_story') ?></h2>
                </div>
                <p class="mb-4"><?= t('story_p1') ?></p>
                <p class="mb-4"><?= t('story_p2') ?></p>
                
                <div class="row mt-5 text-center">
                    <div class="col-4">
                        <h3 class="text-gold counter">15000</h3>
                        <p class="small text-uppercase"><?= t('happy_guests') ?></p>
                    </div>
                    <div class="col-4">
                        <h3 class="text-gold counter">50</h3>
                        <p class="small text-uppercase"><?= t('signature_dishes') ?></p>
                    </div>
                    <div class="col-4">
                        <h3 class="text-gold counter">12</h3>
                        <p class="small text-uppercase"><?= t('expert_chefs') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Today's Special Section -->
<section class="section-padding" style="background-color: var(--bg-dark);">
    <div class="container">
        <div class="section-title fade-up">
            <h2><?= t('chefs_specials') ?></h2>
            <p><?= t('specials_subtitle') ?></p>
        </div>
        
        <div class="row g-4">
            <?php
            $specials = get_todays_specials($pdo);
            if(count($specials) > 0):
                foreach($specials as $index => $item):
            ?>
            <div class="col-lg-3 col-md-6 zoom-in delay-<?= ($index+1)*100 ?>">
                <div class="premium-card">
                    <img src="<?= $item['image'] ? 'assets/images/menu/'.$item['image'] : 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80' ?>" class="card-img-top" alt="<?= htmlspecialchars($item['name']) ?>">
                    <div class="card-body">
                        <span class="price-tag">$<?= number_format($item['price'], 2) ?></span>
                        <h5 class="card-title text-white"><?= htmlspecialchars($lang == 'es' && !empty($item['name_es']) ? $item['name_es'] : $item['name']) ?></h5>
                        <p class="card-text small text-main"><?= htmlspecialchars(substr($lang == 'es' && !empty($item['description_es']) ? $item['description_es'] : $item['description'], 0, 80)) ?>...</p>
                        <a href="reservation.php" class="text-gold text-decoration-none"><?= t('order_now') ?> <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            <?php 
                endforeach;
            else:
            ?>
            <div class="col-12 text-center text-main">
                <p><?= t('no_specials') ?></p>
                <a href="menu.php" class="btn btn-outline-premium mt-3"><?= t('view_full_menu') ?></a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section-padding bg-dark-brown">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0 fade-up">
                <h2 class="text-gold mb-4" style="font-size: 3rem;"><?= t('cta_title') ?></h2>
                <p class="text-white mb-5 lead"><?= t('cta_subtitle') ?></p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <a href="reservation.php" class="btn btn-premium btn-lg"><?= t('btn_make_reservation') ?></a>
                </div>
            </div>
            <div class="col-lg-6 zoom-in delay-200">
                <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Experience San Antón" class="img-fluid rounded-4 shadow-lg" style="border: 1px solid rgba(212, 160, 23, 0.3);">
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
