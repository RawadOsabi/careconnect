<?php
require_once __DIR__ . '/includes/init.php';
require_login();

$pageTitle = 'Dashboard | ' . APP_NAME;
$activePage = 'dashboard';

$allowedStatuses = ['Scheduled', 'Completed', 'Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $appointmentId = (int) ($_POST['appointment_id'] ?? 0);

    if ($action === 'update' && $appointmentId && in_array($_POST['status'] ?? '', $allowedStatuses, true)) {
        $newStatus = $_POST['status'];
        $stmt = $mysqli->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $newStatus, $appointmentId);
        if ($stmt->execute()) {
            redirect_with_message('dashboard.php', 'Status updated.');
        } else {
            redirect_with_message('dashboard.php', 'Unable to update status.', 'error');
        }
    }

    if ($action === 'delete') {
        require_admin();
        if ($appointmentId) {
            $stmt = $mysqli->prepare("DELETE FROM appointments WHERE id = ?");
            $stmt->bind_param('i', $appointmentId);
            if ($stmt->execute()) {
                redirect_with_message('dashboard.php', 'Appointment removed.');
            } else {
                redirect_with_message('dashboard.php', 'Unable to delete appointment.', 'error');
            }
        }
    }
}

$appointments = $mysqli->query("
    SELECT a.id, client_name, client_email, client_phone,
           appointment_date, appointment_time, status,
           s.name AS service_name, st.name AS staff_name, st.id AS staff_id
    FROM appointments a
    JOIN services s ON s.id = a.service_id
    JOIN staff st ON st.id = a.staff_id
    ORDER BY appointment_date DESC, appointment_time DESC
")->fetch_all(MYSQLI_ASSOC);

$staffOptions = $mysqli->query("SELECT id, name FROM staff ORDER BY name")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/header.php';
?>

<section class="filters">
    <div>
        <h1 class="section-heading">Team Dashboard</h1>
        <p>Update appointment statuses, review bookings, and keep the calendar clean.</p>
    </div>
    <label>
        Filter by staff
        <select id="staffFilter">
            <option value="">All</option>
            <?php foreach ($staffOptions as $option): ?>
                <option value="<?= (int) $option['id']; ?>"><?= sanitize($option['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </label>
</section>

<table class="data-table">
    <thead>
        <tr>
            <th>Client</th>
            <th>Service</th>
            <th>Staff</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($appointments as $appointment): ?>
            <tr data-staff="<?= (int) $appointment['staff_id']; ?>">
                <td>
                    <strong><?= sanitize($appointment['client_name']); ?></strong><br>
                    <a href="mailto:<?= sanitize($appointment['client_email']); ?>"><?= sanitize($appointment['client_email']); ?></a><br>
                    <small><?= sanitize($appointment['client_phone']); ?></small>
                </td>
                <td><?= sanitize($appointment['service_name']); ?></td>
                <td><?= sanitize($appointment['staff_name']); ?></td>
                <td><?= sanitize($appointment['appointment_date']); ?></td>
                <td><?= substr(sanitize($appointment['appointment_time']), 0, 5); ?></td>
                <td>
                    <form method="POST" class="inline-form">
                        <input type="hidden" name="appointment_id" value="<?= (int) $appointment['id']; ?>">
                        <input type="hidden" name="action" value="update">
                        <select name="status">
                            <?php foreach ($allowedStatuses as $status): ?>
                                <option value="<?= $status; ?>" <?= $status === $appointment['status'] ? 'selected' : ''; ?>>
                                    <?= $status; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-secondary btn-small">Update</button>
                    </form>
                </td>
                <td>
                    <?php if (is_admin()): ?>
                        <form method="POST" onsubmit="return confirm('Delete this appointment?');">
                            <input type="hidden" name="appointment_id" value="<?= (int) $appointment['id']; ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="btn btn-primary" style="background: var(--danger);">Delete</button>
                        </form>
                    <?php else: ?>
                        <small>Only admins can delete.</small>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/includes/footer.php'; ?>







