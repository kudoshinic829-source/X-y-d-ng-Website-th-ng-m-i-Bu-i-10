<?php
class Order extends Model
{
    protected static string $table = 'orders';

    public static function findWithItems(int $id): ?array
    {
        $order = static::find($id);
        if (!$order) return null;
        $items = OrderItem::forOrder($id);
        $products = Product::findManyWithImage(array_column($items, 'product_id'));
        foreach ($items as &$item) {
            $item['image'] = $products[(int)$item['product_id']]['image'] ?? null;
        }
        unset($item);
        $order['items'] = $items;
        return $order;
    }

    public static function paginateByUser(int $userId, int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, $perPage);
        $offset = ($page - 1) * $perPage;
        $count = static::db()->prepare('SELECT COUNT(*) FROM orders WHERE user_id = :uid');
        $count->execute(['uid' => $userId]);
        $total = (int)$count->fetchColumn();
        $stmt = static::db()->prepare('SELECT * FROM orders WHERE user_id = :uid ORDER BY created_at DESC, id DESC LIMIT :lim OFFSET :off');
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return ['items'=>$stmt->fetchAll(), 'total'=>$total, 'page'=>$page, 'perPage'=>$perPage, 'totalPages'=>max(1,(int)ceil($total/$perPage))];
    }

    public static function searchAdmin(array $filters, int $page = 1, int $perPage = 15): array
    {
        $where = ['1=1'];
        $params = [];
        $status = (string)($filters['status'] ?? '');
        if ($status !== '' && array_key_exists($status, OrderStatusMachine::TRANSITIONS)) {
            $where[] = 'o.status = :status'; $params['status'] = $status;
        }
        $code = trim((string)($filters['code'] ?? ''));
        if ($code !== '') { $where[] = 'o.code LIKE :code'; $params['code'] = '%'.$code.'%'; }
        foreach (['date_from'=>'>=', 'date_to'=>'<='] as $key=>$operator) {
            $date = (string)($filters[$key] ?? '');
            if ($date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                $where[] = 'DATE(o.created_at) '.$operator.' :'.$key; $params[$key] = $date;
            }
        }
        $whereSql = implode(' AND ', $where);
        $page = max(1, $page); $perPage = max(1, $perPage); $offset = ($page-1)*$perPage;
        $count = static::db()->prepare("SELECT COUNT(*) FROM orders o WHERE {$whereSql}");
        $count->execute($params); $total = (int)$count->fetchColumn();
        $stmt = static::db()->prepare("SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN users u ON u.id=o.user_id WHERE {$whereSql} ORDER BY o.created_at DESC, o.id DESC LIMIT :lim OFFSET :off");
        foreach ($params as $key=>$value) $stmt->bindValue(':'.$key, $value);
        $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return ['items'=>$stmt->fetchAll(), 'total'=>$total, 'page'=>$page, 'perPage'=>$perPage, 'totalPages'=>max(1,(int)ceil($total/$perPage))];
    }
}
