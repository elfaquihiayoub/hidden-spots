<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../classes/Place.php';
require_once __DIR__ . '/../../classes/Review.php';
require_once __DIR__ . '/../../classes/favorite.php';

$place = new Place();
$review = new Review();
$favorite = new Favorite();

$userId = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'User';
$email = $_SESSION['email'] ?? '';

// Get user's places
$myPlaces = $place->getPlacesByUser($userId, 1, 6);
$myPlacesCount = $place->countPlacesByUser($userId);

// Get user's favorites
$myFavorites = $favorite->getUserFavorites($userId);

$pageTitle = 'My Profile - HiddenSpots';
?>

<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <!-- Profile Header -->
    <div class="profile-header mt-10 flex flex-col items-center gap-6 rounded-3xl border border-stone-200 bg-white p-8 shadow-sm sm:flex-row">
        <div class="profile-avatar flex h-24 w-24 shrink-0 items-center justify-center rounded-full bg-emerald-700 font-display text-4xl font-bold text-white">
            <?php echo strtoupper(substr($username, 0, 1)); ?>
        </div>
        <div class="profile-info text-center sm:text-left">
            <h1><?php echo htmlspecialchars($username); ?></h1>
            <p><?php echo htmlspecialchars($email); ?></p>
            <div class="profile-stats mt-4 flex justify-center gap-8 sm:justify-start">
                <div class="stat-item flex flex-col">
                    <span class="stat-number text-2xl font-bold text-emerald-800"><?php echo $myPlacesCount; ?></span>
                    <span class="stat-label text-xs uppercase tracking-wide text-stone-400">Places Shared</span>
                </div>
                <div class="stat-item flex flex-col">
                    <span class="stat-number text-2xl font-bold text-emerald-800"><?php echo count($myFavorites); ?></span>
                    <span class="stat-label text-xs uppercase tracking-wide text-stone-400">Favorites</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="profile-actions mt-6 flex flex-wrap gap-3">
        <a href="edit.php" class="btn btn-secondary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-white text-stone-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50">Edit Profile</a>
        <a href="../places/add.php" class="btn btn-primary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">+ Share New Spot</a>
    </div>

    <!-- Tabs -->
    <div class="tabs mb-6 mt-10 flex gap-2 border-b border-stone-200">
        <button class="tab active -mb-px border-b-2 border-transparent px-5 py-2.5 text-sm font-semibold text-stone-500 transition hover:text-emerald-700" onclick="showTab('places')">My Places</button>
        <button class="tab -mb-px border-b-2 border-transparent px-5 py-2.5 text-sm font-semibold text-stone-500 transition hover:text-emerald-700" onclick="showTab('favorites')">Favorites</button>
    </div>

    <!-- My Places Tab -->
    <div id="places-tab" class="tab-content">
        <?php if (!empty($myPlaces)): ?>
            <div class="places-grid grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($myPlaces as $p): ?>
                    <div class="place-card group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:shadow-lg">
                        <a href="../places/details.php?id=<?php echo $p['id']; ?>">
                            <img src="<?php echo !empty($p['image']) ? '../../' . htmlspecialchars($p['image']) : '../../assets/images/placeholder.jpg'; ?>"
                                 alt="<?php echo htmlspecialchars($p['name']); ?>"
                                 class="place-card-img h-52 w-full object-cover transition duration-300 group-hover:scale-105">
                        </a>
                        <div class="place-card-body flex grow flex-col gap-2 p-5">
                            <h3 class="place-card-title font-display text-lg font-semibold text-stone-900 hover:text-emerald-700">
                                <a href="../places/details.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></a>
                            </h3>
                            <div class="place-card-info flex items-center gap-1.5 text-sm text-stone-500">
                                <span>&#9679;</span>
                                <span><?php echo htmlspecialchars($p['location_name'] ?? 'Unknown'); ?></span>
                                <?php $avgR = $review->getAverageRating($p['id']); ?>
                                <span style="margin-left:auto;">&#9733; <?php echo $avgR > 0 ? number_format($avgR, 1) : '—'; ?></span>
                            </div>
                            <div style="display: flex; gap: 8px; margin-top: 12px;">
                                <a href="../places/edit.php?id=<?php echo $p['id']; ?>" class="btn btn-secondary btn-sm inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-white text-stone-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50 px-3 py-1.5 text-xs">Edit</a>
                                <a href="../places/details.php?id=<?php echo $p['id']; ?>" class="btn btn-secondary btn-sm inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-white text-stone-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50 px-3 py-1.5 text-xs">View</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($myPlacesCount > 6): ?>
                <div class="text-center mt-3">
                    <a href="../places/user_places.php" class="btn btn-secondary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-white text-stone-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50">View All My Places</a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state col-span-full flex flex-col items-center gap-4 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-14 text-center text-stone-500">
                <p>You haven't shared any places yet.</p>
                <a href="../places/add.php" class="btn btn-primary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Share Your First Hidden Spot</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Favorites Tab -->
    <div id="favorites-tab" class="tab-content" style="display: none;">
        <?php if (!empty($myFavorites)): ?>
            <div class="places-grid grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($myFavorites as $fav): ?>
                    <div class="place-card group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:shadow-lg">
                        <a href="../places/details.php?id=<?php echo $fav['id']; ?>">
                            <img src="<?php echo !empty($fav['image']) ? '../../' . htmlspecialchars($fav['image']) : '../../assets/images/placeholder.jpg'; ?>"
                                 alt="<?php echo htmlspecialchars($fav['name']); ?>"
                                 class="place-card-img h-52 w-full object-cover transition duration-300 group-hover:scale-105">
                        </a>
                        <div class="place-card-body flex grow flex-col gap-2 p-5">
                            <h3 class="place-card-title font-display text-lg font-semibold text-stone-900 hover:text-emerald-700">
                                <a href="../places/details.php?id=<?php echo $fav['id']; ?>"><?php echo htmlspecialchars($fav['name']); ?></a>
                            </h3>
                            <div class="place-card-info flex items-center gap-1.5 text-sm text-stone-500">
                                <span>&#9679;</span>
                                <span><?php echo htmlspecialchars($fav['location_name'] ?? 'Unknown'); ?></span>
                                <?php $avgR = $review->getAverageRating($fav['id']); ?>
                                <span style="margin-left:auto;">&#9733; <?php echo $avgR > 0 ? number_format($avgR, 1) : '—'; ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state col-span-full flex flex-col items-center gap-4 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-14 text-center text-stone-500">
                <p>You haven't added any favorites yet.</p>
                <a href="../places/list.php" class="btn btn-primary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Explore Places</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function showTab(tabName) {
    if (typeof window.showTabPremium === 'function') {
        window.showTabPremium(tabName, event);
    } else {
        document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
        document.getElementById(tabName + '-tab').style.display = 'block';
        if (event && event.target) event.target.classList.add('active');
    }
}

// Auto-open favorites tab if URL has #favorites hash
(function() {
    if (window.location.hash === '#favorites') {
        setTimeout(function() {
            var tabs = document.querySelectorAll('.tab');
            if (tabs[1]) {
                if (typeof window.showTabPremium === 'function') {
                    window.showTabPremium('favorites', { currentTarget: tabs[1], target: tabs[1] });
                } else {
                    document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
                    document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
                    document.getElementById('favorites-tab').style.display = 'block';
                    tabs[1].classList.add('active');
                }
            }
        }, 100);
    }
})();
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
