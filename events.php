<?php 
include 'includes/header.php'; 

// Fetch events
$stmt = $pdo->query("SELECT * FROM events WHERE is_active = 1 ORDER BY event_date ASC");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Dummy data if empty
if(empty($events)) {
    $events = [
        ['title' => 'Live Sufi Music Night', 'event_date' => date('Y-m-d', strtotime('+3 days')), 'description' => 'Join us for a soul-stirring evening of live Sufi music featuring renowned artists, perfectly paired with our signature kebabs and premium cocktails.', 'image' => 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?ixlib=rb-4.0.3&w=800&q=80'],
        ['title' => 'Diwali Grand Feast', 'event_date' => date('Y-m-d', strtotime('+15 days')), 'description' => 'Celebrate the festival of lights with an exclusive 7-course tasting menu crafted by Chef Rajeev. Experience the magic of Diwali at San Antón.', 'image' => 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?ixlib=rb-4.0.3&w=800&q=80']
    ];
}
?>

<!-- Page Header -->
<section class="section-padding position-relative" style="background-image: url('https://images.unsplash.com/photo-1511556532299-8f662fc26c06?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; min-height: 400px; display: flex; align-items: center;">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-index-1 text-center fade-up mt-5">
        <h1 class="text-gold display-4 fw-bold">Private Dining & Events</h1>
        <p class="text-white lead">Celebrate Life's Special Moments with Us</p>
    </div>
</section>

<!-- Upcoming Events -->
<section class="section-padding" style="background-color: var(--bg-dark);">
    <div class="container">
        <div class="section-title text-center mb-5 fade-up">
            <h2>Upcoming Events</h2>
            <p>Join us for exclusive dining experiences and entertainment</p>
        </div>
        
        <div class="row g-5">
            <?php foreach($events as $index => $event): ?>
            <div class="col-lg-6 slide-up delay-<?= ($index+1)*100 ?>">
                <div class="glass-panel overflow-hidden h-100 d-flex flex-column">
                    <?php $src = (strpos($event['image'], 'http') === 0) ? $event['image'] : 'assets/images/events/'.$event['image']; ?>
                    <img src="<?= $src ?>" alt="<?= htmlspecialchars($event['title']) ?>" class="img-fluid" style="height: 300px; object-fit: cover;">
                    <div class="p-4 flex-grow-1 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="text-gold mb-0"><?= htmlspecialchars($event['title']) ?></h4>
                            <span class="badge bg-danger p-2 fs-6"><i class="far fa-calendar-alt me-1"></i> <?= date('M d, Y', strtotime($event['event_date'])) ?></span>
                        </div>
                        <p class="text-main mb-4 flex-grow-1"><?= htmlspecialchars($event['description']) ?></p>
                        <a href="reservation.php?event=<?= urlencode($event['title']) ?>" class="btn btn-outline-premium w-100 mt-auto">Book for this Event</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Private Events Info -->
<section class="section-padding bg-dark-brown">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0 slide-right">
                <img src="https://images.unsplash.com/photo-1466978913421-bac2e5e75e4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Private Dining" class="img-fluid rounded-4 shadow border border-secondary" style="border-color: rgba(212, 160, 23, 0.3) !important;">
            </div>
            <div class="col-lg-6 ps-lg-5 slide-left">
                <h2 class="text-gold mb-4">Host Your Private Event</h2>
                <p class="text-main mb-4">Whether it's a corporate gathering, an intimate birthday celebration, or a grand wedding reception, San Antón offers the perfect venue. Our dedicated events team will work with you to curate a customized menu and ensure every detail is flawless.</p>
                <ul class="text-main list-unstyled mb-4">
                    <li class="mb-2"><i class="fas fa-check text-gold me-2"></i> Private Dining Room (Up to 20 guests)</li>
                    <li class="mb-2"><i class="fas fa-check text-gold me-2"></i> Semi-Private Lounge (Up to 50 guests)</li>
                    <li class="mb-2"><i class="fas fa-check text-gold me-2"></i> Full Restaurant Buyout (Up to 150 guests)</li>
                    <li class="mb-2"><i class="fas fa-check text-gold me-2"></i> Customized Menus & Wine Pairing</li>
                </ul>
                <a href="reservation.php" class="btn btn-premium">Enquire Now</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
