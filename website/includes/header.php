<?php defined("ROOT_PATH") or exit;
/** @var array $SITE @var array $NAV @var array $SERVICES */
$page_title = $page_title ?? $SITE['name'];
$page_desc  = $page_desc ?? 'Custom glass, aluminium and uPVC windows, doors and architectural installations for homes and businesses in Lahore.';
$canonical  = (isset($_SERVER['HTTP_HOST']) ? ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] : '') . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$og_image   = asset('img/hero-1.webp');
$MENU = [
    ['Home', ''], ['About', 'about-us/'], ['Services', 'services/'], ['Projects', 'projects/'],
    ['Blog', 'blog/'], ['FAQs', 'faqs/'], ['Contact', 'contact-us/'],
];
?>
<!doctype html>
<html lang="en-PK" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="theme-color" content="#0B1012">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_desc) ?>">
<meta property="og:image" content="<?= e($og_image) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('img/favicon-32.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">
<script>(function(d){d.classList.replace('no-js','js');try{var m=localStorage.getItem('am99-mood');if(m)d.setAttribute('data-mood',m)}catch(e){}})(document.documentElement);</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@300..600&family=JetBrains+Mono:wght@400;500&display=swap" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@300..600&family=JetBrains+Mono:wght@400;500&display=swap"></noscript>
<?php if (!empty($preload_hero)): ?>
<link rel="preload" as="image" href="<?= e(asset('img/' . $preload_hero . '-m.webp')) ?>" media="(max-width: 767px)" fetchpriority="high">
<link rel="preload" as="image" href="<?= e(asset('img/' . $preload_hero . '.webp')) ?>" media="(min-width: 768px)" fetchpriority="high">
<?php endif; ?>
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">

<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'HomeAndConstructionBusiness',
    'name' => $SITE['name'],
    'description' => $page_desc,
    'telephone' => '+923224593283',
    'image' => $og_image,
    'logo' => asset('img/logo-am99.png'),
    'parentOrganization' => ['@type' => 'Organization', 'name' => $SITE['parent']],
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'AM99 Office, AR Complex, Near NetSol, Service Lane, Ring Road',
        'addressLocality' => 'Lahore',
        'addressRegion' => 'Punjab',
        'addressCountry' => 'PK',
    ],
    'openingHoursSpecification' => [[
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
        'opens' => '09:00', 'closes' => '18:00',
    ]],
    'areaServed' => 'Lahore',
    'sameAs' => [$SITE['facebook'], $SITE['instagram']],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="<?= e($body_class ?? '') ?>">

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[200] focus:bg-gold focus:px-5 focus:py-3 focus:text-ink">Skip to content</a>

<!-- Top bar: logo centred, status left, quote right. It scrolls away; the floating pill stays. -->
<header class="topbar<?= !empty($topbar_dark) ? ' is-dark' : '' ?>">
  <div class="container grid h-[76px] grid-cols-[1fr_auto_1fr] items-center gap-4 md:h-[92px]">
    <div class="flex items-center gap-5 font-mono text-[0.6875rem] uppercase tracking-[0.12em]">
      <a href="<?= e($SITE['phone_href']) ?>" class="grid h-11 w-11 place-items-center border md:hidden <?= !empty($topbar_dark) ? 'border-ink/20' : 'border-white/30' ?>" aria-label="Call <?= e($SITE['phone']) ?>"><?= icon('phone', 'h-4 w-4') ?></a>
      <span class="hidden items-center gap-2.5 md:flex" data-status>
        <span class="status-dot" data-status-dot></span><span data-status-text>Mon–Sat · 9–6</span>
      </span>
      <a href="<?= e($SITE['phone_href']) ?>" class="link-u hidden opacity-80 hover:opacity-100 lg:inline"><?= e($SITE['phone']) ?></a>
    </div>
    <a href="<?= e(url()) ?>" class="block" aria-label="<?= e($SITE['name']) ?> — Home">
      <img src="<?= e(asset('img/logo-am99.png')) ?>" alt="<?= e($SITE['name']) ?>" width="707" height="346" class="h-10 w-auto md:h-12<?= !empty($topbar_dark) ? ' invert' : '' ?>">
    </a>
    <div class="flex justify-end">
      <a href="<?= e(url('contact-us/')) ?>" class="btn <?= !empty($topbar_dark) ? 'btn-ink' : 'btn-line-light' ?> !min-h-[44px] max-sm:[&>.ar]:hidden max-sm:[&>span]:px-3.5"><span>Get a Quote</span><span class="ar"><?= icon('arrow', 'h-4 w-4') ?></span></a>
    </div>
  </div>
</header>

