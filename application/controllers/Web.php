<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Web extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('Web_model');
	}

//== MAIN PAGES ===============================================================

	public function index()
	{
		$data['home_categories'] = $this->Web_model->home_categories();
		$data['home_deals'] = $this->Web_model->home_deals();
		$data['trending_products'] = $this->Web_model->trending_products(0, 20);

		$this->Web_model->load_view('home', $data);
	}

//== END MAIN PAGES ===========================================================


//== STATIC PAGES =============================================================
	public function about_us()
	{
		$this->Web_model->load_view('about_us');
	}

	public function contact_us()
	{
		$this->Web_model->load_view('contact_us');
	}
	public function privacy_policy()
	{
		$this->Web_model->load_view('privacy_policy');
	}
	public function shipping_policy()
	{
		$this->Web_model->load_view('shipping_policy');
	}
	public function refund_policy()
	{
		$this->Web_model->load_view('refund_policy');
	}
	public function sitemap()
	{
		header('Content-Type: application/xml; charset=utf-8');
		$categories = $this->Web_model->get_result('category', ['Status'=>'Y']);
		$products = $this->Web_model->get_result('products', ['status'=>1]);
		$this->load->view('sitemap', ['categories'=>$categories, 'products'=>$products]);
	}

//== END STATIC PAGES =========================================================

//== SEARCH PAGES =============================================================
	public function search()
	{	
		$query = $this->input->get('query');
		$page_no = $this->input->get('page');
		
		$limit = 25 ;
		$total_products = $this->Web_model->search_total_products($query);
		$this->load->library('pagination');
		$config['base_url'] = base_url(SEARCH_SLUG);
		$config['first_url'] = base_url(SEARCH_SLUG);
		$config['total_rows'] = $total_products;
		$config['per_page'] = $limit;
		$config['use_page_numbers'] = TRUE;
		$config['page_query_string'] = TRUE;
		$config['reuse_query_string'] = TRUE;
		$config['enable_query_strings'] = TRUE;
		$config['query_string_segment'] = 'page';
		$config["full_tag_open"] = '<div class="pagnination"><ul>';
		$config["full_tag_close"] = "</ul></div>";
		$config['first_tag_open']   = '<li>';
		$config['first_tag_close']  = '</li>';
		$config['last_tag_open']    = '<li>';
		$config['last_tag_close']   = '</li>';
		$config['next_tag_open']    = '<li>';
		$config['next_tag_close']   = '</li>';
		$config['prev_tag_open']    = '<li>';
		$config['prev_tag_close']   = '</li>';
		$config['cur_tag_open']     = '<li class="active"><strong>';
		$config['cur_tag_close']    = '</strong></li>';
		$config['num_tag_open']     = '<li>';
		$config['num_tag_close']    = '</li>';
		$this->pagination->initialize($config);

		$data['current_page'] = $page_no;
		$data['products_limit'] = $limit;
		$data['total_products'] = $total_products;
		$data['pagination_links'] = $this->pagination->create_links();
		$data['products'] = $this->Web_model->search_products($query, $page_no, $limit);
		$this->Web_model->load_view('search', $data);
	}
//== END SEARCH PAGES =========================================================

//== CATEGORY PAGES ===========================================================
	public function category($slug, $page_no=1)
	{	
		$category = $this->Web_model->get_row('category', ['link'=>$slug, 'Status'=>'Y']);
		if(empty($category)){
			show_404();
		}
		$limit = 25 ;
		$total_products = $this->Web_model->category_total_products($category->Type, $category->ID);
		$this->load->library('pagination');
		$config['base_url'] = base_url($category->link.'/page');
		$config['first_url'] = base_url($category->link);
		$config['total_rows'] = $total_products;
		$config['per_page'] = $limit;
		$config['use_page_numbers'] = TRUE;
		$config["full_tag_open"] = '<div class="pagnination"><ul>';
		$config["full_tag_close"] = "</ul></div>";
		$config['first_tag_open']   = '<li>';
		$config['first_tag_close']  = '</li>';
		$config['last_tag_open']    = '<li>';
		$config['last_tag_close']   = '</li>';
		$config['next_tag_open']    = '<li>';
		$config['next_tag_close']   = '</li>';
		$config['prev_tag_open']    = '<li>';
		$config['prev_tag_close']   = '</li>';
		$config['cur_tag_open']     = '<li class="active"><strong>';
		$config['cur_tag_close']    = '</strong></li>';
		$config['num_tag_open']     = '<li>';
		$config['num_tag_close']    = '</li>';
		$this->pagination->initialize($config);

		$data['current_page'] = $page_no;
		$data['products_limit'] = $limit;
		$data['total_products'] = $total_products;
		$data['pagination_links'] = $this->pagination->create_links();
		$data['page'] = $category;
		$data['products'] = $this->Web_model->category_products($category->Type, $category->ID, $page_no, $limit);
		$data['bread_crumbs'] = $this->Web_model->category_parents($category->Type, $category->ID);
		$data['page_view'] = 'category';

		$this->Web_model->load_view('category', $data);
	}
//== END CATEGORY PAGES =======================================================

//== PRODUCT PAGES ============================================================
	public function product($slug)
	{	
		$product = $this->Web_model->get_row('products', ['model'=>$slug, 'status'=>1]);
		if(empty($product)){
			show_404();
		}

		$productid = $product->product_id;
		$this->Web_model->record_viewed($productid);

		$data['page'] = $product;
		$data['product_images'] = $this->Web_model->get_result('product_images', ['product_id'=>$productid]);
		$data['product_reviews'] = $this->Web_model->product_reviews($productid);
		$data['releated_products'] = $this->Web_model->category_products(3, $product->type3, 1, 5);
		$data['bread_crumbs'] = $this->Web_model->category_parents(3, $product->type3);
		$this->Web_model->load_view('detail', $data);
	}
	
//== END PRODUCT PAGES ========================================================
}
