<?php
class OrderItem extends Model {
 protected static string $table='order_items';
 public static function forOrder(int $id):array {
  $s=static::db()->prepare('SELECT * FROM order_items WHERE order_id=:id ORDER BY id ASC');
  $s->execute(['id'=>$id]);return $s->fetchAll();
 }
}
