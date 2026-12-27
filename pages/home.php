<?php

require_once __DIR__ . '/../classes/Place.php';
require_once __DIR__ . '/../classes/Review.php';
require_once __DIR__ . '/../includes/csrf.php';

$place = new Place();
$review = new Review();
$categories = $place->getAllCategories();
$recentPlaces = $place->getAllPlaces(1, 6); // 6 most recent places

$pageTitle = 'Home - HiddenSpots';
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section container grid items-center gap-10 py-14 lg:grid-cols-2 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="hero-content">
        <div class="hero-badge inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3.5 py-1.5 text-xs font-semibold text-emerald-800 ring-1 ring-inset ring-emerald-200">
            &#127807; Curated Serenity for Urban Explorers
        </div>
        <h1 class="hero-title mt-6 font-display text-5xl font-bold leading-tight text-stone-900 sm:text-6xl">Discover places only <span>locals know</span>.</h1>
        <p class="hero-description mt-5 max-w-xl text-lg leading-relaxed text-stone-600">
            Uncover the hidden gems, quiet corners, and secret sanctuaries tucked away in the bustle of the city. Hand-picked spots for those who seek peace.
        </p>
        <div class="hero-buttons mt-8 flex flex-wrap gap-3">
            <a href="places/list.php" class="btn btn-primary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Start Exploring &rarr;</a>
            <a href="places/add.php" class="btn btn-outline-dark inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-transparent text-stone-800 ring-1 ring-inset ring-stone-800 shadow-none hover:bg-stone-800 hover:text-white">Add a Spot &#9825;</a>
        </div>
    </div>
    <div class="hero-image-wrapper relative">
        <?php if (!empty($recentPlaces)): ?>
            <a href="places/details.php?id=<?php echo $recentPlaces[0]['id']; ?>">
                <img src="<?php echo !empty($recentPlaces[0]['image']) ? '../' . htmlspecialchars($recentPlaces[0]['image']) : $base . 'assets/images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($recentPlaces[0]['name']); ?>">
            </a>
        <?php else: ?>
            <img src="<?php echo $base; ?>assets/images/placeholder.jpg" alt="Featured hidden spot">
        <?php endif; ?>
        <div class="hero-image-label absolute bottom-4 left-4 rounded-2xl bg-white/90 px-5 py-3 shadow-lg backdrop-blur">
            <small>SPOT OF THE MONTH</small>
            <?php if (!empty($recentPlaces)): ?>
                <h3><?php echo htmlspecialchars($recentPlaces[0]['name']); ?></h3>
            <?php else: ?>
                <h3>The Verant Conservatory</h3>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section py-12">
    <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="section-header mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2>Find Your Vibe</h2>
                <p>Filter by the atmosphere you're craving today.</p>
            </div>
            <a href="places/list.php" class="view-all text-sm font-semibold text-emerald-700 hover:underline">View All Categories &rsaquo;</a>
        </div>

        <?php if (!empty($categories)): ?>
            <div class="categories-grid grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                <?php
                $categoryIconMap = [
                    'dating'        => ['class' => 'date',      'symbol' => '&#10084;'],
                    'date'          => ['class' => 'date',      'symbol' => '&#10084;'],
                    'romantic'      => ['class' => 'date',      'symbol' => '&#10084;'],
                    'exploring'     => ['class' => 'adventure', 'symbol' => '&#129517;'],
                    'explore'       => ['class' => 'adventure', 'symbol' => '&#129517;'],
                    'adventure'     => ['class' => 'adventure', 'symbol' => '&#129517;'],
                    'hiking'        => ['class' => 'adventure', 'symbol' => '&#129517;'],
                    'relaxing'      => ['class' => 'chill',     'symbol' => '&#127807;'],
                    'relax'         => ['class' => 'chill',     'symbol' => '&#127807;'],
                    'chill'         => ['class' => 'chill',     'symbol' => '&#127807;'],
                    'socializing'   => ['class' => 'social',    'symbol' => '&#128101;'],
                    'social'        => ['class' => 'social',    'symbol' => '&#128101;'],
                    'party'         => ['class' => 'social',    'symbol' => '&#127881;'],
                    'studying'      => ['class' => 'study',     'symbol' => '&#128214;'],
                    'study'         => ['class' => 'study',     'symbol' => '&#128214;'],
                    'library'       => ['class' => 'study',     'symbol' => '&#128214;'],
                    'work'          => ['class' => 'study',     'symbol' => '&#128187;'],
                    'nature'        => ['class' => 'nature',    'symbol' => '&#9968;'],
                    'park'          => ['class' => 'nature',    'symbol' => '&#9968;'],
                    'garden'        => ['class' => 'nature',    'symbol' => '&#127807;'],
                    'food'          => ['class' => 'food',      'symbol' => '&#127860;'],
                    'restaurant'    => ['class' => 'food',      'symbol' => '&#127860;'],
                    'cafe'          => ['class' => 'cafe',      'symbol' => '&#9749;'],
                    'coffee'        => ['class' => 'cafe',      'symbol' => '&#9749;'],
                    'music'         => ['class' => 'music',     'symbol' => '&#127925;'],
                    'art'           => ['class' => 'art',       'symbol' => '&#127912;'],
                    'culture'       => ['class' => 'art',       'symbol' => '&#127963;'],
                    'sport'         => ['class' => 'sport',     'symbol' => '&#9917;'],
                    'sports'        => ['class' => 'sport',     'symbol' => '&#9917;'],
                    'fitness'       => ['class' => 'sport',     'symbol' => '&#128170;'],
                ];
                foreach ($categories as $category):
                    $catNameLower = strtolower(trim($category['name']));
                    $iconData = $categoryIconMap[$catNameLower] ?? ['class' => 'chill', 'symbol' => '&#10024;'];
                ?>
                    <a href="places/list.php?category=<?php echo $category['id']; ?>" class="category-card flex flex-col items-center gap-3 rounded-2xl border border-stone-200 bg-white p-6 text-center shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="category-icon flex h-14 w-14 items-center justify-center rounded-full bg-emerald-50 text-2xl <?php echo $iconData['class']; ?>">
                            <?php echo $iconData['symbol']; ?>
                        </div>
                        <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                    </a>
                <?php
                endforeach;
                ?>
            </div>
        <?php else: ?>
            <p class="text-muted text-stone-500">No categories available yet.</p>
        <?php endif; ?>
    </div>
