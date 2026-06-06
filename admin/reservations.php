<?php 
include 'includes/header.php'; 

$message = '';
$msg_type = '';

// Handle Status Change
if(isset($_GET['status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = sanitize_input($_GET['status']);
    
    if(in_array($status, ['Approved', 'Rejected', 'Pending'])) {
        $stmt = $pdo->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        if($stmt->execute([$status, $id])) {
            $message = "Reservation status updated to $status.";
            $msg_type = "success";
        }
    }
}

// Handle Delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
    if($stmt->execute([$id])) {
        $message = "Reservation deleted successfully.";
        $msg_type = "success";
    }
}

// Fetch all reservations
$reservations = $pdo->query("SELECT * FROM reservations ORDER BY res_date DESC, res_time DESC")->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="row">
    <div class="col-12">
        <?php if($message): ?>
            <div class="alert alert-<?= $msg_type ?>"><?= $message ?></div>
        <?php endif; ?>
        
        <div class="card premium-admin-card shadow-sm border-0">
            <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark-brown"><i class="fas fa-calendar-check text-gold me-2"></i>Reservation Management</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle admin-table">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Customer Details</th>
                                <th>Date & Time</th>
                                <th>Guests</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($reservations as $res): ?>
                            <tr>
                                <td><span class="text-gold fw-bold">#<?= $res['id'] ?></span></td>
                                <td>
                                    <strong class="text-dark-brown"><?= htmlspecialchars($res['name']) ?></strong><br>
                                    <small><i class="fas fa-phone-alt text-muted"></i> <span class="text-dark-brown"><?= htmlspecialchars($res['mobile']) ?></span></small><br>
                                    <?php if($res['email']): ?>
                                        <small><i class="fas fa-envelope text-muted"></i> <span class="text-dark-brown"><?= htmlspecialchars($res['email']) ?></span></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="text-dark-brown"><?= date('M d, Y', strtotime($res['res_date'])) ?></span><br>
                                    <span class="text-muted"><?= date('h:i A', strtotime($res['res_time'])) ?></span>
                                </td>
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
                                    <!-- Status Dropdown -->
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            Update
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item text-success" href="reservations.php?status=Approved&id=<?= $res['id'] ?>">Approve</a></li>
                                            <li><a class="dropdown-item text-danger" href="reservations.php?status=Rejected&id=<?= $res['id'] ?>">Reject</a></li>
                                            <li><a class="dropdown-item text-warning" href="reservations.php?status=Pending&id=<?= $res['id'] ?>">Mark Pending</a></li>
                                        </ul>
                                    </div>
                                    
                                    <!-- View Details Modal Trigger -->
                                    <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#resModal<?= $res['id'] ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <a href="reservations.php?delete=<?= $res['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this reservation?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            
                            <!-- Modal for Details -->
                            <div class="modal fade" id="resModal<?= $res['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content text-dark" style="background-color: #ffffff; border: 1px solid rgba(0,0,0,0.1);">
                                        <div class="modal-header border-bottom">
                                            <h5 class="modal-title text-gold">Reservation #<?= $res['id'] ?> Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Name:</strong> <?= htmlspecialchars($res['name']) ?></p>
                                            <p><strong>Mobile:</strong> <?= htmlspecialchars($res['mobile']) ?></p>
                                            <p><strong>Email:</strong> <?= htmlspecialchars($res['email']) ?: 'N/A' ?></p>
                                            <p><strong>Date & Time:</strong> <?= date('F j, Y', strtotime($res['res_date'])) ?> at <?= date('h:i A', strtotime($res['res_time'])) ?></p>
                                            <p><strong>Number of Guests:</strong> <?= $res['guests'] ?></p>
                                            <p><strong>Status:</strong> <?= $res['status'] ?></p>
                                            <p><strong>Special Request:</strong><br>
                                                <?= nl2br(htmlspecialchars($res['special_request'])) ?: 'None' ?>
                                            </p>
                                            <p><strong>Submitted On:</strong> <?= date('F j, Y, g:i a', strtotime($res['created_at'])) ?></p>
                                        </div>
                                        <div class="modal-footer border-top">
                                            <!-- Print button could just use window.print() and hide other elements via css, but simple approach here -->
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php if(empty($reservations)): ?>
                                        <tr><td colspan="6" class="text-center py-5 text-muted">No reservations found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
