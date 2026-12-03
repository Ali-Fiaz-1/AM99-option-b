<?php defined("ROOT_PATH") or exit;
$page_title   = 'Glass, Windows & Door Solutions in Lahore | AM99 Windows & Doors';
$page_desc    = 'AM99 designs, fabricates and installs custom aluminium and uPVC windows, doors, glass and partitions for homes and businesses in Lahore.';
$preload_hero = 'hero-1';
$body_class   = 'page-home';
$GREVIEWS     = google_reviews(); // null until the Google API key + Place ID are configured
$quote        = ['index' => '11 — Contact'];

require ROOT_PATH . '/includes/header.php';

// fluid-style architecture + AM99 sections: hero → statement → collection → approach → services → office
// → projects → numbers → reviews → FAQs → insights → CTA banner → contact
foreach (['hero', 'about', 'collection', 'approach', 'services', 'office', 'projects', 'stats', 'reviews', 'faq', 'insights', 'cta', 'contact'] as $section) {
    require ROOT_PATH . '/sections/home/' . $section . '.php';
}

require ROOT_PATH . '/includes/footer.php';
