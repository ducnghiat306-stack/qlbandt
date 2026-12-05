<?php
require_once __DIR__.'/../dungchung/ham_dung_chung.php';csrf_check();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $action=$_POST['action']??'';$id=(int)($_POST['product_id']??0);
 if(!isset($_SESSION['cart']))$_SESSION['cart']=[];
 if($action==='add'){
  $r=stmt_rows($conn,'SELECT id,stock_qty,status FROM products WHERE id=?','i',[$id]);
  if($r && $r[0]['status']==='active' && $r[0]['stock_qty']>0){$qty=max(1,(int)($_POST['qty']??1));$_SESSION['cart'][$id]=min((int)$r[0]['stock_qty'],($_SESSION['cart'][$id]??0)+$qty);flash('success','Đã thêm sản phẩm vào giỏ hàng.');}
  else flash('error','Sản phẩm hiện không thể đặt mua.');
 }elseif($action==='update'){
  foreach(($_POST['qty']??[]) as $pid=>$qty){$pid=(int)$pid;$qty=(int)$qty;if($qty<=0)unset($_SESSION['cart'][$pid]);else $_SESSION['cart'][$pid]=min(99,$qty);}
  flash('success','Đã cập nhật giỏ hàng.');
 }elseif($action==='remove'){unset($_SESSION['cart'][$id]);flash('success','Đã xóa sản phẩm khỏi giỏ.');}
 go('gio_hang.php');
}
$ids=array_keys($_SESSION['cart']??[]);$items=[];
if($ids){$in=implode(',',array_fill(0,count($ids),'?'));$items=stmt_rows($conn,"SELECT * FROM products WHERE status='active' AND stock_qty>0 AND id IN ($in)",str_repeat('i',count($ids)),$ids);
 $found=array_column($items,'id');foreach($ids as $id){if(!in_array($id,$found))unset($_SESSION['cart'][$id]);}
}
$total=0;foreach($items as &$it){$it['qty']=$_SESSION['cart'][$it['id']];$total+=$it['qty']*$it['price'];}unset($it);
app_header('Giỏ hàng');
?>
<h1>Giỏ hàng của bạn</h1>
<?php if(!$items):?><div class="card empty">Giỏ hàng đang trống. <p><a class="btn" href="trang_chu.php">Tiếp tục mua sắm</a></p></div>
<?php else:?>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="update">
<div class="table-wrap"><table><tr><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th><th></th></tr>
<?php foreach($items as $it):?><tr><td><?=e($it['name'])?></td><td><?=money($it['price'])?></td><td><input class="input qty" type="number" min="0" max="<?=$it['stock_qty']?>" name="qty[<?=$it['id']?>]" value="<?=$it['qty']?>"></td><td><?=money($it['price']*$it['qty'])?></td><td><button class="btn danger" type="submit" form="remove-<?=$it['id']?>">Xóa</button></td></tr><?php endforeach;?>
</table></div><p><button class="btn secondary">Cập nhật giỏ</button></p></form>
<?php foreach($items as $it):?><form id="remove-<?=$it['id']?>" method="post" style="display:none"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?=$it['id']?>"></form><?php endforeach;?>
<div class="card" style="text-align:right"><h2>Tổng cộng: <span class="price"><?=money($total)?></span></h2><a class="btn" href="thanh_toan.php">Tiến hành đặt hàng</a></div>
<?php endif;?>
<?php app_footer();?>