<?php
require_once __DIR__.'/../dungchung/ham_dung_chung.php';admin_required();
$id=(int)($_GET['id']??0);$product=null;
if($id){$r=stmt_rows($conn,'SELECT * FROM products WHERE id=?','i',[$id]);$product=$r[0]??null;if(!$product){flash('error','Không tìm thấy điện thoại.');go('danh_sach_dt.php');}}
$brands=stmt_rows($conn,'SELECT id,name FROM brands WHERE active=1 ORDER BY name');app_header($id?'Sửa điện thoại':'Thêm điện thoại','admin');?>
<div class="card form-card" style="max-width:900px"><h1><?=$id?'Cập nhật điện thoại':'Thêm điện thoại mới'?></h1>
<form method="post" action="../xuly/<?=$id?'xuly_suaDT.php':'xuly_themDT.php'?>">
<input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="id" value="<?=$id?>">
<div class="form-grid">
<div class="field"><label>Tên điện thoại</label><input class="input" name="name" required value="<?=e($product['name']??'')?>"></div>
<div class="field"><label>Mã nội bộ (SKU)</label><input class="input" name="sku" required value="<?=e($product['sku']??'')?>"></div>
<div class="field"><label>Mã vạch (Barcode)</label><input class="input barcode" name="barcode" required value="<?=e($product['barcode']??'')?>"></div>
<div class="field"><label>Thương hiệu</label><select class="input" name="brand_id" required><option value="">Chọn thương hiệu</option><?php foreach($brands as $b):?><option value="<?=$b['id']?>" <?=($product['brand_id']??'')==$b['id']?'selected':''?>><?=e($b['name'])?></option><?php endforeach;?></select></div>
<div class="field"><label>Giá bán (VNĐ)</label><input class="input" type="number" min="1" name="price" required value="<?=e($product['price']??'')?>"></div>
<div class="field"><label>Giá nhập (VNĐ)</label><input class="input" type="number" min="0" name="cost_price" value="<?=e($product['cost_price']??0)?>"></div>
<div class="field"><label>Cảnh báo khi tồn kho dưới</label><input class="input" type="number" min="0" name="low_stock_level" value="<?=e($product['low_stock_level']??3)?>"></div>
<div class="field"><label>Đường dẫn ảnh</label><input class="input" name="image" placeholder="images/iphone.jpg" value="<?=e($product['image']??'')?>"></div>
</div><div class="field"><label>Mô tả sản phẩm</label><textarea class="input" rows="4" name="description"><?=e($product['description']??'')?></textarea></div>
<?php if($id):?><p class="muted">Số lượng tồn hiện tại: <b><?=$product['stock_qty']?></b>. Muốn thay đổi tồn kho, sử dụng chức năng nhập kho/điều chỉnh kho.</p><?php endif;?>
<button class="btn">Lưu thông tin</button> <a class="btn secondary" href="danh_sach_dt.php">Quay lại</a></form></div><?php app_footer();?>