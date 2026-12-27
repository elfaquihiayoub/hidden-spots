<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../classes/Place.php';
require_once __DIR__ . '/../../classes/Review.php';

$place = new Place();
$review = new Review();
$userId = $_SESSION['user_id'];

// Get current page number
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$placesPerPage = 12;

// Get user's places
$places = $place->getPlacesByUser($userId, $page, $placesPerPage);
$totalPlaces = $place->countPlacesByUser($userId);
$totalPages = ceil($totalPlaces / $placesPerPage);

$pageTitle = 'My Places - HiddenSpots';
?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="page-header py-10 text-center">
        <div class="flex-between flex flex-wrap items-center justify-between gap-4" style="max-width: 800px; margin: 0 auto; text-align: left;">
            <div>
                <h1>My Places</h1>
                <p>Manage your shared hidden spots</p>
            </div>
            <a href="add.php" class="btn btn-primary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">+ Add New Place</a>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success mb-5 rounded-lg border px-4 py-3 text-sm border-emerald-200 bg-emerald-50 text-emerald-800"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error mb-5 rounded-lg border px-4 py-3 text-sm border-red-200 bg-red-50 text-red-700"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <?php if (!empty($places)): ?>
        <div class="places-grid grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($places as $p): ?>
                <div class="place-card group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:shadow-lg">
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

                        <div class="place-card-actions mt-4 flex gap-2">
                                <a href="details.php?id=<?php echo $p['id']; ?>" class="btn btn-secondary btn-sm inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-white text-stone-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50 px-3 py-1.5 text-xs">View</a>
                                <a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-secondary btn-sm inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-white text-stone-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50 px-3 py-1.5 text-xs">Edit</a>
                                <form method="POST" action="../../actions/place.php" onsubmit="return confirm('Are you sure you want to delete this place?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="place_id" value="<?php echo $p['id']; ?>">
                                    <input type="hidden" name="_csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                    <button type="submit" class="btn btn-danger btn-sm inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-red-600 text-white hover:bg-red-700 px-3 py-1.5 text-xs" style="width: 100%;">Delete</button>
                                </form>
                            </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination mt-10 flex items-center justify-center gap-2">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>">Previous</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="active"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>">Next</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="empty-state col-span-full flex flex-col items-center gap-4 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-14 text-center text-stone-500">
            <p>You haven't shared any places yet.</p>
            <a href="add.php" class="btn btn-primary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Share Your First Hidden Spot</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
