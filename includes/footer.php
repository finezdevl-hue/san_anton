    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-widget fade-up">
                        <img src="assets/images/logo.png" alt="<?= htmlspecialchars($site_settings['restaurant_name'] ?? 'San Antón') ?>" class="mb-4" style="height: 120px;" onerror="this.onerror=null; this.src='https://via.placeholder.com/150x50?text=San+Anton'">
                        <p class="text-main"><?= htmlspecialchars($site_settings['tagline'] ?? 'Authentic Indian Flavours Crafted With Passion.') ?></p>
                        <div class="social-links mt-4">
                            <?php if(!empty($site_settings['facebook_url']) && $site_settings['facebook_url'] !== '#'): ?>
                            <a href="<?= htmlspecialchars($site_settings['facebook_url']) ?>"><i class="fab fa-facebook-f"></i></a>
                            <?php endif; ?>
                            <?php if(!empty($site_settings['instagram_url']) && $site_settings['instagram_url'] !== '#'): ?>
                            <a href="<?= htmlspecialchars($site_settings['instagram_url']) ?>"><i class="fab fa-instagram"></i></a>
                            <?php endif; ?>
                            <?php if(!empty($site_settings['tripadvisor_url']) && $site_settings['tripadvisor_url'] !== '#'): ?>
                            <a href="<?= htmlspecialchars($site_settings['tripadvisor_url']) ?>"><i class="fab fa-tripadvisor"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-widget fade-up delay-100">
                        <h4><?= t('footer_quick_links') ?></h4>
                        <ul class="footer-links">
                            <li><a href="about.php"><?= t('our_story') ?></a></li>
                            <li><a href="menu.php"><?= t('nav_menu') ?></a></li>
                            <li><a href="offers.php"><?= t('nav_home') ?> Offers</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-widget fade-up delay-200">
                        <h4><?= t('footer_opening_hours') ?></h4>
                        <ul class="footer-links text-main" style="list-style: none; padding: 0;">
                            <li class="d-flex justify-content-between border-bottom border-secondary pb-2 mb-2">
                                <span><?= t('mon_thu') ?>:</span>
                                <span>12:00 PM - 11:00 PM</span>
                            </li>
                            <li class="d-flex justify-content-between border-bottom border-secondary pb-2 mb-2">
                                <span><?= t('fri_sat') ?>:</span>
                                <span>12:00 PM - 12:00 AM</span>
                            </li>
                            <li class="d-flex justify-content-between pb-2 mb-2 text-gold">
                                <span><?= t('sunday') ?>:</span>
                                <span>12:00 PM - 10:30 PM</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget fade-up delay-300">
                        <h4><?= t('footer_contact_info') ?></h4>
                        <ul class="footer-links text-main" style="list-style: none; padding: 0;">
                            <li class="mb-3">
                                <i class="fas fa-map-marker-alt text-gold me-2"></i>
                                <?= htmlspecialchars($site_settings['address'] ?? '123 Luxury Avenue, Food District, City 10001') ?>
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-phone-alt text-gold me-2"></i>
                                <?= htmlspecialchars($site_settings['phone'] ?? '+1 234 567 8900') ?>
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-envelope text-gold me-2"></i>
                                <?= htmlspecialchars($site_settings['email'] ?? 'info@sananton.com') ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <p class="text-main mb-0" style="font-size: 0.9rem; border-top: 1px solid rgba(212, 160, 23, 0.2); padding-top: 20px;">
                        &copy; <?= date('Y') ?> <?= htmlspecialchars($site_settings['restaurant_name'] ?? 'San Antón Restaurant') ?>. All Rights Reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Buttons -->
    <div class="floating-booking">
        <a href="reservation.php" class="float-btn booking" title="Book a Table">
            <i class="fas fa-calendar-alt"></i>
        </a>
        <?php 
        $phone_number = isset($site_settings['phone']) ? preg_replace('/[^0-9]/', '', $site_settings['phone']) : '12345678900';
        ?>
        <a href="https://wa.me/<?= $phone_number ?>?text=Hello%20<?= urlencode($site_settings['restaurant_name'] ?? 'San Antón') ?>,%20I%20would%20like%20to%20make%20a%20reservation." target="_blank" class="float-btn whatsapp" title="WhatsApp Reservation">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
</body>
</html>
