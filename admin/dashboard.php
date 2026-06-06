<?php include 'includes/header.php'; ?>

<?php
// Get statistics
$stats = [
    'total_reservations' => $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn(),
    'todays_reservations' => $pdo->query("SELECT COUNT(*) FROM reservations WHERE res_date = CURDATE()")->fetchColumn(),
    'menu_items' => $pdo->query("SELECT COUNT(*) FROM menu_items")->fetchColumn(),
    'offers' => $pdo->query("SELECT COUNT(*) FROM offers WHERE is_active = 1")->fetchColumn(),
];

// Recent Reservations
$recent_reservations = $pdo->query("SELECT * FROM reservations ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row mt-4">
    <div class="col-md-3 mb-4">
        <div class="card bg-gradient-gold premium-admin-card h-100 p-3 border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-dark-brown">Total Reservations</h6>
                    <h3 class="mb-0 text-dark-brown"><?= $stats['total_reservations'] ?></h3>
                </div>
                <i class="fas fa-calendar-check fs-1 opacity-50 text-dark-brown"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card premium-admin-card h-100 p-3" style="background: linear-gradient(135deg, #6A0D25 0%, #3a0614 100%);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white">Today's Reservations</h6>
                    <h3 class="mb-0 text-white"><?= $stats['todays_reservations'] ?></h3>
                </div>
                <i class="fas fa-clock fs-1 opacity-50 text-white"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card premium-admin-card h-100 p-3" style="background: linear-gradient(135deg, #1A0F0A 0%, #000 100%); border: 1px solid rgba(212,160,23,0.3);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-gold">Menu Items</h6>
                    <h3 class="mb-0 text-gold"><?= $stats['menu_items'] ?></h3>
                </div>
                <i class="fas fa-utensils fs-1 opacity-50 text-gold"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card premium-admin-card h-100 p-3" style="background: linear-gradient(135deg, #2a3b45 0%, #111a22 100%);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-info">Active Offers</h6>
                    <h3 class="mb-0 text-info"><?= $stats['offers'] ?></h3>
                </div>
                <i class="fas fa-tags fs-1 opacity-50 text-info"></i>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 premium-admin-card">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 text-dark-brown">Recent Reservations</h5>
                <a href="reservations.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Date & Time</th>
                                <th>Guests</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($recent_reservations) > 0): ?>
                                <?php foreach($recent_reservations as $res): ?>
                                <tr>
                                    <td><strong class="text-dark-brown"><?= htmlspecialchars($res['name']) ?></strong></td>
                                    <td><span class="text-muted"><?= date('M d, Y', strtotime($res['res_date'])) ?> at <?= date('h:i A', strtotime($res['res_time'])) ?></span></td>
                                    <td><?= $res['guests'] ?></td>
                                    <td>
                                        <?php if($res['status'] == 'Pending'): ?>
                                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending</span>
                                        <?php elseif($res['status'] == 'Approved'): ?>
                                            <span class="badge bg-success px-3 py-2 rounded-pill">Approved</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger px-3 py-2 rounded-pill">Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="reservations.php" class="btn btn-sm btn-secondary"><i class="fas fa-eye"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">No recent reservations found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
