<?php
include 'config.php';

// Create table if not exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS slot_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150),
    service VARCHAR(100) NOT NULL,
    preferred_date DATE NOT NULL,
    preferred_time VARCHAR(30) NOT NULL,
    topic TEXT NOT NULL,
    status ENUM('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$success = '';
$error = '';

if (isset($_POST['book_slot'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $service  = mysqli_real_escape_string($conn, $_POST['service']);
    $date     = mysqli_real_escape_string($conn, $_POST['preferred_date']);
    $time     = mysqli_real_escape_string($conn, $_POST['preferred_time']);
    $topic    = mysqli_real_escape_string($conn, $_POST['topic']);

    if ($name && $phone && $service && $date && $time && $topic) {
        mysqli_query($conn, "INSERT INTO slot_requests(full_name,phone,email,service,preferred_date,preferred_time,topic)
            VALUES('$name','$phone','$email','$service','$date','$time','$topic')");
        $success = 'Your slot request has been submitted successfully! Our team will contact you shortly.';
    } else {
        $error = 'Please fill in all required fields.';
    }
}

include 'header.php';
?>

<section class="page-hero premium-page-hero" style="background-image:url('assets/images/service-ac.webp');">
    <div class="page-overlay"></div>
    <div class="hero-shape hero-shape-1"></div>
    <div class="container page-hero-content" data-reveal>
        <p class="section-tag light">Book A Slot</p>
        <h1>Schedule A Consultation</h1>
        <p>Choose your preferred service, date and time — and let our team reach out to you.</p>
    </div>
</section>

<section class="section section-soft">
    <div class="container" style="max-width:860px;">
        <div class="modern-contact glass-panel" data-reveal style="padding:44px 48px; border-radius:32px;">
            <p class="section-tag">Appointment Request</p>
            <h2>Book Your Slot With ISHRA Engineering</h2>
            <p style="margin-bottom:28px;">Fill in the details below and our management team will confirm your appointment.</p>

            <?php if ($success != '') { echo "<div class='success-box' style='margin-bottom:22px;'>$success</div>"; } ?>
            <?php if ($error != '')   { echo "<div class='error-box'   style='margin-bottom:22px;'>$error</div>"; } ?>

            <form method="post" class="feedback-form slot-form">

                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name <span class="req">*</span></label>
                        <input type="text" name="full_name" placeholder="Your full name" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number <span class="req">*</span></label>
                        <input type="text" name="phone" placeholder="e.g. 01XXXXXXXXX" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="Optional email address">
                    </div>
                    <div class="form-group">
                        <label>Select Service <span class="req">*</span></label>
                        <select name="service" required>
                            <option value="" disabled selected>-- Choose a service --</option>
                            <option value="Air Conditioner">Air Conditioner</option>
                            <option value="Spare Parts">Spare Parts</option>
                            <option value="Air Purifier">Air Purifier</option>
                            <option value="Cold Room">Cold Room</option>
                            <option value="Water Treatment Chemical">Water Treatment Chemical</option>
                            <option value="Humidifier & Dehumidifier">Humidifier &amp; Dehumidifier</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Preferred Date <span class="req">*</span></label>
                        <input type="date" name="preferred_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Preferred Time <span class="req">*</span></label>
                        <select name="preferred_time" required>
                            <option value="" disabled selected>-- Choose a time --</option>
                            <option value="9:00 AM - 10:00 AM">9:00 AM – 10:00 AM</option>
                            <option value="10:00 AM - 11:00 AM">10:00 AM – 11:00 AM</option>
                            <option value="11:00 AM - 12:00 PM">11:00 AM – 12:00 PM</option>
                            <option value="12:00 PM - 1:00 PM">12:00 PM – 1:00 PM</option>
                            <option value="2:00 PM - 3:00 PM">2:00 PM – 3:00 PM</option>
                            <option value="3:00 PM - 4:00 PM">3:00 PM – 4:00 PM</option>
                            <option value="4:00 PM - 5:00 PM">4:00 PM – 5:00 PM</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-top:4px;">
                    <label>Topic / Message <span class="req">*</span></label>
                    <textarea name="topic" rows="5" placeholder="Describe what you would like to discuss or the issue you are facing" required></textarea>
                </div>

                <button type="submit" name="book_slot" class="btn magnetic" style="margin-top:8px; width:100%; font-size:16px; padding:18px;">
                    Submit Slot Request
                </button>
            </form>
        </div>
    </div>
</section>

<section class="section spotlight-strip" style="padding-top:0;">
    <div class="container spotlight-card glass-card" data-reveal>
        <div>
            <p class="section-tag">Need Immediate Help?</p>
            <h2>Call or WhatsApp Us Directly</h2>
            <p>For urgent HVAC support, reach us instantly on WhatsApp or phone.</p>
        </div>
        <div style="display:flex;gap:14px;flex-wrap:wrap;">
            <a href="https://wa.me/8801818153838" target="_blank" class="btn whatsapp magnetic">WhatsApp</a>
            <a href="tel:01818153838" class="btn outline-btn magnetic">Call Now</a>
        </div>
    </div>
</section>

<style>
.slot-form .form-row { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
.slot-form .form-group { display:flex; flex-direction:column; gap:8px; }
.slot-form label { font-weight:600; font-size:14px; color:var(--primary); }
.slot-form .req { color:#e03; }
.slot-form input, .slot-form select, .slot-form textarea {
    width:100%; padding:15px 16px; border:1px solid rgba(8,26,52,.12); border-radius:18px;
    font-family:inherit; font-size:15px; outline:none; background:#fff;
}
.slot-form input:focus, .slot-form select:focus, .slot-form textarea:focus {
    border-color:var(--gold-dark); box-shadow:0 0 0 4px rgba(198,154,75,.12);
}
@media(max-width:767px){ .slot-form .form-row { grid-template-columns:1fr; } }
</style>

<?php include 'footer.php'; ?>
