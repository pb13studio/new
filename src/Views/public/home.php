<?php
use App\Core\View;
ob_start();
?>
<div class="card">
  <h1>Latest Coupon Codes</h1>
  <p>Deals auto-refresh every 30 seconds from CMS.</p>
</div>
<div class="card">
  <table>
    <thead><tr><th>Title</th><th>Code</th><th>Store</th><th>Category</th><th>Status</th></tr></thead>
    <tbody id="coupon-list">
      <?php foreach ($coupons as $coupon): ?>
      <tr>
        <td><?= View::e($coupon['title']) ?></td>
        <td><strong><?= View::e($coupon['code']) ?></strong></td>
        <td><?= View::e($coupon['store_name']) ?></td>
        <td><?= View::e($coupon['category_name']) ?></td>
        <td><span class="badge"><?= View::e($coupon['status']) ?></span></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script>
async function refreshCoupons(){
  const res = await fetch('/api/coupons');
  const json = await res.json();
  const rows = json.data.map(c => `<tr><td>${c.title}</td><td><strong>${c.code}</strong></td><td>${c.store_name}</td><td>${c.category_name}</td><td><span class="badge">${c.status}</span></td></tr>`);
  document.getElementById('coupon-list').innerHTML = rows.join('');
}
setInterval(refreshCoupons, 30000);
</script>
<?php
$content = ob_get_clean();
$title = 'Coupon Site';
require __DIR__ . '/../layouts/base.php';
