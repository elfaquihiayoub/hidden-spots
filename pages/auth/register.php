<?php
session_start();
require_once __DIR__ . '/../../includes/csrf.php';

// If already logged in → redirect
if (isset($_SESSION['user_id'])) {
    header("Location: ../home.php");
    exit;
}

$pageTitle = 'Create Account - HiddenSpots';

// Compute base path reliably
$base = '../../';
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

<div class="auth-wrapper grid min-h-screen lg:grid-cols-2">
    <!-- Left: Full-bleed Image -->
    <div class="auth-image relative hidden lg:block">
        <img src="<?php echo $base; ?>assets/images/auth-bg.jpg" alt="Hidden spot">

        <div class="auth-branding absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-10 pt-24 text-white">
            <img src="<?php echo $base; ?>assets/images/logo.png" alt="HiddenSpots" class="auth-logo-img mb-4 h-16 w-auto">
            <p>Discover the quiet corners of the world, curated for those who seek serenity beyond the noise.</p>
        </div>
    </div>

    <!-- Right: Form Panel -->
    <div class="auth-form-side flex items-center justify-center bg-stone-50 px-4 py-12">
        <div class="auth-form-box w-full max-w-md rounded-3xl border border-stone-200 bg-white p-8 shadow-sm">
            <h2>Create Account</h2>
            <p>Start your journey to hidden serenity.</p>

            <!-- Segmented Tabs -->
            <div class="auth-segmented-tabs mb-6 grid grid-cols-2 rounded-full bg-stone-100 p-1 text-center text-sm font-semibold">
                <a href="login.php">Sign In</a>
                <button class="active">Create Account</button>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error mb-5 rounded-lg border px-4 py-3 text-sm border-red-200 bg-red-50 text-red-700"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success mb-5 rounded-lg border px-4 py-3 text-sm border-emerald-200 bg-emerald-50 text-emerald-800"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo $base; ?>actions/auth.php" id="registerForm">
                <input type="hidden" name="action" value="register">
                <input type="hidden" name="_csrf_token" value="<?php echo generateCsrfToken(); ?>">

                <div class="form-group mb-5">
                    <label for="username">Full Name</label>
                    <input type="text" id="username" name="username" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Your name" required
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>

                <div class="form-group mb-5">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="explorer@serenity.com" required
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="form-group mb-5" style="margin-bottom: 4px;">
                    <label for="password">Password</label>
                    <div class="password-wrapper relative">
                        <input type="password" id="password" name="password" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="At least 6 characters" required minlength="6">
                        <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600" onclick="togglePassword('password', this)" aria-label="Toggle password visibility">&#128065;</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-auth inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800 w-full py-3 mt-2">Create Account</button>
            </form>

            <p class="auth-footer-text mt-6 text-center text-xs text-stone-400">
                Already have an account? <a href="login.php">Sign In</a>
            </p>
            <p class="auth-footer-text mt-6 text-center text-xs text-stone-400">
                By creating an account, you agree to our <a href="#">Terms</a> and <a href="#">Privacy Policy</a>.
            </p>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, btn) {
    var input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = '&#128064;';
    } else {
        input.type = 'password';
        btn.innerHTML = '&#128065;';
    }
}
</script>

<script src="https://unpkg.com/preline@5.1.0/dist/preline.js"></script>
</body>
</html>
