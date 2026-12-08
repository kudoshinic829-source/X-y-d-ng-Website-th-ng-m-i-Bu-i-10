<?php
class OrderController extends Controller
{
    private const PER_PAGE = 10;
    public function __construct() { Auth::requireLogin(); }

    public function history(): void
    {
        $page=max(1,(int)($_GET['page']??1));
        $this->view('order/history',['pageTitle'=>'Đơn hàng của tôi','result'=>Order::paginateByUser((int)Auth::id(),$page,self::PER_PAGE)]);
    }

    public function detail($id): void
    {
        $order=Order::findWithItems((int)$id);
        if(!$order || (int)$order['user_id'] !== (int)Auth::id()){ $this->abort404(); return; }
        $this->view('order/detail',['pageTitle'=>'Chi tiết đơn hàng '.$order['code'],'order'=>$order,'payments'=>Payment::forOrder((int)$id)]);
    }

    public function cancel($id): void
    {
        verify_csrf($_POST['csrf_token']??'');
        $order=Order::find((int)$id);
        if(!$order || (int)$order['user_id'] !== (int)Auth::id()){ $this->abort404(); return; }
        if($order['status']!=='PENDING'){
            flash('error','Chỉ có thể hủy đơn hàng khi đang chờ xác nhận.');
            $this->redirect('order/detail/'.$id);
        }
        try{
            OrderService::changeStatus((int)$id,'CANCELLED',Auth::id(),'Khách tự hủy đơn hàng');
            flash('success','Đã hủy đơn hàng và hoàn lại tồn kho.');
        }catch(Throwable $e){ flash('error','Không thể hủy đơn hàng: '.$e->getMessage()); }
        $this->redirect('order/detail/'.$id);
    }
}
