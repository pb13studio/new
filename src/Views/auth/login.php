<?php
use App\Core\Csrf;
ob_start();
?>
<div class="card" style="max-width:420px;margin:80px auto;">
  <h2>Admin Login</h2>
  <?php if (!empty($error)): ?><p style="color:#c0392b;"> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?> </p><?php endif; ?>
  <form method="POST" action="/login" class="row">
    <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
    <input type="email" name="email" placeholder="Email" required style="width:100%">
    <input type="password" name="password" placeholder="Password" required style="width:100%">
    <button type="submit">Sign In</button>
  </form>
</div>
<?php
$content = ob_get_clean();
$title = 'Login';
require __DIR__ . '/../layouts/base.php';