<!-- Floating pill (bottom centre): day/dusk control · menu · live open status -->
<nav class="pill" aria-label="Main">
  <button type="button" class="pill-btn !px-0 w-[52px]" data-mood-toggle aria-label="Switch photo mood: day / dusk" title="Day / Dusk">
    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 4a8 8 0 0 0 0 16z" fill="currentColor"/></svg>
  </button>
  <a href="#menu" class="pill-btn min-w-[112px]" data-menu-toggle aria-controls="menu" aria-expanded="false">
    <span class="pill-ico" aria-hidden="true"><i></i><i></i></span><span data-menu-label>Menu</span>
  </a>
  <a href="<?= e($SITE['phone_href']) ?>" class="pill-btn !gap-2 !normal-case !tracking-normal" data-status aria-label="Opening hours — call <?= e($SITE['phone']) ?>">
    <span class="status-dot" data-status-dot></span><span class="whitespace-nowrap font-mono text-[0.6875rem] uppercase tracking-[0.1em]" data-status-text>9–6</span>
  </a>
</nav>

<div class="menu-backdrop" data-menu-close aria-hidden="true"></div>
<div class="menu-card" id="menu" role="dialog" aria-modal="true" aria-label="Site menu">
  <div class="flex-1 overflow-y-auto overscroll-contain" data-lenis-prevent>
    <div class="grid gap-8 p-5 sm:p-8 lg:grid-cols-12 lg:gap-10 lg:p-10">
      <!-- Main links -->
      <div class="lg:col-span-4">
        <div class="mb-4 flex items-center justify-between">
          <span class="label text-white/50">Menu</span>
          <a href="#main" class="grid h-10 w-10 place-items-center border border-white/15 text-white/80 hover:text-white" data-menu-close aria-label="Close menu"><?= icon('close', 'h-4 w-4') ?></a>
        </div>
        <ul>
          <?php foreach ($MENU as $i => [$label, $href]): ?>
            <li><a href="<?= e(url($href)) ?>" class="menu-link" <?= is_current($href) ? 'aria-current="page"' : '' ?>><small>0<?= $i + 1 ?></small><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Services: three groups (desktop columns) -->
      <div class="hidden lg:col-span-8 lg:block">
        <div class="mb-5 flex items-center justify-between">
          <span class="label text-white/50">Services</span>
          <a href="<?= e(url('services/')) ?>" class="link-u font-mono text-label uppercase text-gold">All 16 services</a>
        </div>
        <div class="grid grid-cols-3 gap-8">
          <?php foreach ($SERVICES as $svc): ?>
            <div class="menu-sub">
              <a href="<?= e(url($svc['url'])) ?>" class="!border-t-0 !pt-0 !text-white"><span class="text-lg"><?= e($svc['menu']) ?></span><?= icon('arrow', 'h-4 w-4') ?></a>
              <?php foreach ($svc['items'] as [$label, $href]): ?>
                <a href="<?= e(url($href)) ?>"><span><?= e($label) ?></span><?= icon('arrow', 'h-3.5 w-3.5 shrink-0') ?></a>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Services: grouped cards (phones / tablets) -->
      <div class="lg:hidden">
        <span class="label mb-3 text-white/50">Services</span>
        <div class="flex flex-col gap-2">
          <?php foreach ($SERVICES as $svc): ?>
            <details class="m-group">
              <summary><span><?= e($svc['menu']) ?> <span class="ml-1 font-mono text-[0.625rem] text-gold"><?= count($svc['items']) ?></span></span><?= icon('chev', 'h-4 w-4 transition-transform duration-300') ?></summary>
              <a href="<?= e(url($svc['url'])) ?>" class="!text-gold">All <?= e($svc['title']) ?></a>
              <?php foreach ($svc['items'] as [$label, $href]): ?>
                <a href="<?= e(url($href)) ?>"><?= e($label) ?></a>
              <?php endforeach; ?>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Contact row -->
  <div class="grid shrink-0 gap-4 border-t border-white/10 p-5 sm:p-6 lg:grid-cols-12 lg:items-center lg:px-10">
    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 font-mono text-[0.6875rem] uppercase tracking-[0.1em] text-white/60 lg:col-span-8">
      <a href="<?= e($SITE['phone_href']) ?>" class="flex items-center gap-2 text-white hover:text-gold"><?= icon('phone', 'h-3.5 w-3.5 text-gold') ?><?= e($SITE['phone']) ?></a>
      <a href="<?= e($SITE['whatsapp']) ?>" target="_blank" rel="noopener" class="flex items-center gap-2 hover:text-white"><?= icon('whatsapp', 'h-3.5 w-3.5 text-gold') ?>WhatsApp</a>
      <span class="flex items-center gap-2"><?= icon('clock', 'h-3.5 w-3.5 text-gold') ?>Mon–Sat · 9 AM – 6 PM</span>
    </div>
    <div class="grid grid-cols-2 gap-2 lg:col-span-4 lg:flex lg:justify-end">
      <?= btn('Call', $SITE['phone_href'], 'line-light', ['arrow' => false, 'icon' => 'phone', 'class' => 'w-full lg:hidden']) ?>
      <?= btn('Get a Quote', 'contact-us/', 'gold', ['class' => 'w-full lg:w-auto']) ?>
    </div>
  </div>
</div>

<main id="main">
