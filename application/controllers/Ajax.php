<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ajax extends CI_Controller {
    public function __construct() {
		parent::__construct();
		$this->load->model(['Web_model','Shop_model']);
	}
//== CART FUNCTIONS ============================================================
	public function add_to_cart()
	{	
        if($this->input->method() != 'post'){
            show_404();
        }

        $product_id = $this->input->post('product');
        $product_color = $this->input->post('product_color')??'';
        $product_size = $this->input->post('product_size')??'';
        $option = $this->input->post('product_option')??'';
        $qty = (int)$this->input->post('quantity');

        $cart_log = [
            "product_id"=>$product_id,
            "quantity"=>$qty,
            "ip"=>$this->input->ip_address()??'',
            "browser"=>$this->input->server('HTTP_USER_AGENT')??'',
            "referer"=>$this->input->server('HTTP_REFERER')??'',
            "session"=>session_id()
        ];
        $this->Web_model->insert_data('recent_cart', $cart_log);
        $insert_cart = $this->Shop_model->insert_cart($product_id, $qty, $product_color, $product_size, $option);
        $cart = $this->Shop_model->cart();
        if($insert_cart){
            echo json_encode([
                "status"=>true,
                "message"=>"Successfully product added to cart.",
                "total_cart_products"=>$cart['total_items']??0
            ]);
			return ;
        }else{
            echo json_encode([
                "status"=>false,
                "message"=>"Something went wrong.",
                "total_cart_products"=>$cart['total_items']??0
            ]);
			return ;
        }
	}
	public function update_cart()
	{	
        if($this->input->method() != 'post'){
            show_404();
        }
        $items = $this->input->post('items');
        $cart_items = [];
        foreach($items as $rid=>$itm){
            $cart_items[] = array(
                'ID'  => $rid,
                'Qty' => $itm['quantity']??1
            );
        }
        $update_cart = $this->Shop_model->update_cart($cart_items);
        if($update_cart){
            echo json_encode(['status'=>true, 'message'=>'Cart updated successfully.']);
        }else{
            echo json_encode(['status'=>false, 'message'=>'Something went wrong.']);
        }
        return '';
	}
	public function remove_cart_item()
	{	
        if($this->input->method() != 'post'){
            show_404();
        }
        $id = $this->input->post('id');
        if($this->Shop_model->remove_cart_item($id)){
            echo json_encode([
                "status"=>true,
                "message"=>"Cart item removed successfully."
            ]);
            return '';
        }else{
            echo json_encode([
                "status"=>false,
                "message"=>"Something went wrong."
            ]);
            return '';
        }
	}
    public function apply_copon(){
        if($this->input->method() != 'post'){
            show_404();
        }
        $coupon_code = $this->input->post('coupon_code');
        
		$coupon = $this->Web_model->get_row('coupons', ['code'=>$coupon_code, 'active'=>'Y']);
		if(empty($coupon)){
			return redirect($_SERVER['HTTP_REFERER'] ?? base_url());
		}

		$this->session->set_userdata('coupon', $coupon);
        
        $this->session->set_flashdata('msg', 'Coupon added successfully.');
        return redirect(base_url(CART_SLUG));
    }
    public function remove_copon(){
		$this->session->unset_userdata('coupon');
        $this->session->set_flashdata('msg', 'Coupon removed successfully.');
        return redirect(base_url(CART_SLUG));
    }
//== END CART FUNCTIONS ========================================================

//== PRODUCT FUNCTIONS =========================================================
    public function product_modal($product_id){
		$product = $this->Web_model->get_row('products', ['product_id'=>$product_id, 'status'=>1]);
		if(empty($product)){
			show_404();
		}
        $auth_user_id = $this->session->userdata('user_id')??NULL;
        $auth_user = $this->Web_model->get_row('customers', ['UserID'=>$auth_user_id, 'Active'=>1])??NULL;
        echo $this->load->view('sections/product_modal', ['product'=>$product, 'auth_user'=>$auth_user], true);
    }
    public function load_trending_products(){
		if($this->input->method() != 'post'){
            show_404();
        }
        $offset = $this->input->post('offset');
        if($offset > 250){
            return '';
        }
        $products = $this->Web_model->trending_products($offset, 20);
        $html = '';
        foreach($products as $prd){
            $html .= $this->load->view('sections/product_card', ['product_card'=>$prd], true);
        }
        echo $html;
    }
//== END PRODUCT FUNCTIONS =====================================================

//== CHECKOUT FUNCTIONS ========================================================

    public function ajax_checkout(){

        if($this->input->method() != 'post'){
            return show_404();
        }
        
        $this->form_validation->set_rules('name', 'Name', 'trim|required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('product', 'Product ID', 'trim|required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('email','Email','trim|required|valid_email|max_length[150]');
        $this->form_validation->set_rules('phone','Phone','trim|required|numeric|min_length[10]|max_length[15]');
        $this->form_validation->set_rules('address','Address','trim|required|min_length[10]|max_length[500]');

        $name = $this->input->post('name');
        $email = $this->input->post('email');
        $phone = $this->input->post('phone');
        $address = $this->input->post('address');
        $product_id = $this->input->post('product');
        $quantity = $this->input->post('quantity')??1;
        
        // VALIDATION CHECK
        if ($this->form_validation->run() == FALSE) {
            $data_res = [
                "status"=>false,
                "message"=>validation_errors()
            ];
            echo json_encode($data_res);
            return ;
        }

        $product = $this->Web_model->get_row('products', ['product_id'=>$product_id, 'status'=>1]);
		if(empty($product)){
			$data_res = [
                "status"=>false,
                "message"=>"Product Not Found"
            ];
            echo json_encode($data_res);
            return ;
		}

        $order_number = $this->Shop_model->new_order_id();
        $total_amount = $product->price * $quantity;
        $ip_address = $this->input->ip_address(); 
        // Get the visitor's User-Agent string
        $user_agent = $this->input->user_agent();
        $user_id = $this->session->userdata('user_id')??0;

        $order_data = [
            'UserID'=>$user_id,
            'OrderNumber'=>$order_number, 
            'Name'=>$name, 
            'Email'=>$email, 
            'Address'=>$address, 
            'Phone'=>$phone, 
            'Date'=>date('Y-m-d h:i:s'), 
            'Total'=>$total_amount, 
            'ip_address'=>$ip_address,
            'customer_browser'=>$user_agent, 
            'source'=>'web',
        ];
        $order_id = $this->Web_model->insert_data('orders', $order_data);

        $order_details = [
            'OrderNumber'=>$order_number, 
            'deDate'=>date('Y-m-d h:i:s'), 
            'ProductID'=>$product->product_id, 
            'Description'=>'', 
            'model'=>$product->model, 
            'Qty'=>$quantity, 
            'Price'=>$product->price, 
            'color'=>'', 
            'size'=>'', 
            'options'=>'', 
        ];
        $this->Web_model->insert_data('orderdetail', $order_details);
        
        if(!empty($order_id)){
			$data_res = [
                "status"=>true,
                "message"=>"Order Confirmed Successfully.",
                "link"=>base_url(ORDER_CONFIRM_SLUG.'/'.md5($order_number))
            ];
            echo json_encode($data_res);
            return ;
		}

        $data_res = [
            "status"=>false,
            "message"=>"Something Went Wrong",
        ];
        echo json_encode($data_res);
        return ;
    }
    public function place_order(){

        if($this->input->method() != 'post'){
            return show_404();
        }
        $cart = $this->Shop_model->cart();
		if(!isset($cart['total_items']) || $cart['total_items'] < 1){
			return redirect(base_url(CART_SLUG));
		}

        $this->form_validation->set_rules('name', 'Name', 'trim|required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('email','Email','trim|required|valid_email|max_length[150]');
        $this->form_validation->set_rules('phone','Phone','trim|required|numeric|min_length[10]|max_length[15]');
        $this->form_validation->set_rules('address','Address','trim|required|min_length[10]|max_length[500]');

        $name = $this->input->post('name');
        $email = $this->input->post('email');
        $phone = $this->input->post('phone');
        $address = $this->input->post('address');
        $mail = $this->input->post('mail') == 'on'?1:0;
        
        // VALIDATION CHECK
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', [
                "name"=>$name,
                "email"=>$email,
                "phone"=>$phone,
                "address"=>$address
            ]);
            return redirect(base_url(CHECKOUT_SLUG));
        }

        $order_number = $this->Shop_model->new_order_id();
        $sub_total =  $cart['total']??0;
        $coupon = $this->session->userdata('coupon');
        $is_discount = !empty($coupon)? $coupon->code : NULL;
        $discount = NULL;
        if(!is_null($is_discount)){
            $discount = round(( $sub_total / 100) * $coupon->rate);
        }
        $total_amount = $sub_total - $discount;
        $ip_address = $this->input->ip_address(); 
        // Get the visitor's User-Agent string
        $user_agent = $this->input->user_agent();
        $user_id = $this->session->userdata('user_id')??0;

        $order_data = [
            'UserID'=>$user_id,
            'mail'=>$mail, 
            'OrderNumber'=>$order_number, 
            'Name'=>$name, 
            'Email'=>$email, 
            'Address'=>$address, 
            'Phone'=>$phone, 
            'Date'=>date('Y-m-d h:i:s'), 
            'isdiscount'=>$is_discount, 
            'discount'=>$discount,
            'Total'=>$total_amount, 
            'ip_address'=>$ip_address,
            'customer_browser'=>$user_agent, 
            'source'=>'web',
        ];
        $order_id = $this->Web_model->insert_data('orders', $order_data);

        $order_details = [];
        foreach ($cart['items'] as $items){
            $order_details[] = [
                'OrderNumber'=>$order_number, 
                'deDate'=>date('Y-m-d h:i:s'), 
                'ProductID'=>$items['ProductID'], 
                'Description'=>'', 
                'model'=>$items['model'], 
                'Qty'=>$items['Qty'], 
                'Price'=>$items['Price'], 
                'color'=>$items['color'], 
                'size'=>$items['size'], 
                'options'=>$items['options'], 
            ];
        }
        $this->Web_model->insert_bulk('orderdetail', $order_details);
        
        $this->session->sess_regenerate(TRUE); 
        $this->session->unset_userdata('coupon');
        return redirect(base_url(ORDER_CONFIRM_SLUG.'/'.md5($order_number)));
    }
//== END CHECKOUT FUNCTIONS ====================================================

//== CONTACT US FUNCTIONS ======================================================
    public function contact_us()
	{	
        if($this->input->method() != 'post'){
            show_404();
        }
        $name = $this->input->post('name');
        $email = $this->input->post('email')??'';
        $subject = $this->input->post('subject')??'';
        $message = $this->input->post('message')??'';

        $data = [
            "name"=>$name,	
            "email"=>$email,
            "subject"=>$subject,	
            "message"=>$message	
        ];
        $insert_data = $this->Web_model->insert_data("contactus", $data);
        if($insert_data){
            echo json_encode([
                "status"=>true,
                "message"=>"Successfully query submitted."
            ]);
            
			return ;
        }else{
            echo json_encode([
                "status"=>false,
                "message"=>"Something went wrong."
            ]);
			return ;
        }
	}
//== END CONTACT US FUNCTIONS ==================================================

}
