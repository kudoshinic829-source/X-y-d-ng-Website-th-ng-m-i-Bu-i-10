<?php
class Review extends Model {
 protected static string $table='reviews';
 public static function hasReviewed(int $uid,int $pid): bool { $s=self::db()->prepare('SELECT 1 FROM reviews WHERE user_id=? AND product_id=? LIMIT 1'); $s->execute([$uid,$pid]); return (bool)$s->fetchColumn(); }
 public static function canReview(int $uid,int $pid): bool { if(self::hasReviewed($uid,$pid)) return false; $s=self::db()->prepare("SELECT COUNT(*) FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE o.user_id=? AND oi.product_id=? AND o.status='DELIVERED'"); $s->execute([$uid,$pid]); return (int)$s->fetchColumn()>0; }
 public static function forProduct(int $pid): array { $s=self::db()->prepare('SELECT r.*,u.name AS reviewer_name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.product_id=? ORDER BY r.created_at DESC'); $s->execute([$pid]); return $s->fetchAll(); }
 public static function summaryForProduct(int $pid): array { $s=self::db()->prepare('SELECT AVG(rating) avg_rating,COUNT(*) total FROM reviews WHERE product_id=?'); $s->execute([$pid]); $r=$s->fetch(); return ['avg'=>$r['total']?round((float)$r['avg_rating'],1):null,'total'=>(int)$r['total']]; }
}
