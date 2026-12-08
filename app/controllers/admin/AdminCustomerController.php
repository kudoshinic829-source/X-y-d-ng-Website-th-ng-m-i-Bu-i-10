<?php
class AdminCustomerController extends AdminController {
 public function index():void{$this->adminView('admin/customer/index',['pageTitle'=>'Quản lý khách hàng','customers'=>ReportService::customerStats()]);}
 public function detail($id):void{$u=User::find((int)$id);if(!$u||$u['role']!=='customer'){$this->redirect('admin/customer');return;}$this->adminView('admin/customer/detail',['pageTitle'=>'Chi tiết khách hàng','customer'=>$u,'orders'=>ReportService::customerOrderHistory((int)$id)]);}
}
