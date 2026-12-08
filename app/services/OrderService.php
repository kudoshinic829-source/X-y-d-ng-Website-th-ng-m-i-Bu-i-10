<?php
class OrderService {
 public static function placeOrder(int $userId,array $cartLines,?string $couponCode,string $shippingMethod,array $shippingInfo):int {
  if(!$cartLines)throw new RuntimeException('Giỏ hàng trống, không thể đặt hàng.');
  $db=Database::getInstance();$db->beginTransaction();
  try {
   $fresh=[];
   foreach($cartLines as $line){
    $pid=(int)($line['product_id']??0);$qty=(int)($line['quantity']??0);
    if($pid<=0||$qty<=0)throw new RuntimeException('Thông tin sản phẩm không hợp lệ.');
    $s=$db->prepare('SELECT * FROM products WHERE id=:id FOR UPDATE');$s->execute(['id'=>$pid]);$p=$s->fetch();
    if(!$p)throw new RuntimeException('Sản phẩm trong giỏ không còn tồn tại.');
    if($p['status']!=='active')throw new RuntimeException('Sản phẩm '.$p['name'].' đã ngừng kinh doanh.');
    if((int)$p['stock']<$qty)throw new RuntimeException('Sản phẩm '.$p['name'].' chỉ còn '.$p['stock'].' sản phẩm trong kho.');
    $fresh[$pid]=['product_id'=>$pid,'quantity'=>$qty,'line_total'=>(float)$p['price']*$qty,'product'=>$p];
   }
   $pricing=PricingService::calculate(array_values($fresh),$couponCode,$shippingMethod);
   if($pricing['errors'])throw new RuntimeException(implode(' ',$pricing['errors']));
   $prefix='DH'.date('Ymd');$q=$db->prepare('SELECT COUNT(*) FROM orders WHERE code LIKE :p');$q->execute(['p'=>$prefix.'%']);
   $code=$prefix.'-'.str_pad((string)((int)$q->fetchColumn()+1),4,'0',STR_PAD_LEFT);
   $s=$db->prepare("INSERT INTO orders(code,user_id,receiver_name,phone,address,shipping_method,shipping_fee,subtotal,discount,total,coupon_id,payment_method,status,created_at) VALUES(:code,:uid,:receiver,:phone,:address,:shipping,:fee,:subtotal,:discount,:total,:coupon,'cod','PENDING',NOW())");
   $s->execute(['code'=>$code,'uid'=>$userId,'receiver'=>trim($shippingInfo['receiver_name']),'phone'=>trim($shippingInfo['phone']),'address'=>trim($shippingInfo['address']),'shipping'=>$shippingMethod,'fee'=>$pricing['shipping_fee'],'subtotal'=>$pricing['subtotal'],'discount'=>$pricing['discount'],'total'=>$pricing['total'],'coupon'=>$pricing['coupon']['id']??null]);
   $orderId=(int)$db->lastInsertId();
   $item=$db->prepare('INSERT INTO order_items(order_id,product_id,product_name,price,quantity,line_total) VALUES(:oid,:pid,:name,:price,:qty,:total)');
   $stock=$db->prepare('UPDATE products SET stock=stock-:q1,sold_count=sold_count+:q2 WHERE id=:id');
   foreach($fresh as $pid=>$line){$p=$line['product'];$item->execute(['oid'=>$orderId,'pid'=>$pid,'name'=>$p['name'],'price'=>$p['price'],'qty'=>$line['quantity'],'total'=>$line['line_total']]);$stock->execute(['q1'=>$line['quantity'],'q2'=>$line['quantity'],'id'=>$pid]);}
   if($pricing['coupon']!==null)$db->prepare('UPDATE coupons SET used_count=used_count+1 WHERE id=:id')->execute(['id'=>$pricing['coupon']['id']]);
   $db->commit();return $orderId;
  }catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
 }


 public static function changeStatus(int $orderId, string $newStatus, ?int $changedBy, ?string $note = null): void
 {
  $db=Database::getInstance(); $db->beginTransaction();
  try {
   $stmt=$db->prepare('SELECT * FROM orders WHERE id=:id FOR UPDATE');
   $stmt->execute(['id'=>$orderId]); $order=$stmt->fetch();
   if(!$order) throw new RuntimeException('Đơn hàng không tồn tại.');
   $oldStatus=(string)$order['status'];
   if(!OrderStatusMachine::can($oldStatus,$newStatus)) throw new RuntimeException("Không thể chuyển đơn hàng từ {$oldStatus} sang {$newStatus}.");
   if($newStatus==='CANCELLED'){
    $items=$db->prepare('SELECT product_id,quantity FROM order_items WHERE order_id=:oid');
    $items->execute(['oid'=>$orderId]);
    foreach($items->fetchAll() as $item){
     $db->prepare('UPDATE products SET stock=stock+:qty, sold_count=GREATEST(0,sold_count-:qty2) WHERE id=:pid')
       ->execute(['qty'=>$item['quantity'],'qty2'=>$item['quantity'],'pid'=>$item['product_id']]);
    }
   }
   $fields=['status'=>$newStatus];
   if($newStatus==='DELIVERED' && $order['payment_method']==='cod' && ($order['payment_status']??'UNPAID')==='UNPAID'){
    $fields['payment_status']='PAID';
    $db->prepare("INSERT INTO payments(order_id,method,amount,transaction_ref,status,paid_at) VALUES(:oid,'cod',:amount,:ref,'success',CURRENT_TIMESTAMP)")
      ->execute(['oid'=>$orderId,'amount'=>$order['total'],'ref'=>'COD-'.$order['code']]);
   }
   $set=implode(', ',array_map(fn($col)=>$col.'=:'.$col,array_keys($fields)));
   $fields['id']=$orderId;
   $db->prepare("UPDATE orders SET {$set} WHERE id=:id")->execute($fields);
   $db->prepare('INSERT INTO order_status_logs(order_id,old_status,new_status,changed_by,note,created_at) VALUES(:oid,:old,:new,:by,:note,NOW())')
     ->execute(['oid'=>$orderId,'old'=>$oldStatus,'new'=>$newStatus,'by'=>$changedBy,'note'=>$note]);
   $db->commit();
  } catch(Throwable $e){ if($db->inTransaction()) $db->rollBack(); throw $e; }
 }
}
