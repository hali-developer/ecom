<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Web_model extends CI_Model {

    protected $auth_user;

    public function __construct() {
        parent::__construct();
        $auth_user_id = $this->session->userdata('user_id')??NULL;
        $this->auth_user = $this->get_row('customers', ['UserID'=>$auth_user_id, 'Active'=>1]);
        $this->load->model(['Shop_model']);
    }

//== META TAG FUNCTIONS ===========================================================
    public function meta_tags($page){
        $current_uri = uri_string() ??'';
        $page_tags = $this->db->where('page_url', $current_uri)->get('page_meta_tags')->row();
        $meta_title = $page_tags->page_title ?? $page->meta_title ?? SITE ?? '';
        $meta_desc = $page_tags->page_meta ?? $page->meta_description ?? SITE ?? '';
        $meta_keyword = $page->meta_keyword ?? SITE ?? '';

        $html_tags = '';
        $html_tags .= '<title>'.$meta_title.'</title>';
        $html_tags .= '<meta name="description" content="'.$meta_desc.'">';
        $html_tags .= '<meta name="keywords" content="'.$meta_keyword.'">';

        return $html_tags;
    }
//== END META TAG FUNCTIONS =======================================================

//== LOAD VIEW FUNCTIONS ==========================================================
    public function load_view($page, $data=[]){
        $data['page_view'] = $page;
        $data['menus'] = $this->category_menus();
        $data['auth_user'] = $this->auth_user;
        $data['cart'] = $this->Shop_model->cart();
        $data['meta_tags'] = $this->meta_tags($page);
		return $this->load->view('web', $data);
    }
//== END LOAD VIEW FUNCTIONS ======================================================

//== HOME FUNCTIONS ===============================================================
    public function home_categories($limit =18)
	{
        return $this->db->query("
            SELECT c.*, COUNT(p.product_id) AS total_products
            FROM category c
            LEFT JOIN (
                SELECT product_id,status, type1 AS category_id, 1 AS type FROM products WHERE status = 1
                UNION ALL
                SELECT product_id,status, type2 AS category_id, 2 AS type FROM products WHERE status = 1
                UNION ALL
                SELECT product_id,status, type3 AS category_id, 3 AS type FROM products WHERE status = 1
            ) p 
                ON p.type = c.type AND p.category_id = c.ID
            
            WHERE c.Status = 'Y'
            GROUP BY c.ID
            HAVING total_products > 20
            ORDER BY c.homepage DESC, c.sort DESC
            LIMIT $limit
        ")->result();
	}
    public function home_deals()
	{
        return $this->db->select('p.product_id, p.name, p.model, c.Category, p.short_description, p.image, p.price, p.OriginalPrice, p.offer, p.quantity')
        ->from('products as p')
        ->join('category as c', 'p.type3 = c.ID', 'LEFT')
        ->where('p.offer', 'Y')
        ->where('p.status', 1)
        ->order_by('p.is_home', 'DESC')
        ->limit(6)
        ->get()->result();
	}
    public function trending_products($offset=0, $limit=10)
	{   
        return $this->db->select('p.product_id, p.name, p.model, c.Category, p.short_description, p.image, p.price, p.OriginalPrice, p.offer, p.quantity')
        ->from('products as p')
        ->join('category as c', 'p.type3 = c.ID', 'LEFT')
        ->where('p.status', 1)
        ->order_by('p.product_id', 'DESC')
        ->limit(intval($limit), intval($offset))
        ->get()->result();
	}

	
//== END HOME FUNCTIONS ===========================================================

//== CATEGORY FUNCTIONS ===========================================================
    public function category_products($type, $cid, $page=1, $limit =18)
	{
        $offset = $page <= 1 ? 0 : ($page -1) * $limit;

        $type_where = 'p.type'.$type;

        return $this->db->select('p.product_id, p.name, p.model, c.Category, p.short_description, p.image, p.price, p.OriginalPrice')
        ->from('products as p')
        ->join('category as c', 'p.type3 = c.ID', 'LEFT')
        ->where($type_where, $cid)
        ->where('p.status', 1)
        ->order_by('p.product_id', 'DESC')
        ->limit($limit, $offset)
        ->get()->result();
	}
    public function category_total_products($type, $cid)
    {
        $type_where = 'type' . (int)$type;
        return $this->db
            ->from('products')
            ->where($type_where, $cid)
            ->where('status',1)
            ->count_all_results();
    }
    public function category_parents($type, $cid)
    {
        $categories = $this->db->select('ID,Category, link, Type, Parent_ID')->from('category')->where('status',1)->get()->result();
        $cat_array = array_column($categories,null, 'ID');
        $parents = [];
        if($type == 1){
            if(isset($cat_array[$cid])){
                $parents[] = $cat_array[$cid];
            }
        }elseif($type == 2){
            $first = $cat_array[$cid];
            if(isset($first) && $first->Parent_ID != 0){
                $second = $cat_array[$first->Parent_ID];
                $parents[] = $first;
                if(isset($second) && $second->Parent_ID != 0){
                    $parents[] = $second;
                }
            }
        }elseif($type == 3){
            $first = $cat_array[$cid];
            if(isset($first) && $first->Parent_ID != 0){
                $parents[] = $first;
                $second = $cat_array[$first->Parent_ID];
                if(isset($second) && $second->Parent_ID != 0){
                    $parents[] = $second;
                    $third = $cat_array[$second->Parent_ID];
                    if(isset($third)){
                        $parents[] = $third;
                    }
                }
            }
        }

        return $parents;
    }
//== END CATEGORY FUNCTIONS =======================================================

//== MENU FUNCTIONS ===============================================================
    public function category_menus(){
        $categories = $this->db->select('ID,Category, link, Type, Parent_ID')->from('category')->where('status',1)->get()->result_array();
        $main = [];
        $level2 = [];
        $level3 = [];

        // ======================
        // SEPARATE BY TYPE
        // ======================

        foreach ($categories as $cat) {

            // Add empty childs
            $cat['childs'] = [];

            if ($cat['Type'] == 1) {

                $main[$cat['ID']] = $cat;

            } elseif ($cat['Type'] == 2) {

                $level2[$cat['ID']] = $cat;

            } elseif ($cat['Type'] == 3) {

                $level3[$cat['ID']] = $cat;
            }
        }


        // ======================
        // ADD TYPE 3 INTO TYPE 2
        // ======================

        foreach ($level3 as $cat3) {

            $parentId = $cat3['Parent_ID'];

            if (isset($level2[$parentId])) {

                $level2[$parentId]['childs'][] = $cat3;
            }
        }


        // ======================
        // ADD TYPE 2 INTO TYPE 1
        // ======================

        foreach ($level2 as $cat2) {

            $parentId = $cat2['Parent_ID'];

            if (isset($main[$parentId])) {

                $main[$parentId]['childs'][] = $cat2;
            }
        }

        return $this->renderMenu(array_values($main));
    }
    private function renderMenu($menus)
    {
        $html = '';
        if (empty($menus)) return $html;
        $html .= '<ul>';
        foreach ($menus as $menu) {
            $html .= '<li>';
            $html .= '<a href="'.base_url($menu['link']).'" aria-label="'.$menu['link'].'">'.$menu['Category'].'</a>';
            // Recursive Childs
            if (!empty($menu['childs'])) {
                $html .= $this->renderMenu($menu['childs']);
            }
            $html .= '</li>';
        }
        $html .= '</ul>';
        return $html;
    }
//== END MENU FUNCTIONS ===========================================================

//== PRODUCT FUNCTIONS ============================================================
    public function product_reviews($id){
        $this->db->from('reviews');
        $this->db->where('product', $id);
        $this->db->order_by('Date', 'DESC');
        return $this->db->get()->result();
    }
    public function record_viewed($productid){
        $ipaddress = $_SERVER['REMOTE_ADDR']??NULL;
        $session_id = session_id()??NULL;

        $data_view = [
            'ip'=>$ipaddress,
            'product_id'=>$productid,
            'browser'=> $this->input->user_agent(),
            'session'=>$session_id,
            'referer'=>$_SERVER['HTTP_REFERER']??'',
            'order_cookie'=> $this->input->cookie('_fbp', TRUE),
            'order_fbcid' => $this->input->cookie('_fbc', TRUE)
        ];
        $this->db->insert('recently_viewed',$data_view);
    }
//== END PRODUCT FUNCTIONS ========================================================

//== SEARCH FUNCTIONS =============================================================
    public function search_products($query, $page=1, $limit =18)
	{
        if(empty($query)){ return [];}
        $offset = $page <= 1 ? 0 : ($page -1) * $limit;
        return $this->db->select('p.product_id, p.name, p.model, c.Category, p.short_description, p.image, p.price, p.OriginalPrice')
        ->from('products as p')
        ->join('category as c', 'p.type3 = c.ID', 'LEFT')
        ->like('name', $query)
        ->where('p.status', 1)
        ->order_by('p.product_id', 'DESC')
        ->limit($limit, $offset)
        ->get()->result();
	}
    public function search_total_products($query)
    {
        if(empty($query)){ return 0;}
        return $this->db
            ->from('products')
            ->like('name', $query)
            ->where('status',1)
            ->count_all_results();
    }
//== END SEARCH FUNCTIONS =========================================================


//== MAIN FUNCTIONS ===============================================================
    public function get_row($table, $where=null){
        $this->db->from($table);
        if(!empty($where)){
            $this->db->where($where);
        }
        return $this->db->get()->row();
    }

    public function get_result($table, $where=null, $limit=null, $offset=0){
        $this->db->from($table);
        if(!empty($where)){
            $this->db->where($where);
        }
        if(!empty($limit)){
            $this->db->limit($limit, $offset);
        }
        return $this->db->get()->result();
    }

    public function insert_data($table, $data){
        $this->db->insert($table, $data);
        return $this->db->insert_id();
    }
    public function update_data($table, $where,  $data){
        return $this->db->where($where)->update($table, $data);
    }
    public function insert_bulk($table, $data){
        return $this->db->insert_batch($table, $data);
    }
//== END MAIN FUNCTIONS ===========================================================


}
