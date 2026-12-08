<?php
class AdminInventoryController extends AdminController {
 const LOW_STOCK_THRESHOLD=5;
 public function index():void{
  $low=($_GET['low_stock']??'')==='1';
  $sql="SELECT p.*,pi.file_name AS image FROM products p LEFT JOIN product_images pi ON pi.product_id=p.id AND pi.is_primary=1 WHERE p.status='active'";
  if($low)$sql.=' AND p.stock < '.self::LOW_STOCK_THRESHOLD;
  $sql.=' ORDER BY p.stock ASC,p.name ASC';
  $this->adminView('admin/inventory/index',['pageTitle'=>'Quản lý tồn kho','products'=>Database::getInstance()->query($sql)->fetchAll(),'lowStockOnly'=>$low,'threshold'=>self::LOW_STOCK_THRESHOLD]);
 }
 public function update():void{
  verify_csrf($_POST['csrf_token']??'');$id=(int)($_POST['id']??0);$qty=(int)($_POST['add_quantity']??0);
  if($id<=0||!Product::find($id))flash('error','Không tìm thấy sản phẩm.');
  elseif($qty<=0)flash('error','Số lượng nhập phải lớn hơn 0.');
  else{Database::getInstance()->prepare('UPDATE products SET stock=stock+:qty WHERE id=:id')->execute(['qty'=>$qty,'id'=>$id]);flash('success','Đã nhập thêm '.$qty.' sản phẩm vào kho.');}
  $this->redirect('admin/inventory');
 }
}
