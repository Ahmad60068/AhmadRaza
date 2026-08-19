<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Contact';
$mapQuery = site_value('map_query', MAP_QUERY);
$contactAddress = site_value('contact_address', CONTACT_ADDRESS);
$contactPhone = site_value('contact_phone', CONTACT_PHONE);
$contactEmail = site_value('contact_email', CONTACT_EMAIL);

require __DIR__ . '/includes/header.php';
?>
<section class="section-space">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <p class="eyebrow">Get in touch</p>
                <h1>We would love to hear from you.</h1>
                <p class="lead text-muted">Questions about a fit, an order, or the next Vérano drop? Our team is here.</p>
                <form class="card border-0 p-4 mt-4" method="post" action="<?= e(url('actions/contact-submit.php')) ?>">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="contact-name">Name</label><input class="form-control" id="contact-name" name="name" required></div>
                        <div class="col-md-6"><label class="form-label" for="contact-email">Email</label><input class="form-control" id="contact-email" name="email" type="email" required></div>
                        <div class="col-md-6"><label class="form-label" for="contact-phone">Phone</label><input class="form-control" id="contact-phone" name="phone"></div>
                        <div class="col-md-6"><label class="form-label" for="contact-subject">Subject</label><input class="form-control" id="contact-subject" name="subject" required></div>
                        <div class="col-12"><label class="form-label" for="contact-message">Message</label><textarea class="form-control" id="contact-message" name="message" rows="5" required></textarea></div>
                    </div>
                    <button class="btn btn-gold mt-4" type="submit">Send message</button>
                </form>
            </div>
            <div class="col-lg-7">
                <div class="d-flex justify-content-between align-items-end mb-3">
                    <div><p class="eyebrow mb-1">Find our store</p><h2 class="h3 mb-0">Come say hello.</h2></div>
                    <i class="bi bi-geo-alt fs-3 text-warning" aria-hidden="true"></i>
                </div>
                <div class="ratio ratio-4x3 mb-4"><iframe src="https://www.google.com/maps?q=<?= e(rawurlencode($mapQuery)) ?>&output=embed" title="Vérano Men store location" loading="lazy" allowfullscreen></iframe></div>
                <div class="row g-4">
                    <div class="col-sm-6"><p class="eyebrow mb-1">Address</p><p><?= e($contactAddress) ?></p></div>
                    <div class="col-sm-6"><p class="eyebrow mb-1">Contact</p><p><a href="tel:<?= e($contactPhone) ?>"><?= e($contactPhone) ?></a><br><a href="mailto:<?= e($contactEmail) ?>"><?= e($contactEmail) ?></a></p></div>
                    <div class="col-sm-6"><p class="eyebrow mb-1">Opening hours</p><p>Monday – Saturday<br>11:00 – 20:00</p></div>
                    <div class="col-sm-6"><a class="btn btn-outline-dark" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= e(rawurlencode($mapQuery)) ?>" target="_blank" rel="noopener">Get directions</a></div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
