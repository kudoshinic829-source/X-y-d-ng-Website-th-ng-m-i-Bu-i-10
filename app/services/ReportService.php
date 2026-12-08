<?php
class ReportService {
 private static function db(): PDO{return Database::getInstance();}
 public static function revenueByDay(string $from,string $to):array{$s=self::db()->prepare("SELECT DATE(created_at) day,SUM(total) revenue,COUNT(*) order_count FROM orders WHERE status='DELIVERED' AND DATE(created_at) BETWEEN ? AND ? GROUP BY DATE(created_at) ORDER BY day");$s->execute([$from,$to]);return $s->fetchAll();}
 public static function ordersByStatus():array{return self::db()->query('SELECT status,COUNT(*) total FROM orders GROUP BY status')->fetchAll();}
 public static function topSellingProducts(int $limit=5):array{$s=self::db()->prepare('SELECT p.id,p.name,p.sold_count,pi.file_name image FROM products p LEFT JOIN product_images pi ON pi.product_id=p.id AND pi.is_primary=1 WHERE p.sold_count>0 ORDER BY p.sold_count DESC LIMIT ?');$s->bindValue(1,$limit,PDO::PARAM_INT);$s->execute();return $s->fetchAll();}
 public static function lowStockProducts(int $threshold=5,int $limit=10):array{$s=self::db()->prepare("SELECT id,name,stock FROM products WHERE status='active' AND stock<? ORDER BY stock LIMIT ?");$s->bindValue(1,$threshold,PDO::PARAM_INT);$s->bindValue(2,$limit,PDO::PARAM_INT);$s->execute();return $s->fetchAll();}
 public static function customerStats():array{return self::db()->query("SELECT u.id,u.name,u.email,u.created_at,COUNT(DISTINCT o.id) order_count,COALESCE(SUM(CASE WHEN o.status='DELIVERED' THEN o.total ELSE 0 END),0) total_spent FROM users u LEFT JOIN orders o ON o.user_id=u.id WHERE u.role='customer' GROUP BY u.id,u.name,u.email,u.created_at ORDER BY total_spent DESC")->fetchAll();}
 public static function customerOrderHistory(int $uid):array{$s=self::db()->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC');$s->execute([$uid]);return $s->fetchAll();}
 public static function imageAudit():array{
  $db=self::db();$no=(int)$db->query('SELECT COUNT(*) FROM products p WHERE NOT EXISTS(SELECT 1 FROM product_images i WHERE i.product_id=p.id)')->fetchColumn();
  $few=$db->query("SELECT p.id,p.name,(SELECT COUNT(*) FROM product_images i WHERE i.product_id=p.id) image_count FROM products p WHERE p.status='active' HAVING image_count<2 ORDER BY image_count,p.name")->fetchAll();
  $all=$db->query('SELECT i.id,i.product_id,i.file_name,p.name product_name FROM product_images i JOIN products p ON p.id=i.product_id')->fetchAll();$missing=[];$base=realpath(__DIR__.'/../../public/uploads/products');
  foreach($all as $img){$file=$base?($base.DIRECTORY_SEPARATOR.basename($img['file_name'])):'';if(!$base||!is_file($file))$missing[]=$img;}
  return ['no_image_count'=>$no,'few_image_products'=>$few,'missing_file_products'=>$missing,'total_images'=>(int)$db->query('SELECT COUNT(*) FROM product_images')->fetchColumn()];
 }
}
