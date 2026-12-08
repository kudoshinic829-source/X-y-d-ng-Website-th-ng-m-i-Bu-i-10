<?php
class PaymentService
{
    public static function handleCallback(int $orderId, string $transactionRef, string $status, float $amount): void
    {
        if (!in_array($status, ['success', 'failed'], true)) throw new RuntimeException('Kết quả thanh toán không hợp lệ.');
        $db = Database::getInstance();
        try {
            $db->prepare("INSERT INTO payments(order_id,method,amount,transaction_ref,status,paid_at) VALUES(:oid,'online',:amount,:ref,:status,CURRENT_TIMESTAMP)")
                ->execute(['oid'=>$orderId,'amount'=>$amount,'ref'=>$transactionRef,'status'=>$status]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') return;
            throw $e;
        }
        if ($status === 'success') {
            $db->prepare("UPDATE orders SET payment_status='PAID', payment_method='online' WHERE id=:id AND payment_status='UNPAID'")
                ->execute(['id'=>$orderId]);
        }
    }
}
