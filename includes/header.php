<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = isset($pageTitle) ? $pageTitle : 'HiddenSpots';

// Auto-compute relative path from current page to project root
$_rootPath = dirname(__DIR__) . '/';

$_scriptDir = dirname($_SERVER['SCRIPT_FILENAME']) . '/';
$_rootNormalized = str_replace('\\', '/', $_rootPath);
$_scriptNormalized = str_replace('\\', '/', $_scriptDir);

if (strpos($_scriptNormalized, $_rootNormalized) === 0) {
    $_diff = substr($_scriptNormalized, strlen($_rootNormalized));
    $_depth = substr_count($_diff, '/');
    $base = str_repeat('../', $_depth);
} else {
    $base = '';
}

// Determine active page for nav highlighting
$_currentPage = basename($_SERVER['SCRIPT_FILENAME'], '.php');
$_currentDir = basename(dirname($_SERVER['SCRIPT_FILENAME']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: { display: ['"Playfair Display"', 'serif'], sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
            colors: { brand: { 50:'#ecfdf5', 700:'#047857', 800:'#065f46', 900:'#064e3b' } }
        } } };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Small state/hook styles that Tailwind utilities cannot express (JS toggles these classes) */
        body { font-family: Inter, ui-sans-serif, system-ui; background:#fafaf9; color:#1c1917; }
        label { display:block; margin-bottom:.375rem; font-size:.875rem; font-weight:600; color:#44403c; }
        .page-header h1, .profile-info h1 { font-family:"Playfair Display",serif; font-size:2.25rem; font-weight:700; }
        .page-header p, .profile-info p { margin-top:.5rem; color:#78716c; }
        .section-header h2, .discoveries-header h2, .cta-box h2 { font-family:"Playfair Display",serif; font-size:1.875rem; font-weight:700; }
        .section-header p { margin-top:.25rem; color:#78716c; }
        .cta-box p { margin-top:.75rem; color:#d1fae5; }
        .cta-form input { flex:1; border-radius:.5rem; border:1px solid transparent; padding:.625rem 1rem; font-size:.875rem; color:#1c1917; }
        .cta-form button { border-radius:.5rem; background:#fff; padding:.625rem 1.25rem; font-size:.875rem; font-weight:600; color:#065f46; }
        .cta-form button:hover { background:#ecfdf5; }
        .hero-title span { color:#047857; }
        .hero-image-wrapper > a > img, .hero-image-wrapper > img { height:420px; width:100%; border-radius:1.5rem; object-fit:cover; box-shadow:0 25px 50px -12px rgb(0 0 0/.25); }
        .hero-image-label small { font-size:.65rem; font-weight:700; letter-spacing:.15em; color:#047857; }
        .hero-image-label h3 { font-family:"Playfair Display",serif; font-size:1.25rem; font-weight:700; }
        .category-card h3 { font-weight:600; }
        .discovery-card-img img { height:13rem; width:100%; object-fit:cover; transition:transform .3s; }
        .discovery-card:hover .discovery-card-img img { transform:scale(1.05); }
        .details-gallery img { height:16rem; width:100%; border-radius:1rem; object-fit:cover; }
        .details-about-card h3, .sidebar-card h3 { margin-bottom:.75rem; font-family:"Playfair Display",serif; font-size:1.125rem; font-weight:700; color:#1c1917; }
        .preview-item img, .image-grid-item img { height:6rem; width:100%; object-fit:cover; }
        .search-bar input { flex:1; background:transparent; font-size:.875rem; outline:none; }
        .filter-tab.active { border-color:#047857; background:#047857; color:#fff; }
        .pagination a, .pagination span { display:inline-flex; min-width:2.25rem; align-items:center; justify-content:center; border-radius:.5rem; border:1px solid #d6d3d1; background:#fff; padding:.45rem .8rem; font-size:.875rem; font-weight:500; }
        .pagination a:hover { border-color:#34d399; color:#047857; }
        .pagination span.active { border-color:#047857; background:#047857; color:#fff; }
        .tab.active { border-color:#047857; color:#047857; }
        .tab-content { transition:opacity .25s, transform .25s; }
        .place-card-actions form { flex:1; }
        .stars-input input { display:none; }
        .stars-input label { margin:0; cursor:pointer; font-size:1.875rem; line-height:1; color:#d6d3d1; transition:color .15s, transform .15s; }
        .stars-input label.selected, .stars-input label.hovered { color:#f59e0b; }
        .stars-input label.pulsing { transform:scale(1.25); }
        .auth-image > img { position:absolute; inset:0; height:100%; width:100%; object-fit:cover; }
        .auth-form-box > h2 { font-family:"Playfair Display",serif; font-size:1.875rem; font-weight:700; }
        .auth-form-box > p:first-of-type { margin:.5rem 0 1.5rem; color:#78716c; font-size:.875rem; }
        .auth-segmented-tabs > * { border-radius:9999px; padding:.5rem 0; color:#78716c; }
        .auth-segmented-tabs > .active { background:#fff; color:#1c1917; box-shadow:0 1px 3px rgb(0 0 0/.1); }
        .auth-footer-text a { font-weight:600; color:#047857; }
        .navbar.scrolled { box-shadow:0 4px 20px rgb(0 0 0/.08); }
        .nav-links { display:none; }
        .nav-links a { display:block; border-radius:.5rem; padding:.5rem .9rem; font-size:.875rem; font-weight:500; color:#57534e; }
        .nav-links a:hover { background:#f5f5f4; color:#047857; }
        .nav-links a.active { background:#ecfdf5; color:#047857; }
        .btn-logout { background:#fff !important; color:#44403c !important; box-shadow:inset 0 0 0 1px #d6d3d1; }
        .btn-logout:hover { background:#fef2f2 !important; color:#dc2626 !important; }
        .nav-toggle span { display:block; height:2px; width:1.5rem; background:#44403c; transition:.25s; }
        .nav-toggle.active span:nth-child(1) { transform:translateY(8px) rotate(45deg); }
        .nav-toggle.active span:nth-child(2) { opacity:0; }
        .nav-toggle.active span:nth-child(3) { transform:translateY(-8px) rotate(-45deg); }
        .footer-brand p { font-size:.875rem; color:#78716c; }
        .footer-links h4 { margin-bottom:.75rem; font-weight:600; }
        .footer-links ul { display:flex; flex-direction:column; gap:.5rem; font-size:.875rem; color:#78716c; }
        .footer-links a:hover { color:#047857; }
        .reveal-item { opacity:0; transform:translateY(16px); transition:opacity .6s ease, transform .6s ease; }
        .reveal-item.revealed { opacity:1; transform:none; }
        @media (min-width:768px) { .nav-links { display:flex; } .nav-overlay { display:none; } }
        @media (max-width:767px) {
            .nav-links { position:absolute; left:0; right:0; top:4rem; flex-direction:column; align-items:stretch; gap:.25rem; border-bottom:1px solid #e7e5e4; background:#fff; padding:1rem; box-shadow:0 20px 30px rgb(0 0 0/.1); }
            .nav-links.active { display:flex; }
            .nav-overlay { position:fixed; inset:0; top:4rem; background:rgb(0 0 0/.4); opacity:0; pointer-events:none; transition:opacity .25s; }
            .nav-overlay.active { opacity:1; pointer-events:auto; }
            body.drawer-open { overflow:hidden; }
        }
    </style>
</head>
<body>

<nav class="navbar sticky top-0 z-50 border-b border-stone-200/70 bg-white/85 backdrop-blur transition-shadow">
    <div class="nav-container relative mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="<?php echo $base; ?>pages/home.php" class="nav-logo flex items-center">
            <img src="<?php echo $base; ?>assets/images/logo.png" alt="HiddenSpots" class="nav-logo-img h-10 w-auto">
        </a>

        <button class="nav-toggle flex flex-col gap-1.5 p-2 md:hidden" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="nav-overlay"></div>

        <ul class="nav-links items-center gap-1">
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="<?php echo $base; ?>pages/home.php" class="<?php echo ($_currentPage === 'home') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="<?php echo $base; ?>pages/places/list.php" class="<?php echo ($_currentDir === 'places' && $_currentPage === 'list') ? 'active' : ''; ?>">Places</a></li>
                <li><a href="<?php echo $base; ?>pages/places/add.php" class="<?php echo ($_currentDir === 'places' && $_currentPage === 'add') ? 'active' : ''; ?>">Add Place</a></li>
                <li><a href="<?php echo $base; ?>pages/profile/profil.php" class="<?php echo ($_currentPage === 'profil') ? 'active' : ''; ?>">Profile</a></li>
                <li class="nav-mobile-logout md:hidden">
                    <a href="<?php echo $base; ?>actions/logout.php" class="nav-mobile-logout-btn block px-4 py-2 font-medium text-red-600">Logout</a>
                </li>
            <?php endif; ?>
        </ul>

        <div class="nav-right flex items-center gap-3">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?php echo $base; ?>actions/logout.php" class="nav-signin-btn btn-logout inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Logout</a>
            <?php else: ?>
                <a href="<?php echo $base; ?>pages/auth/login.php" class="nav-signin-btn inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Sign In</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="page-content min-h-[60vh]">
