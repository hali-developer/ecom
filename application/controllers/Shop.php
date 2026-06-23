<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Shop extends CI_Controller {

	public function __construct() {

		parent::__construct();
		$this->load->model(['Web_model','Shop_model']);
	}
    
	public function cart()
	{
        $this->Web_model->load_view('cart');
	}
	public function checkout()
	{
		$cart = $this->Shop_model->cart();
		if(!isset($cart['total_items']) || $cart['total_items'] < 1){
			redirect(base_url(CART_SLUG));
		}
		$this->Web_model->load_view('checkout');
	}
	public function order_confirm($id)
	{
		$order = $this->Web_model->get_row('orders', ['md5(OrderNumber)'=>$id]);
		if(empty($order)){
			show_404();
		}
		$data['order'] = $order;
		$data['order_items'] = $this->Shop_model->get_order_items($order->OrderNumber);
        $this->Web_model->load_view('order_confirm', $data);
	}

}