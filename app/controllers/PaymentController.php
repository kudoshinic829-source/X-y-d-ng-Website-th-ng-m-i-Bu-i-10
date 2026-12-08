<?php
class PaymentController extends Controller
{
    public function __construct(){ Auth::requireLogin(); }

    public function simulate($orderId): void
    {
        $order=Order::find((int)$orderId);
        if(!$order || (int)$order['user_id'] !== (int)Auth::id()){ $this->abort404(); return; }
        if($order['payment_status']!=='UNPAID' || $order['status']==='CANCELLED'){
            flash('error','Đơn hàng không ở trạng thái chờ thanh toán.');
            $this->redirect('order/detail/'.$orderId);
        }
        $key='payment_ref_'.(int)$orderId;
        if(empty($_SESSION[$key])) $_SESSION[$key]='SIM-'.$order['code'].'-'.bin2hex(random_bytes(3));
        $this->view('payment/simulate',['pageTitle'=>'Giả lập cổng thanh toán','order'=>$order,'transactionRef'=>$_SESSION[$key]]);
    }

    public function callback(): void
    {
        verify_csrf($_POST['csrf_token']??'');
        $orderId=(int)($_POST['order_id']??0);
        $ref=(string)($_POST['transaction_ref']??'');
        $result=($_POST['result']??'')==='success'?'success':'failed';
        $order=Order::find($orderId);
        if(!$order || (int)$order['user_id'] !== (int)Auth::id()){ $this->abort404(); return; }
        if($ref==='' || !hash_equals((string)($_SESSION['payment_ref_'.$orderId]??''),$ref)){
            flash('error','Mã giao dịch không hợp lệ hoặc phiên thanh toán đã hết hạn.');
            $this->redirect('order/detail/'.$orderId);
        }
        try{
            PaymentService::handleCallback($orderId,$ref,$result,(float)$order['total']);
            unset($_SESSION['payment_ref_'.$orderId]);
            flash($result==='success'?'success':'error',$result==='success'?'Thanh toán thành công.':'Thanh toán thất bại. Bạn có thể thử lại.');
        }catch(Throwable $e){ flash('error','Không thể xử lý thanh toán.'); }
        $this->redirect('order/detail/'.$orderId);
    }
}
