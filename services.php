<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle = 'Services | ' . APP_NAME;
$activePage = 'services';

$services = $mysqli->query("
    SELECT id, name, description, duration_minutes, price
    FROM services
    ORDER BY name ASC
")->fetch_all(MYSQLI_ASSOC);

$staff = $mysqli->query("
    SELECT staff.id, staff.name, staff.specialty, staff.bio
    FROM staff
    ORDER BY staff.name ASC
")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/header.php';
?>

<section>
    <h1 class="section-heading">Our Care Programs</h1>
    <p>Every service is tailored to give patients focused, uninterrupted time with the right specialist.</p>
</section>

<section class="cards-grid">
    <?php foreach ($services as $service): ?>
        <article class="card service-card" data-service-id="<?= (int) $service['id']; ?>">
            <header>
                <h3><?= sanitize($service['name']); ?></h3>
                <p><?= sanitize($service['description']); ?></p>
            </header>
            <p><strong>Duration:</strong> <?= (int) $service['duration_minutes']; ?> minutes</p>
            <p><strong>Rate:</strong> $<?= number_format($service['price'], 2); ?></p>
            <a class="btn btn-secondary" href="book.php?service=<?= (int) $service['id']; ?>">Reserve</a>
        </article>
    <?php endforeach; ?>
</section>

<section>
    <h2 class="section-heading">Meet the Specialists</h2>
    <div class="cards-grid">
        <?php foreach ($staff as $member): ?>
            <?php
            // Assign profile pictures based on staff ID
            $profileImage = '';
            if ($member['id'] == 1) {
                $profileImage = '/Web project/assets/img/dr 2.jpg'; // Dr. Maya Patel
            } elseif ($member['id'] == 2) {
                $profileImage = '/Web project/assets/img/dr 1.jpeg'; // Dr. Ethan Ross
            } elseif ($member['id'] == 3) {
                $profileImage = '/Web project/assets/img/dr 3.avif'; // Sofia Green
            }
            ?>
            <article class="card staff-card">
                <?php if ($profileImage): ?>
                    <div class="staff-photo <?= ($member['id'] == 3) ? 'sofia-photo' : ''; ?>">
                        <img src="<?= htmlspecialchars($profileImage); ?>" alt="<?= sanitize($member['name']); ?>" class="profile-picture">
                    </div>
                <?php endif; ?>
                <h3><?= sanitize($member['name']); ?></h3>
                <p><strong><?= sanitize($member['specialty']); ?></strong></p>
                <p><?= sanitize($member['bio']); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>


