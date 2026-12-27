<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/csrf.php';

$pageTitle = 'Edit Profile - HiddenSpots';
?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="page-header py-10 text-center">
        <h1>Edit Profile</h1>
        <p>Update your account information</p>
    </div>

    <div class="form-wrapper mx-auto mb-14 max-w-2xl rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-10">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error mb-5 rounded-lg border px-4 py-3 text-sm border-red-200 bg-red-50 text-red-700"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success mb-5 rounded-lg border px-4 py-3 text-sm border-emerald-200 bg-emerald-50 text-emerald-800"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <!-- Update Profile Info -->
        <div style="margin-bottom: 32px;">
            <h3 class="mb-5 font-display text-xl font-bold text-stone-900">Profile Information</h3>

            <form method="POST" action="<?php echo $base; ?>actions/profile.php">
                <input type="hidden" name="action" value="update_profile">
                <input type="hidden" name="_csrf_token" value="<?php echo generateCsrfToken(); ?>">

                <div class="form-group mb-5">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                           value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>"
                           required maxlength="25">
                </div>

                <div class="form-group mb-5">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                           value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>"
                           required maxlength="60">
                </div>

                <div class="form-actions mt-2 flex flex-wrap justify-end gap-3 border-t border-stone-100 pt-6" style="justify-content: flex-start; border-top: none; padding-top: 0; margin-top: 8px;">
                    <button type="submit" class="btn btn-primary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Update Profile</button>
                </div>
            </form>
        </div>

        <hr style="border: none; border-top: 1px solid var(--border-light); margin: 32px 0;">

        <!-- Change Password -->
        <div>
            <h3 class="mb-5 font-display text-xl font-bold text-stone-900">Change Password</h3>

            <form method="POST" action="<?php echo $base; ?>actions/profile.php">
                <input type="hidden" name="action" value="change_password">
                <input type="hidden" name="_csrf_token" value="<?php echo generateCsrfToken(); ?>">

                <div class="form-group mb-5">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                </div>

                <div class="form-group mb-5">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                           required minlength="6" placeholder="At least 6 characters">
                </div>

                <div class="form-group mb-5">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control block w-full rounded-lg border-stone-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                           required minlength="6">
                </div>

                <div class="form-actions mt-2 flex flex-wrap justify-end gap-3 border-t border-stone-100 pt-6" style="justify-content: flex-start; border-top: none; padding-top: 0; margin-top: 8px;">
                    <button type="submit" class="btn btn-primary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-emerald-700 text-white hover:bg-emerald-800">Change Password</button>
                </div>
            </form>
        </div>

        <div style="margin-top: 32px; text-align: center;">
            <a href="profil.php" class="btn btn-secondary inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40 bg-white text-stone-700 ring-1 ring-inset ring-stone-300 hover:bg-stone-50">&larr; Back to Profile</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
