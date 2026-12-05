<?php
require_once __DIR__.'/../dungchung/ham_dung_chung.php';
$q=trim($_GET['q']??''); $brand=(int)($_GET['brand']??0); $sort=$_GET['sort']??'new';
$sql='SELECT p.*,b.name brand_name FROM products p LEFT JOIN brands b ON b.id=p.brand_id WHERE p.status="active" AND p.stock_qty>0';
$types='';$params=[];
if($q!==''){ $sql.=' AND (p.name LIKE ? OR p.barcode LIKE ? OR b.name LIKE ?)';$like="%$q%";$types.='sss';array_push($params,$like,$like,$like);}
if($brand>0){$sql.=' AND p.brand_id=?';$types.='i';$params[]=$brand;}
$sql.=$sort==='price_asc'?' ORDER BY p.price ASC':($sort==='price_desc'?' ORDER BY p.price DESC':' ORDER BY p.created_at DESC');
$products=stmt_rows($conn,$sql,$types,$params);
$brands=stmt_rows($conn,'SELECT id,name FROM brands WHERE active=1 ORDER BY name');
app_header('Cửa hàng điện thoại');
?>
<section class="hero" id="hero">
<div><div class="eyebrow">PHONEZONE · SMARTPHONE STORE</div><h1 id="heroTitle">Công nghệ mới,<br>trải nghiệm khác biệt</h1><p id="heroText">Khám phá điện thoại chính hãng, giá tốt, tư vấn tận tâm và mua sắm an tâm.</p><a class="btn" href="#products">Khám phá sản phẩm →</a><div class="hero-controls"><button type="button" id="prev">‹</button><button type="button" id="next">›</button><div class="dots" id="dots"><button class="active"></button><button></button><button></button></div></div></div>
<div class="hero-art"><div class="phone one"></div><div class="phone two"></div><div class="phone three"></div></div>
</section>
<div class="section-title" id="products"><div><span class="muted">Lựa chọn nổi bật</span><h2>Điện thoại đang bán</h2></div><span class="muted"><?=count($products)?> sản phẩm</span></div>
<form class="filters" method="get"><input class="input" name="q" value="<?=e($q)?>" placeholder="Tìm tên điện thoại, mã vạch, thương hiệu..."><select name="brand"><option value="0">Tất cả thương hiệu</option><?php foreach($brands as $b):?><option value="<?=$b['id']?>" <?=$brand===$b['id']?'selected':''?>><?=e($b['name'])?></option><?php endforeach;?></select><select name="sort"><option value="new">Mới nhất</option><option value="price_asc" <?=$sort==='price_asc'?'selected':''?>>Giá tăng dần</option><option value="price_desc" <?=$sort==='price_desc'?'selected':''?>>Giá giảm dần</option></select><button class="btn">Lọc sản phẩm</button></form>
<div class="grid"><?php foreach($products as $p):?><article class="product"><a href="thongtin_dt.php?id=<?=$p['id']?>"><div class="product-img"><?php if($p['image']):?><img src="../<?=e($p['image'])?>" alt="<?=e($p['name'])?>"><?php else:?><div class="placeholder-phone">📱</div><?php endif;?></div></a><div class="product-info"><h3><?=e($p['name'])?></h3><div class="muted"><?=e($p['brand_name']??'')?></div><div class="price"><?=money($p['price'])?></div><div class="muted">Còn <?=$p['stock_qty']?> sản phẩm</div><div class="product-actions"><a class="btn secondary" href="thongtin_dt.php?id=<?=$p['id']?>">Chi tiết</a><form method="post" action="gio_hang.php" class="inline"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?=$p['id']?>"><button class="btn">Thêm giỏ</button></form></div></div></article><?php endforeach;?></div>
<?php if(!$products):?><div class="empty">Không tìm thấy sản phẩm phù hợp.</div><?php endif;?>
<script>
const slides=[['Công nghệ mới,<br>trải nghiệm khác biệt','Khám phá điện thoại chính hãng, giá tốt, tư vấn tận tâm và mua sắm an tâm.'],['Nâng cấp phong cách,<br>bứt phá hiệu năng','Chọn chiếc smartphone phù hợp với công việc, giải trí và phong cách của bạn.'],['Ưu đãi hấp dẫn<br>mỗi ngày tại PhoneZone','Sản phẩm đa dạng, thông tin rõ ràng, đặt hàng trực tuyến tiện lợi.']];
let si=0,timer;const title=document.getElementById('heroTitle'),desc=document.getElementById('heroText'),dots=[...document.querySelectorAll('#dots button')];
function show(n){si=(n+slides.length)%slides.length;title.innerHTML=slides[si][0];desc.textContent=slides[si][1];dots.forEach((d,i)=>d.classList.toggle('active',i===si));}
function auto(){clearInterval(timer);timer=setInterval(()=>show(si+1),5000)}
document.getElementById('prev').onclick=()=>{show(si-1);auto()};document.getElementById('next').onclick=()=>{show(si+1);auto()};dots.forEach((d,i)=>d.onclick=()=>{show(i);auto()});auto();
</script>
<?php app_footer(); ?>