<?php
use App\Core\Csrf;
use App\Core\View;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= View::e($title ?? 'Coupon CMS') ?></title>
  <style>
    body{font-family:Arial,sans-serif;margin:0;background:#f5f7fb;color:#1c2434}
    .container{max-width:1100px;margin:0 auto;padding:20px}
    .card{background:white;border-radius:12px;padding:16px;margin-bottom:16px;box-shadow:0 2px 10px rgba(0,0,0,.05)}
    input,select,textarea,button{padding:8px;border:1px solid #ccd3e0;border-radius:8px}
    table{width:100%;border-collapse:collapse} th,td{padding:8px;border-bottom:1px solid #eef1f6;text-align:left}
    .row{display:flex;gap:8px;flex-wrap:wrap}.badge{padding:2px 8px;border-radius:16px;background:#d8e8ff}
  </style>
</head>
<body>
<div class="container">
  <?= $content ?? '' ?>
</div>
<form id="csrf-form" style="display:none"><input type="hidden" id="csrf-token" value="<?= Csrf::token() ?>"></form>
</body>
</html>
