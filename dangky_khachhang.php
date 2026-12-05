<?php
require_once __DIR__.'/../dungchung/ham_dung_chung.php';csrf_check();$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$phone=trim($_POST['phone']??'');$pass=$_POST['password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8)$err='Vui lòng nhập tên, email hợp lệ và mật khẩu tối thiểu 8 ký tự.';
 else{
  try{$hash=password_hash($pass,PASSWORD_DEFAULT);$conn->begin_transaction();$st=$conn->prepare('INSERT INTO customers(name,email,phone,password_hash) VALUES(?,?,?,?)');$st->bind_param('ssss',$name,$email,$phone,$hash);$st->execute();$id=$conn->insert_id;$conn->commit();$_SESSION['customer_id']=$id;$_SESSION['customer_name']=$name;go('trang_chu.php');}
  catch(Throwable $e){$conn->rollback();$err='Email đã được sử dụng hoặc thông tin không hợp lệ.';}
 }
}
app_header('Đăng ký');?>
<div class="card form-card"><h1>Tạo tài khoản PhoneZone</h1><?php if($err):?><div class="alert error"><?=e($err)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><div class="field"><label>Họ và tên</label><input class="input" name="name" required></div><div class="field"><label>Email</label><input class="input" type="email" name="email" required></div><div class="field"><label>Số điện thoại</label><input class="input" name="phone"></div><div class="field"><label>Mật khẩu (ít nhất 8 ký tự)</label><input class="input" type="password" name="password" minlength="8" required></div><button class="btn">Đăng ký</button> <a href="dangnhap_khachhang.php">Đã có tài khoản?</a></form></div><?php app_footer();?>