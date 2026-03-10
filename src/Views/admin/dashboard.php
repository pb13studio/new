<?php
use App\Core\Csrf;
use App\Core\View;
ob_start();
?>
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;">
    <h2>Admin Dashboard</h2>
    <form method="POST" action="/logout"><input type="hidden" name="_csrf" value="<?= Csrf::token() ?>"><button>Logout</button></form>
  </div>
  <p>Welcome <?= View::e($user['name']) ?> (<?= View::e($user['role']) ?>)</p>
</div>

<div class="card">
  <h3>Create Coupon</h3>
  <form method="POST" action="/admin/coupons" class="row">
    <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
    <input name="title" placeholder="Title" required>
    <input name="code" placeholder="Code" required>
    <select name="store_id" required><?php foreach ($stores as $store): ?><option value="<?= (int)$store['id'] ?>"><?= View::e($store['name']) ?></option><?php endforeach; ?></select>
    <select name="category_id" required><?php foreach ($categories as $category): ?><option value="<?= (int)$category['id'] ?>"><?= View::e($category['name']) ?></option><?php endforeach; ?></select>
    <select name="status"><option value="draft">draft</option><option value="scheduled">scheduled</option><option value="active">active</option><option value="archived">archived</option></select>
    <input type="datetime-local" name="starts_at">
    <input type="datetime-local" name="ends_at">
    <textarea name="description" placeholder="Description"></textarea>
    <button type="submit">Save Coupon</button>
  </form>
</div>

<div class="row">
  <div class="card" style="flex:1;min-width:300px;">
    <h3>Create Store</h3>
    <form method="POST" action="/admin/stores" class="row">
      <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
      <input name="name" placeholder="Store name" required>
      <input name="slug" placeholder="store-slug" required>
      <input name="website" placeholder="https://example.com">
      <button>Add Store</button>
    </form>
  </div>
  <div class="card" style="flex:1;min-width:300px;">
    <h3>Create Category</h3>
    <form method="POST" action="/admin/categories" class="row">
      <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
      <input name="name" placeholder="Category name" required>
      <input name="slug" placeholder="category-slug" required>
      <button>Add Category</button>
    </form>
  </div>
</div>

<div class="card">
  <h3>Coupons</h3>
  <table>
    <thead><tr><th>Title</th><th>Code</th><th>Store</th><th>Category</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($coupons as $coupon): ?>
      <tr>
        <td><?= View::e($coupon['title']) ?></td>
        <td><?= View::e($coupon['code']) ?></td>
        <td><?= View::e($coupon['store_name']) ?></td>
        <td><?= View::e($coupon['category_name']) ?></td>
        <td><?= View::e($coupon['status']) ?></td>
        <td>
          <form method="POST" action="/admin/coupons/delete" onsubmit="return confirm('Delete coupon?')">
            <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
            <input type="hidden" name="id" value="<?= (int)$coupon['id'] ?>">
            <button>Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
$content = ob_get_clean();
$title = 'Admin';
require __DIR__ . '/../layouts/base.php';