</section>

<!-- Hand-Picked Discoveries -->
<section class="discoveries-section py-12">
    <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="discoveries-header mb-8">
            <h2>Hand-Picked Discoveries</h2>
        </div>

        <?php if (!empty($recentPlaces)): ?>
            <div class="discoveries-grid grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php
                $displayPlaces = array_slice($recentPlaces, 0, 3);
                foreach ($displayPlaces as $p):
                    $avgRating = $review->getAverageRating($p['id']);
                    $ratingDisplay = $avgRating > 0 ? number_format($avgRating, 1) : 'No reviews';
                ?>
                    <div class="discovery-card group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:shadow-lg">
                        <div class="discovery-card-img relative overflow-hidden">
                            <a href="places/details.php?id=<?php echo $p['id']; ?>">
                                <img src="<?php echo !empty($p['image']) ? '../' . htmlspecialchars($p['image']) : '../assets/images/placeholder.jpg'; ?>"
                                     alt="<?php echo htmlspecialchars($p['name']); ?>">
                            </a>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <form method="POST" action="<?php echo $base; ?>actions/favorite.php" style="position:absolute;top:12px;right:12px;margin:0;">
                                    <input type="hidden" name="place_id" value="<?php echo $p['id']; ?>">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="_csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                    <button type="submit" class="discovery-bookmark flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-red-500 shadow transition hover:scale-110" title="Save to Favorites">&#10084;</button>
                                </form>
                            <?php endif; ?>
                            <span class="discovery-category-badge absolute left-3 top-3 inline-flex items-center rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-emerald-800 shadow-sm backdrop-blur"><?php echo htmlspecialchars($p['category_name'] ?? ''); ?></span>
                        </div>
                        <div class="discovery-card-body flex grow flex-col gap-2 p-5">
                            <h3 class="discovery-card-title font-display text-lg font-semibold text-stone-900 hover:text-emerald-700">
                                <a href="places/details.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></a>
                            </h3>
                            <div class="discovery-card-meta flex items-center justify-between gap-2 text-sm text-stone-500">
                                <span class="discovery-card-location flex items-center gap-1.5">&#9679; <?php echo htmlspecialchars($p['location_name'] ?? 'Unknown'); ?></span>
                                <span class="discovery-card-rating font-semibold text-amber-500">&#9733; <?php echo $ratingDisplay; ?></span>
                            </div>
                        </div>
                    </div>
                <?php
                endforeach;
                ?>
            </div>

            <a href="places/list.php" class="explore-all-btn mx-auto mt-10 flex w-fit inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Explore All Spots</a>
        <?php else: ?>
            <div class="empty-state col-span-full flex flex-col items-center gap-4 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-14 text-center text-stone-500">
                <p>No places shared yet. Be the first to share a hidden spot!</p>
                <a href="places/add.php" class="btn btn-primary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Share a Hidden Spot</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA / Newsletter Section -->
<section class="cta-section py-14">
    <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="cta-box rounded-3xl bg-emerald-900 px-6 py-12 text-center text-white sm:px-12">
            <div class="cta-content mx-auto max-w-2xl">
                <h2>Be the first to find the quietest corners.</h2>
                <p>Join our community of urban explorers and receive weekly curation of the most serene spots in your city.</p>
                <form class="cta-form mt-8 flex flex-col gap-3 sm:flex-row" onsubmit="return handleSubscribe(event);">
                    <input type="email" name="email" placeholder="Your email address" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
            <div class="cta-features mt-10 grid grid-cols-2 gap-4 md:grid-cols-4">
                <div class="cta-feature flex items-center justify-center gap-2 text-sm text-emerald-50">
                    <span class="cta-feature-icon text-lg">&#10024;</span>
                    <span>Curated by Locals</span>
                </div>
                <div class="cta-feature flex items-center justify-center gap-2 text-sm text-emerald-50">
                    <span class="cta-feature-icon text-lg">&#128737;</span>
                    <span>Verified Spots</span>
                </div>
                <div class="cta-feature flex items-center justify-center gap-2 text-sm text-emerald-50">
                    <span class="cta-feature-icon text-lg">&#128172;</span>
                    <span>Vibrant Community</span>
                </div>
                <div class="cta-feature flex items-center justify-center gap-2 text-sm text-emerald-50">
                    <span class="cta-feature-icon text-lg">&#128506;</span>
                    <span>Offline Maps</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<script>
function handleSubscribe(e) {
    e.preventDefault();
    var form = e.target;
    var email = form.querySelector('input[name="email"]').value;
    if (email) {
        alert('Thank you for subscribing with: ' + email);
        form.reset();
    }
    return false;
}
</script>
