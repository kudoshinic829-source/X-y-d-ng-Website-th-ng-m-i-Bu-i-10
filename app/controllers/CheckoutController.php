<?php
class CheckoutController extends Controller {
 public function __construct(){Auth::requireLogin();}
 public function index():void{
  $cart=CartService::build();if(!$cart['lines']){flash('error','Giỏ hàng đang trống, không thể thanh toán.');$this->redirect('cart/index');}
  $ship=in_array($_SESSION['shipping_method']??'',['standard','express'],true)?$_SESSION['shipping_method']:'standard';
  $code=(string)($_SESSION['coupon_code']??'');$pricing=PricingService::calculate($cart['lines'],$code,$ship);
  $profile=User::find((int)Auth::user()['id'])??[];
  $this->view('checkout/index',['pageTitle'=>'Thanh toán','cart'=>$cart,'pricing'=>$pricing,'shippingMethod'=>$ship,'user'=>array_merge(Auth::user()??[],$profile)]);
 }
 public function placeOrder():void{
  verify_csrf($_POST['csrf_token']??'');$name=trim((string)($_POST['receiver_name']??''));$phone=trim((string)($_POST['phone']??''));$address=trim((string)($_POST['address']??''));
  $ship=in_array($_POST['shipping_method']??'',['standard','express'],true)?$_POST['shipping_method']:'standard';
  if($name===''||$phone===''||$address===''){flash('error','Vui lòng điền đầy đủ thông tin người nhận.');$this->redirect('checkout/index');}
  $cart=CartService::build();if(!$cart['lines']){flash('error','Giỏ hàng đang trống.');$this->redirect('cart/index');}
  try{$id=OrderService::placeOrder((int)Auth::user()['id'],$cart['lines'],(string)($_SESSION['coupon_code']??''),$ship,['receiver_name'=>$name,'phone'=>$phone,'address'=>$address]);}
  catch(Throwable $e){flash('error','Không thể đặt hàng: '.$e->getMessage());$this->redirect('checkout/index');}
  Cart::clear();unset($_SESSION['coupon_code'],$_SESSION['shipping_method']);$this->redirect('checkout/success/'.$id);
 }
 public function success($id):void{
  $order=Order::findWithItems((int)$id);if(!$order||(int)$order['user_id']!==(int)Auth::user()['id'])$this->abort404();
  $this->view('checkout/success',['pageTitle'=>'Đặt hàng thành công','order'=>$order]);
 }
}
