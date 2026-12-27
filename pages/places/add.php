<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../classes/Place.php';

$place = new Place();
$categories = $place->getAllCategories();

$pageTitle = 'Share a Hidden Spot - HiddenSpots';
?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="page-header py-10 text-center">
        <h1>Share a Hidden Spot</h1>
        <p>Help others discover the beauty you've found</p>
    </div>

    <div class="form-wrapper mx-auto mb-14 max-w-2xl rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-10">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error mb-5 rounded-lg border px-4 py-3 text-sm border-red-200 bg-red-50 text-red-700"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success mb-5 rounded-lg border px-4 py-3 text-sm border-emerald-200 bg-emerald-50 text-emerald-800"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo $base; ?>actions/place.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="_csrf_token" value="<?php echo generateCsrfToken(); ?>">

            <div class="form-group mb-5">
                <label for="name">Place Name</label>
                <input type="text" id="name" name="name" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="e.g., Secret Beach Cove" required>
            </div>

            <div class="form-group mb-5">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group mb-5">
                <label for="location">Location</label>
                <input type="text" id="location" name="location_name" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="The exact location path">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group mb-5">
                    <label for="latitude">Latitude</label>
                    <input type="number" step="any" id="latitude" name="latitude" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="e.g., 40.7128">
                </div>

                <div class="form-group mb-5">
                    <label for="longitude">Longitude</label>
                    <input type="number" step="any" id="longitude" name="longitude" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="e.g., -74.0060">
                </div>
            </div>

            <div class="form-group mb-5">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" rows="5" placeholder="Tell us what makes this place special..."></textarea>
            </div>

            <div class="form-group mb-5">
                <label>Upload Images</label>
                <div class="upload-area cursor-pointer rounded-2xl border-2 border-dashed border-stone-300 bg-stone-50 px-6 py-10 text-center text-stone-500 transition hover:border-emerald-400 hover:bg-emerald-50/50">
                    <p>&#128247; Click to upload or drag and drop</p>
                    <p class="hint mt-1 text-xs text-stone-400">PNG, JPG, WEBP (max 5MB each, up to 5 images)</p>
                    <input type="file" name="images[]" id="imageInput" accept="image/*" multiple style="display: none;">
                </div>
                <div id="imagePreview" class="preview-grid mt-3 grid grid-cols-3 gap-3 sm:grid-cols-4"></div>
            </div>

            <div class="info-box mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                <p>&#128161; <strong>Curation Tip:</strong> Share places that are truly hidden and deserve protection. Help preserve their beauty by encouraging respectful visits.</p>
            </div>

            <div class="form-actions mt-2 flex flex-wrap justify-end gap-3 border-t border-stone-100 pt-6">
                <a href="list.php" class="btn btn-secondary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-white text-stone-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50">Cancel</a>
                <button type="submit" class="btn btn-primary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Share Hidden Spot</button>
            </div>
        </form>
    </div>
</div>

<script>
const uploadArea = document.querySelector('.upload-area');
const imageInput = document.getElementById('imageInput');
const imagePreview = document.getElementById('imagePreview');

uploadArea.addEventListener('click', () => imageInput.click());

imageInput.addEventListener('change', function(e) {
    imagePreview.innerHTML = '';
    Array.from(e.target.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'preview-item relative overflow-hidden rounded-xl';
            div.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            imagePreview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
