<?php
class AdminOrderController extends AdminController
{
    private const PER_PAGE=15;
    public function index(): void
    {
        $filters=['status'=>$_GET['status']??'','code'=>$_GET['code']??'','date_from'=>$_GET['date_from']??'','date_to'=>$_GET['date_to']??''];
        $page=max(1,(int)($_GET['page']??1));
        $this->adminView('admin/order/index',['pageTitle'=>'Quản lý đơn hàng','result'=>Order::searchAdmin($filters,$page,self::PER_PAGE),'filters'=>$filters,'statuses'=>array_keys(OrderStatusMachine::TRANSITIONS)]);
    }
    public function detail($id): void
    {
        $order=Order::findWithItems((int)$id);
        if(!$order){ flash('error','Đơn hàng không tồn tại.'); $this->redirect('admin/order'); }
        $this->adminView('admin/order/detail',['pageTitle'=>'Đơn hàng '.$order['code'],'order'=>$order,'logs'=>OrderStatusLog::forOrder((int)$id),'payments'=>Payment::forOrder((int)$id),'nextStates'=>OrderStatusMachine::nextStates($order['status'])]);
    }
    public function changeStatus(): void
    {
        verify_csrf($_POST['csrf_token']??'');
        $id=(int)($_POST['id']??0); $new=(string)($_POST['status']??''); $note=trim((string)($_POST['note']??''));
        $order=Order::find($id);
        if(!$order){ flash('error','Đơn hàng không tồn tại.'); $this->redirect('admin/order'); }
        if($new==='CANCELLED' && $order['status']==='CONFIRMED' && Auth::role()!=='admin'){
            flash('error','Chỉ quản trị viên mới được hủy đơn đã xác nhận.'); $this->redirect('admin/order/detail/'.$id);
        }
        try{ OrderService::changeStatus($id,$new,Auth::id(),$note!==''?$note:null); flash('success','Đã cập nhật trạng thái đơn hàng.'); }
        catch(Throwable $e){ flash('error','Không thể cập nhật: '.$e->getMessage()); }
        $this->redirect('admin/order/detail/'.$id);
    }
    public function updateShipping(): void
    {
        verify_csrf($_POST['csrf_token']??''); $id=(int)($_POST['id']??0); $order=Order::find($id);
        if(!$order){ flash('error','Đơn hàng không tồn tại.'); $this->redirect('admin/order'); }
        Order::update($id,['shipping_carrier'=>trim((string)($_POST['shipping_carrier']??''))?:null,'tracking_code'=>trim((string)($_POST['tracking_code']??''))?:null]);
        flash('success','Đã cập nhật thông tin vận chuyển.'); $this->redirect('admin/order/detail/'.$id);
    }
    public function markRefunded(): void
    {
        verify_csrf($_POST['csrf_token']??'');
        if(Auth::role()!=='admin'){ flash('error','Chỉ quản trị viên mới được ghi nhận hoàn tiền.'); $this->redirect('admin/order'); }
        $id=(int)($_POST['id']??0); $order=Order::find($id);
        if(!$order || $order['status']!=='CANCELLED' || $order['payment_status']!=='PAID'){
            flash('error','Chỉ ghi nhận hoàn tiền cho đơn đã hủy và đã thanh toán.'); $this->redirect('admin/order/detail/'.$id);
        }
        Order::update($id,['payment_status'=>'REFUNDED']);
        flash('success','Đã ghi nhận hoàn tiền.'); $this->redirect('admin/order/detail/'.$id);
    }
}
