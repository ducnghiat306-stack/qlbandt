<?php
require_once __DIR__.'/../dungchung/ham_dung_chung.php';
$id=(int)($_GET['id']??0);
$r=stmt_rows($conn,'SELECT p.*,b.name brand_name FROM products p LEFT JOIN brands b ON b.id=p.brand_id WHERE p.id=? AND p.status="active"','i',[$id]);
if(!$r){flash('error','Sản phẩm không tồn tại hoặc đã tạm ngừng bán.');go('trang_chu.php');}
$p=$r[0];app_header($p['name']);
?>
<div class="detail"><div class="detail-image"><?php if($p['image']):?><img src="../<?=e($p['image'])?>" alt="<?=e($p['name'])?>"><?php else:?><div class="placeholder-phone">📱</div><?php endif;?></div><div><p class="muted">PhoneZone / <?=e($p['brand_name']??'')?></p><h1><?=e($p['name'])?></h1><div class="detail-price"><?=money($p['price'])?></div><p><?=nl2br(e($p['description']))?></p><p>SKU: <b><?=e($p['sku'])?></b></p><p>Mã vạch: <b class="barcode"><?=e($p['barcode'])?></b></p><p>Kho còn: <b><?=$p['stock_qty']?></b></p><form method="post" action="gio_hang.php"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?=$p['id']?>"><div class="field"><label>Số lượng</label><input class="input" type="number" name="qty" min="1" max="<?=$p['stock_qty']?>" value="1" style="max-width:120px"></div><button class="btn">🛒 Thêm vào giỏ hàng</button><a class="btn secondary" href="trang_chu.php">Quay lại cửa hàng</a></form></div></div>
<?php app_footer(); ?>