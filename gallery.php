<?php 
include 'includes/header.php'; 

// Fetch gallery images from database
$stmt = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC");
$gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Dummy data if empty
if(empty($gallery_items)) {
    $gallery_items = [
        ['image_path' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&w=600&q=80', 'title' => 'Restaurant Interior', 'category' => 'Interior'],
        ['image_path' => 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?ixlib=rb-4.0.3&w=600&q=80', 'title' => 'Spicy Curry', 'category' => 'Food'],
        ['image_path' => 'https://images.unsplash.com/photo-1514933651103-005eec06c04b?ixlib=rb-4.0.3&w=600&q=80', 'title' => 'Bar Area', 'category' => 'Interior'],
        ['image_path' => 'https://images.unsplash.com/photo-1606471191009-63994c53433b?ixlib=rb-4.0.3&w=600&q=80', 'title' => 'Tandoori Chicken', 'category' => 'Food'],
        ['image_path' => 'https://images.unsplash.com/photo-1511556532299-8f662fc26c06?ixlib=rb-4.0.3&w=600&q=80', 'title' => 'Event Setup', 'category' => 'Events'],
        ['image_path' => 'https://images.unsplash.com/photo-1544148103-0773bf10d330?ixlib=rb-4.0.3&w=600&q=80', 'title' => 'Signature Drink', 'category' => 'Bar'],
    ];
}
?>

<style>
/* Masonry Gallery CSS */
.gallery-grid {
    display: column;
    column-count: 3;
    column-gap: 20px;
}
@media (max-width: 992px) {
    .gallery-grid { column-count: 2; }
}
@media (max-width: 576px) {
    .gallery-grid { column-count: 1; }
}
.gallery-item {
    break-inside: avoid;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    cursor: pointer;
}
.gallery-item img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.5s ease;
}
.gallery-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15, 8, 5, 0.8);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.gallery-item:hover img {
    transform: scale(1.1);
}
.gallery-item:hover .gallery-overlay {
    opacity: 1;
}
</style>

<!-- Page Header -->
<section class="section-padding position-relative" style="background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; min-height: 400px; display: flex; align-items: center;">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-index-1 text-center fade-up mt-5">
        <h1 class="text-gold display-4 fw-bold"><?= t('gallery_title') ?></h1>
        <p class="text-white lead"><?= t('gallery_subtitle') ?></p>
    </div>
</section>

<!-- Gallery Section -->
<section class="section-padding bg-dark-brown">
    <div class="container">
        <div class="gallery-grid fade-up">
            <?php foreach($gallery_items as $index => $img): ?>
                <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal<?= $index ?>">
                    <?php 
                        $src = strpos($img['image_path'], 'http') === 0 ? $img['image_path'] : 'assets/images/gallery/'.$img['image_path'];
                    ?>
                    <img src="<?= $src ?>" alt="<?= htmlspecialchars($img['title']) ?>">
                    <div class="gallery-overlay">
                        <i class="fas fa-search-plus text-gold fs-1 mb-2"></i>
                        <h5 class="text-white"><?= htmlspecialchars($img['title']) ?></h5>
                        <p class="text-gold small mb-0"><?= htmlspecialchars($img['category']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Lightbox Modals -->
        <?php foreach($gallery_items as $index => $img): ?>
            <?php 
                $src = strpos($img['image_path'], 'http') === 0 ? $img['image_path'] : 'assets/images/gallery/'.$img['image_path'];
            ?>
            <div class="modal fade" id="galleryModal<?= $index ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content bg-transparent border-0">
                        <div class="modal-header border-0 pb-0">
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center pt-0">
                            <img src="<?= $src ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($img['title']) ?>">
                            <h4 class="text-gold mt-3"><?= htmlspecialchars($img['title']) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
