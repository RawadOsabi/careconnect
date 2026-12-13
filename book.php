<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle = 'Book Appointment | ' . APP_NAME;
$activePage = 'book';

$services = $mysqli->query("SELECT id, name FROM services ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);
$staff = $mysqli->query("SELECT id, name FROM staff ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);

$errors = [];
$selectedServiceId = isset($_GET['service']) ? (int) $_GET['service'] : (int) ($_POST['service_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clientName = sanitize($_POST['client_name'] ?? '');
    $clientEmail = sanitize($_POST['client_email'] ?? '');
    $clientPhone = sanitize($_POST['client_phone'] ?? '');
    $serviceId = (int) ($_POST['service_id'] ?? 0);
    $staffId = (int) ($_POST['staff_id'] ?? 0);
    $date = $_POST['appointment_date'] ?? '';
    $time = $_POST['appointment_time'] ?? '';
    $notes = sanitize($_POST['notes'] ?? '');

    if (strlen($clientName) < 3) {
        $errors[] = 'Full name must be at least 3 characters.';
    }

    if (!filter_var($clientEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email address is invalid.';
    }

    if (strlen($clientPhone) < 7) {
        $errors[] = 'Phone number is required.';
    }

    if (!$serviceId) {
        $errors[] = 'Please select a service.';
    }

    if (!$staffId) {
        $errors[] = 'Please select a staff member.';
    }

    if (!$date) {
        $errors[] = 'Please pick a date.';
    }

    if (!$time) {
        $errors[] = 'Please pick a time.';
    }

    if (!$errors) {
        $stmt = $mysqli->prepare("
            INSERT INTO appointments (client_name, client_email, client_phone, service_id, staff_id, appointment_date, appointment_time, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            'sssiisss',
            $clientName,
            $clientEmail,
            $clientPhone,
            $serviceId,
            $staffId,
            $date,
            $time,
            $notes
        );

        if ($stmt->execute()) {
            redirect_with_message('book.php', 'Appointment booked successfully!');
        } else {
            $errors[] = 'Unable to save appointment. Please try again.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<section>
    <h1 class="section-heading">Reserve Your Visit</h1>
    <p>Complete the form below and a confirmation email will arrive shortly. All fields are required unless noted.</p>
</section>

<?php if ($errors): ?>
    <div class="flash error">
        <?= implode('<br>', array_map('sanitize', $errors)); ?>
    </div>
<?php endif; ?>

<form id="bookingForm" method="POST" novalidate>
    <div class="form-row">
        <div>
            <label for="client_name">Full Name</label>
            <input type="text" id="client_name" name="client_name" value="<?= sanitize($_POST['client_name'] ?? ''); ?>"
                required>
        </div>
        <div>
            <label for="client_email">Email</label>
            <input type="email" id="client_email" name="client_email"
                value="<?= sanitize($_POST['client_email'] ?? ''); ?>" required>
        </div>
    </div>
    <div class="form-row">
        <div>
            <label for="client_phone">Phone</label>
            <input type="tel" id="client_phone" name="client_phone"
                value="<?= sanitize($_POST['client_phone'] ?? ''); ?>" required>
        </div>
        <div>
            <label for="serviceSelect">Service</label>
            <select id="serviceSelect" name="service_id" required>
                <option value="">Choose a service</option>
                <?php foreach ($services as $service): ?>
                    <option value="<?= (int) $service['id']; ?>"
                        <?= ($selectedServiceId === (int) $service['id']) ? 'selected' : ''; ?>>
                        <?= sanitize($service['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="form-row">
        <div>
            <label for="staff_id">Preferred Staff</label>
            <select id="staff_id" name="staff_id" required>
                <option value="">Choose professional</option>
                <?php foreach ($staff as $member): ?>
                    <option value="<?= (int) $member['id']; ?>"
                        <?= ((int) ($_POST['staff_id'] ?? 0) === (int) $member['id']) ? 'selected' : ''; ?>>
                        <?= sanitize($member['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="appointment_date">Date</label>
            <input type="date" id="appointment_date" name="appointment_date"
                value="<?= sanitize($_POST['appointment_date'] ?? ''); ?>" required>
        </div>
        <div>
            <label for="appointment_time">Time</label>
            <input type="time" id="appointment_time" name="appointment_time"
                value="<?= sanitize($_POST['appointment_time'] ?? ''); ?>" required>
        </div>
    </div>
    <div>
        <label for="notes">Notes (optional)</label>
        <textarea id="notes" name="notes"><?= sanitize($_POST['notes'] ?? ''); ?></textarea>
    </div>
    <div class="submit-button-container">
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-paper-plane"></i> Submit Request
        </button>
    </div>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>


