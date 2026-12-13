<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle = APP_NAME . ' | Modern Appointment Booking';
$activePage = 'home';

$upcomingQuery = $mysqli->prepare("
    SELECT a.id, client_name, appointment_date, appointment_time, status,
           s.name AS service_name, st.name AS staff_name
    FROM appointments a
    JOIN services s ON s.id = a.service_id
    JOIN staff st ON st.id = a.staff_id
    WHERE appointment_date >= CURDATE()
    ORDER BY appointment_date ASC, appointment_time ASC
    LIMIT 5
");
$upcomingQuery->execute();
$upcomingAppointments = $upcomingQuery->get_result()->fetch_all(MYSQLI_ASSOC);

$servicesResult = $mysqli->query("SELECT id, name, description, duration_minutes FROM services LIMIT 3");
$featuredServices = $servicesResult->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div>
        <p class="eyebrow">Smart Schedule</p>
        <h1>Book, manage, and track your care in minutes.</h1>
        <p>CareConnect keeps your clinic’s calendar organized while giving patients a seamless way to reserve time with
            your specialists.</p>
        <div class="hero-actions">
            <a href="book.php" class="btn btn-primary"><i class="fa-solid fa-calendar-plus"></i> Book Appointment</a>
            <a href="services.php" class="btn btn-secondary"><i class="fa-solid fa-stethoscope"></i> Explore Services</a>
        </div>
    </div>
    <div class="card">
        <h3>Why CareConnect?</h3>
        <ul>
            <li>Integrated reminders to reduce no-shows.</li>
            <li>Role-based dashboard for staff and admins.</li>
            <li>Responsive pages for any device.</li>
        </ul>
    </div>
</section>

<section>
    <h2 class="section-heading">Featured Services</h2>
    <div class="cards-grid">
        <?php foreach ($featuredServices as $service): ?>
            <article class="card service-card" data-service-id="<?= (int) $service['id']; ?>">
                <h3><?= sanitize($service['name']); ?></h3>
                <p><?= sanitize($service['description']); ?></p>
                <p><strong>Duration:</strong> <?= (int) $service['duration_minutes']; ?> mins</p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <div class="section-heading">Upcoming Appointments</div>
    <?php if ($upcomingAppointments): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Service</th>
                    <th>Staff</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($upcomingAppointments as $appointment): ?>
                    <?php $statusClass = 'status-' . strtolower($appointment['status']); ?>
                    <tr>
                        <td><?= sanitize($appointment['client_name']); ?></td>
                        <td><?= sanitize($appointment['service_name']); ?></td>
                        <td><?= sanitize($appointment['staff_name']); ?></td>
                        <td><?= sanitize($appointment['appointment_date']); ?></td>
                        <td><?= substr(sanitize($appointment['appointment_time']), 0, 5); ?></td>
                        <td>
                            <span class="status-badge <?= sanitize($statusClass); ?>">
                                <?= sanitize($appointment['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No appointments scheduled yet.</p>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

