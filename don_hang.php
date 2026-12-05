<?php
require_once __DIR__.'/../dungchung/ham_dung_chung.php';admin_required();csrf_check();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['id']??0);$status=$_POST['status']??'pending';$pay=$_POST['payment_status']??'unpaid';
 $allowed=['pending','confirmed','shipped','completed','cancelled'];$pays=['unpaid','paid','refunded'];
 if($id&&in_array($status,$allowed,true)&&in_array($pay,$pays,true)){
  try{$conn->begin_transaction();$old=stmt_rows($conn,'SELECT * FROM orders WHERE id=? FOR UPDATE','i',[$id]);if(!$old)throw new Exception('Không tìm thấy đơn hàng.');$old=$old[0];
   if($old['status']==='cancelled'&&$status!=='cancelled')throw new Exception('Đơn đã hủy không thể mở lại. Vui lòng tạo đơn mới.');
   if($status==='cancelled'&&$old['status']!=='cancelled'){
    $lines=stmt_rows($conn,'SELECT product_id,quantity FROM order_items WHERE order_id=?','i',[$id]);
    foreach($lines as $line){$st=$conn->prepare('UPDATE products SET stock_qty=stock_qty+? WHERE id=?');$st->bind_param('ii',$line['quantity'],$line['product_id']);$st->execute();$ref=$old['order_code'];$note='Hoàn kho do hủy đơn';$st=$conn->prepare('INSERT INTO stock_movements(product_id,movement_type,quantity,reference_code,note) VALUES(?,"return",?,?,?)');$st->bind_param('iiss',$line['product_id'],$line['quantity'],$ref,$note);$st->execute();}
   }
   $st=$conn->prepare('UPDATE orders SET status=?,payment_status=? WHERE id=?');$st->bind_param('ssi',$status,$pay,$id);$st->execute();
   $paidAt=$pay==='paid'?date('Y-m-d H:i:s'):null;$st=$conn->prepare('UPDATE payments SET status=?,paid_at=? WHERE order_id=?');$st->bind_param('ssi',$pay,$paidAt,$id);$st->execute();
   $conn->commit();flash('success','Đã cập nhật đơn hàng và trạng thái thanh toán.');
  }catch(Throwable $e){$conn->rollback();flash('error',$e->getMessage());}
 }go('don_hang.php');
}
$orders=stmt_rows($conn,'SELECT o.*,c.name customer_name FROM orders o JOIN customers c ON c.id=o.customer_id ORDER BY o.order_date DESC');app_header('Quản lý đơn hàng','admin');?>
<h1>Quản lý đơn hàng</h1><div class="table-wrap"><table><tr><th>Mã đơn</th><th>Khách hàng</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Trạng thái đơn</th><th>Thanh toán</th><th>Cập nhật</th></tr><?php foreach($orders as $o):?><tr><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="id" value="<?=$o['id']?>"><td><?=e($o['order_code'])?></td><td><?=e($o['customer_name'])?></td><td><?=e($o['order_date'])?></td><td><?=money($o['total_amount'])?></td><td><select name="status"><?php foreach(['pending','confirmed','shipped','completed','cancelled'] as $s):?><option value="<?=$s?>" <?=$o['status']===$s?'selected':''?>><?=$s?></option><?php endforeach;?></select></td><td><select name="payment_status"><?php foreach(['unpaid','paid','refunded'] as $s):?><option value="<?=$s?>" <?=$o['payment_status']===$s?'selected':''?>><?=$s?></option><?php endforeach;?></select></td><td><button class="btn">Lưu</button></td></form></tr><?php endforeach;?></table></div><?php app_footer();?>