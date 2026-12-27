<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../classes/Place.php';
require_once __DIR__ . '/../../classes/favorite.php';
require_once __DIR__ . '/../../classes/Review.php';

$place = new Place();
$favorite = new Favorite();
$review = new Review();

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$placeId = (int)$_GET['id'];
$placeData = $place->getPlaceById($placeId);

if (!$placeData) {
    header("Location: list.php");
    exit;
}

$isFavorite = $favorite->isFavorite($_SESSION['user_id'], $placeId);
$isOwner = $place->isOwner($placeId, $_SESSION['user_id']);
$reviews = $review->getByPlace($placeId);
$avgRating = $review->getAverageRating($placeId);
$userReview = $review->getUserReview($_SESSION['user_id'], $placeId);

$pageTitle = htmlspecialchars($placeData['name']) . ' - HiddenSpots';
?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <!-- Back Button -->
    <div style="margin-bottom: 20px;">
        <a href="list.php" class="btn btn-secondary btn-sm inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-white text-stone-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50 px-3 py-1.5 text-xs">&larr; Back to Explore</a>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error mb-5 rounded-lg border px-4 py-3 text-sm border-red-200 bg-red-50 text-red-700"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success mb-5 rounded-lg border px-4 py-3 text-sm border-emerald-200 bg-emerald-50 text-emerald-800"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <!-- Place Images Gallery -->
    <?php if (!empty($placeData['images'])): ?>
        <div class="details-gallery mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($placeData['images'] as $img): ?>
                <img src="../../<?php echo htmlspecialchars($img['image_path']); ?>"
                     alt="<?php echo htmlspecialchars($placeData['name']); ?>">
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="details-gallery mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <img src="../../assets/images/placeholder.jpg"
                 alt="<?php echo htmlspecialchars($placeData['name']); ?>"
                 style="width: 100%; max-height: 420px; object-fit: cover;">
        </div>
    <?php endif; ?>

    <!-- Place Info -->
    <div class="details-main-layout grid gap-8 lg:grid-cols-[1fr_320px]">
        <div>
            <h1 class="details-place-name font-display text-4xl font-bold text-stone-900"><?php echo htmlspecialchars($placeData['name']); ?></h1>

            <div class="details-meta-row mb-4 mt-3 flex items-center gap-3">
                <span class="card-category inline-flex w-fit items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200"><?php echo htmlspecialchars($placeData['category_name'] ?? 'Uncategorized'); ?></span>
                <?php if ($avgRating > 0): ?>
                    <span style="color: var(--primary); font-weight: 600; font-size: 0.9rem;">
                        &#9733; <?php echo number_format($avgRating, 1); ?>
                    </span>
                    <span style="color: var(--text-muted); font-size: 0.85rem;">
                        (<?php echo count($reviews); ?> reviews)
                    </span>
                <?php endif; ?>
            </div>

            <div class="place-card-info mb-2 flex items-center gap-1.5 text-sm text-stone-500">
                <span class="location-dot text-xs text-emerald-600">&#9679;</span>
                <span><?php echo htmlspecialchars($placeData['location_name'] ?? 'Location not specified'); ?></span>
            </div>

            <div class="details-about-card mt-5 rounded-2xl border border-stone-200 bg-white p-6 leading-relaxed text-stone-600 shadow-sm">
                <h3>About this place</h3>
                <p>
                    <?php echo nl2br(htmlspecialchars($placeData['description'] ?? 'No description provided.')); ?>
                </p>
            </div>

            <?php if ($isOwner): ?>
                <div class="details-owner-actions mt-6 flex flex-wrap gap-3">
                    <a href="edit.php?id=<?php echo $placeId; ?>" class="btn btn-secondary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-white text-stone-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50">Edit Place</a>
                    <form method="POST" action="../../actions/place.php" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this place?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="place_id" value="<?php echo $placeId; ?>">
                        <input type="hidden" name="_csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <button type="submit" class="btn btn-danger inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-red-600 text-white hover:bg-red-700">Delete</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div>
            <!-- Favorite Button -->
            <div class="sidebar-card mb-5 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <form method="POST" action="../../actions/favorite.php">
                    <input type="hidden" name="place_id" value="<?php echo $placeId; ?>">
                    <input type="hidden" name="_csrf_token" value="<?php echo generateCsrfToken(); ?>">

                    <?php if ($isFavorite): ?>
                        <input type="hidden" name="action" value="remove">
                        <button type="submit" class="btn btn-secondary btn-full inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-white text-stone-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50 w-full" style="color: var(--error);">
                            &#9829; Remove from Favorites
                        </button>
                    <?php else: ?>
                        <input type="hidden" name="action" value="add">
                        <button type="submit" class="btn btn-primary btn-full inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800 w-full">
                            &#9825; Add to Favorites
                        </button>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Location Info -->
            <?php if (!empty($placeData['latitude']) && !empty($placeData['longitude'])): ?>
                <div class="sidebar-card mb-5 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                    <h3>Location</h3>
                    <p style="color: var(--text-light); font-size: 0.875rem; line-height: 1.6;">
                        <strong>Latitude:</strong> <?php echo htmlspecialchars($placeData['latitude']); ?><br>
                        <strong>Longitude:</strong> <?php echo htmlspecialchars($placeData['longitude']); ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Reviews Section -->
    <div style="margin-top: 48px;">
        <h2 class="mb-7 font-display text-3xl font-bold text-stone-900">Reviews</h2>

        <!-- Review Form -->
        <div class="card rounded-2xl border border-stone-200 bg-white shadow-sm" style="padding: 28px; margin-bottom: 28px;">
            <h3 class="mb-5 font-display text-xl font-bold text-stone-900">Write a Review</h3>

            <form method="POST" action="../../actions/review.php">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="place_id" value="<?php echo $placeId; ?>">
                <input type="hidden" name="_csrf_token" value="<?php echo generateCsrfToken(); ?>">

                <div class="form-group mb-5">
                    <label>Rating</label>
                    <div class="stars-input flex flex-row-reverse justify-end gap-1">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>"
                                   <?php echo ($userReview && $userReview['rating'] == $i) ? 'checked' : ''; ?> required>
                            <label for="star<?php echo $i; ?>">&#9733;</label>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="form-group mb-5">
                    <label for="comment">Your Review</label>
                    <textarea id="comment" name="comment" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" rows="4" placeholder="Share your experience..."><?php echo htmlspecialchars($userReview['comment'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Submit Review</button>
            </form>
        </div>

        <!-- Reviews List -->
        <?php if (!empty($reviews)): ?>
            <?php foreach ($reviews as $r): ?>
                <div class="review-item mb-4 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                    <div class="review-header mb-3 flex items-center gap-3">
                        <div class="review-avatar flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-700 font-semibold text-white">
                            <?php echo strtoupper(substr($r['username'] ?? 'U', 0, 1)); ?>
                        </div>
                        <div>
                            <div class="review-name font-semibold text-stone-900"><?php echo htmlspecialchars($r['username'] ?? 'Anonymous'); ?></div>
                            <div class="review-date text-xs text-stone-400">
                                <?php echo date('M d, Y', strtotime($r['created_at'])); ?>
                            </div>
                        </div>
                        <div class="review-stars tracking-widest text-amber-500" style="margin-left: auto;">
                            <?php echo str_repeat('&#9733;', $r['rating']) . str_repeat('&#9734;', 5 - $r['rating']); ?>
                        </div>
                    </div>
                    <p class="review-text leading-relaxed text-stone-600"><?php echo nl2br(htmlspecialchars($r['comment'] ?? '')); ?></p>

                    <?php if ($r['user_id'] == $_SESSION['user_id']): ?>
                        <form method="POST" action="../../actions/review.php" style="margin-top: 12px;" onsubmit="return confirm('Delete this review?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="review_id" value="<?php echo $r['id']; ?>">
                            <input type="hidden" name="_csrf_token" value="<?php echo generateCsrfToken(); ?>">
                            <button type="submit" class="btn btn-danger btn-sm inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-red-600 text-white hover:bg-red-700 px-3 py-1.5 text-xs">Delete</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted text-center text-stone-500">No reviews yet. Be the first to share your thoughts!</p>
        <?php endif; ?>
    </div>
</div>

<script>
// Star rating logic
(function() {
    var starsContainer = document.querySelector('.stars-input');
    if (!starsContainer) return;

    var labels = starsContainer.querySelectorAll('label');
    var radios = starsContainer.querySelectorAll('input[name="rating"]');

    function highlightStars(value) {
        labels.forEach(function(label) {
            var starVal = parseInt(label.getAttribute('for').replace('star', ''));
            if (starVal <= value) {
                label.classList.add('selected');
            } else {
                label.classList.remove('selected');
            }
        });
    }

    labels.forEach(function(label) {
        label.addEventListener('click', function() {
            var val = parseInt(this.getAttribute('for').replace('star', ''));
            highlightStars(val);
        });
    });

    radios.forEach(function(radio) {
        if (radio.checked) {
            highlightStars(parseInt(radio.value));
        }
    });
})();
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
