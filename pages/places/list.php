<?php
require_once __DIR__ . '/../../classes/Place.php';
require_once __DIR__ . '/../../classes/Review.php';

$place = new Place();
$review = new Review();
$categories = $place->getAllCategories();

// Get current page number
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$placesPerPage = 12;

// Get search parameters
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Get places: use search() only when filters are active, otherwise getAllPlaces()
if (!empty($keyword) || (!empty($category_id) && $category_id !== 'all')) {
    $places = $place->search($keyword, $category_id);
} else {
    $places = $place->getAllPlaces($page, $placesPerPage);
}

$pageTitle = 'Explore Places - HiddenSpots';
?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="page-header py-10 text-center">
        <h1>Explore Places</h1>
        <p>Discover hidden gems from around the world</p>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error mb-5 rounded-lg border px-4 py-3 text-sm border-red-200 bg-red-50 text-red-700"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success mb-5 rounded-lg border px-4 py-3 text-sm border-emerald-200 bg-emerald-50 text-emerald-800"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <!-- Search Bar -->
    <div class="search-bar mx-auto mb-6 flex max-w-xl items-center gap-2 rounded-full border border-stone-200 bg-white px-5 py-3 shadow-sm transition focus-within:border-emerald-400 focus-within:ring-2 focus-within:ring-emerald-500/30">
        <span style="color: var(--text-muted);">&#128269;</span>
        <input type="text" id="searchInput" placeholder="Search places..." autocomplete="off">
    </div>

    <!-- Category Filters -->
    <div class="filter-tabs mb-8 flex flex-wrap justify-center gap-2">
        <button class="filter-tab active rounded-full border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-600 transition hover:border-emerald-400 hover:text-emerald-700" data-category="all">All</button>
        <?php foreach ($categories as $category): ?>
            <button class="filter-tab rounded-full border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-600 transition hover:border-emerald-400 hover:text-emerald-700" data-category="<?php echo $category['id']; ?>">
                <?php echo htmlspecialchars($category['name']); ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Places Grid -->
    <div id="placesGrid" class="places-grid grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php if (!empty($places)): ?>
            <?php foreach ($places as $p): ?>
                <div class="place-card group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:shadow-lg" data-category="<?php echo $p['category_id']; ?>">
                    <a href="details.php?id=<?php echo $p['id']; ?>">
                        <img src="<?php echo !empty($p['image']) ? '../../' . htmlspecialchars($p['image']) : '../../assets/images/placeholder.jpg'; ?>"
                             alt="<?php echo htmlspecialchars($p['name']); ?>"
                             class="place-card-img h-52 w-full object-cover transition duration-300 group-hover:scale-105">
                    </a>
                    <div class="place-card-body flex grow flex-col gap-2 p-5">
                        <span class="card-category inline-flex w-fit items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200"><?php echo htmlspecialchars($p['category_name'] ?? ''); ?></span>
                        <h3 class="place-card-title font-display text-lg font-semibold text-stone-900 hover:text-emerald-700">
                            <a href="details.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></a>
                        </h3>
                        <div class="place-card-info flex items-center gap-1.5 text-sm text-stone-500">
                            <span>&#9679;</span>
                            <span><?php echo htmlspecialchars($p['location_name'] ?? 'Unknown'); ?></span>
                            <?php $avgR = $review->getAverageRating($p['id']); ?>
                            <span style="margin-left:auto;">&#9733; <?php echo $avgR > 0 ? number_format($avgR, 1) : '—'; ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state col-span-full flex flex-col items-center gap-4 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-14 text-center text-stone-500" style="grid-column: 1 / -1;">
                <p>No places found.</p>
                <a href="add.php" class="btn btn-primary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Share the First Hidden Spot</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php
    $totalPlaces = $place->countAllPlaces();
    $totalPages = ceil($totalPlaces / $placesPerPage);

    // Build query string preserving filters
    $_qs = [];
    if (!empty($keyword)) $_qs['keyword'] = urlencode($keyword);
    if (!empty($category_id)) $_qs['category'] = $category_id;
    $_queryString = !empty($_qs) ? '&' . http_build_query($_qs) : '';

    if ($totalPages > 1):
    ?>
        <div class="pagination mt-10 flex items-center justify-center gap-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?><?php echo $_queryString; ?>">Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $page): ?>
                    <span class="active"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="?page=<?php echo $i; ?><?php echo $_queryString; ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?><?php echo $_queryString; ?>">Next</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<script src="<?php echo $base; ?>assets/js/search.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
