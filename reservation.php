<?php 
include 'includes/header.php'; 

$message = '';
$msg_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_reservation'])) {
    $name = sanitize_input($_POST['name']);
    $mobile = sanitize_input($_POST['mobile']);
    $email = sanitize_input($_POST['email']);
    $res_date = sanitize_input($_POST['res_date']);
    $res_time = sanitize_input($_POST['res_time']);
    $guests = (int) sanitize_input($_POST['guests']);
    $special_request = sanitize_input($_POST['special_request']);

    // Basic Validation
    if(empty($name) || empty($mobile) || empty($res_date) || empty($res_time) || empty($guests)) {
        $message = "Please fill in all required fields.";
        $msg_type = "danger";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO reservations (name, mobile, email, res_date, res_time, guests, special_request) VALUES (:name, :mobile, :email, :res_date, :res_time, :guests, :special_request)");
            $stmt->execute([
                'name' => $name,
                'mobile' => $mobile,
                'email' => $email,
                'res_date' => $res_date,
                'res_time' => $res_time,
                'guests' => $guests,
                'special_request' => $special_request
            ]);
            $message = t('res_success');
            $msg_type = "success";
        } catch(PDOException $e) {
            $message = "Something went wrong. Please try again later or call us directly.";
            $msg_type = "danger";
        }
    }
}
?>

<!-- Page Header -->
<section class="section-padding position-relative" style="background-image: url('https://images.unsplash.com/photo-1544148103-0773bf10d330?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; min-height: 400px; display: flex; align-items: center;">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-index-1 text-center fade-up mt-5">
        <h1 class="text-gold display-4 fw-bold"><?= t('res_title') ?></h1>
        <p class="text-white lead"><?= t('res_subtitle') ?></p>
    </div>
</section>

<!-- Reservation Form Section -->
<section class="section-padding bg-dark-brown">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 slide-up">
                
                <?php if($message): ?>
                <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show" role="alert">
                    <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <div class="glass-panel p-5">
                    <form action="reservation.php" method="POST" id="reservationForm" onsubmit="event.preventDefault(); SendMessage();">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label text-gold"><?= t('full_name') ?> *</label>
                                <input type="text" class="form-control bg-transparent text-white border-secondary" id="name" name="name" required style="border-radius: 0; border-top: none; border-left: none; border-right: none;">
                            </div>
                            <div class="col-md-6">
                                <label for="mobile" class="form-label text-gold"><?= t('mobile_number') ?> *</label>
                                <input type="tel" class="form-control bg-transparent text-white border-secondary" id="mobile" name="mobile" required style="border-radius: 0; border-top: none; border-left: none; border-right: none;">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label text-gold"><?= t('email_address') ?></label>
                                <input type="email" class="form-control bg-transparent text-white border-secondary" id="email" name="email" style="border-radius: 0; border-top: none; border-left: none; border-right: none;">
                            </div>
                            <div class="col-md-6">
                                <label for="guests" class="form-label text-gold"><?= t('number_of_guests') ?> *</label>
                                <select class="form-select bg-transparent text-white border-secondary" id="guests" name="guests" required style="border-radius: 0; border-top: none; border-left: none; border-right: none;">
                                    <option value="" class="text-dark" selected disabled><?= t('select_guests') ?></option>
                                    <option value="1" class="text-dark">1 Person</option>
                                    <option value="2" class="text-dark">2 People</option>
                                    <option value="3" class="text-dark">3 People</option>
                                    <option value="4" class="text-dark">4 People</option>
                                    <option value="5" class="text-dark">5 People</option>
                                    <option value="6" class="text-dark">6 People</option>
                                    <option value="7" class="text-dark">7+ People (Call Us)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="res_date" class="form-label text-gold"><?= t('date') ?> *</label>
                                <!-- Using date input type, browsers handle standard styling. To make text white on dark background we might need extra CSS or let the browser handle it. -->
                                <input type="date" class="form-control bg-transparent text-white border-secondary" id="res_date" name="res_date" required min="<?= date('Y-m-d') ?>" style="border-radius: 0; border-top: none; border-left: none; border-right: none; color-scheme: dark;">
                            </div>
                            <div class="col-md-6">
                                <label for="res_time" class="form-label text-gold"><?= t('time') ?> *</label>
                                <input type="time" class="form-control bg-transparent text-white border-secondary" id="res_time" name="res_time" required style="border-radius: 0; border-top: none; border-left: none; border-right: none; color-scheme: dark;">
                            </div>
                            <div class="col-12">
                                <label for="special_request" class="form-label text-gold"><?= t('special_requests') ?></label>
                                <textarea class="form-control bg-transparent text-white border-secondary" id="special_request" name="special_request" rows="3" style="border-radius: 0; border-top: none; border-left: none; border-right: none;"></textarea>
                            </div>
                            <div class="col-12 text-center mt-5">
                                <button type="button" onclick="SendMessage();" class="btn btn-premium btn-lg w-100 form-submit"><?= t('btn_confirm_reservation') ?></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function SendMessage() {
    // Basic validation before sending
    var name = document.getElementById('name').value.trim();
    var mobile = document.getElementById('mobile').value.trim();
    var email = document.getElementById('email').value.trim();
    var res_date = document.getElementById('res_date').value.trim();
    var res_time = document.getElementById('res_time').value.trim();
    var guests = document.getElementById('guests').value;
    
    if(!name || !mobile || !res_date || !res_time || !guests) {
        alert("Please fill in all required fields.");
        return;
    }

    var btn = document.querySelector('.form-submit');
    var originalText = btn.innerHTML;
    btn.innerHTML = 'Sending...';
    btn.disabled = true;

    // Build the message payload for the mail API (Formatted for single-line readability)
    var specialRequest = document.getElementById('special_request').value.trim();

    // Send email via AJAX
    var formData = new FormData();
    formData.append('name', name);
    formData.append('phone', mobile);
    formData.append('email', email ? email : 'no-email@sananton.com'); // contactmail requires email
    formData.append('service', 'Table Reservation');
    formData.append('location', 'San Antón Restaurant');
    formData.append('message', specialRequest ? specialRequest : 'No special requests.');
    
    // Explicitly send reservation details to API
    formData.append('res_date', res_date);
    formData.append('res_time', res_time);
    formData.append('guests', guests);

    fetch('mailapi/contactmail.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        // Proceed to submit to database regardless of email success/failure
        submitToDatabase();
    })
    .catch(error => {
        // Proceed to submit to database even if email fails
        submitToDatabase();
    });
}

function submitToDatabase() {
    var form = document.getElementById('reservationForm');
    form.onsubmit = null; // Remove the interceptor
    var hiddenInput = document.createElement('input');
    hiddenInput.type = 'hidden';
    hiddenInput.name = 'submit_reservation';
    hiddenInput.value = '1';
    form.appendChild(hiddenInput);
    form.submit();
}
</script>

<?php include 'includes/footer.php'; ?>
