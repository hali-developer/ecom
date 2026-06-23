<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Shop_model extends CI_Model {

    public function new_order_id(){
        return ORD_NUMBER_SEQ.rand(1111111111,9999999999);
    }


    public function get_order_items($id){
        $this->db->select('o.*, p.name as product_name, p.model as product_model, p.image as product_image');
        $this->db->from('orderdetail as o');
        $this->db->join('products as p', 'p.product_id = o.ProductID', 'left');
        $this->db->where('o.OrderNumber', $id);
        return $this->db->get()->result();
    }
    public function insert_cart($product_id, $qty=1, $color='', $size='', $option=''){
        $prd = $this->db->where(['product_id'=>$product_id, 'status'=>1])->get('products')->row();
        if(empty($prd)){ return NULL; }
        $session_id = session_id();
        $item = $this->db->where(['ProductID'=>$product_id, 'SessionID'=>$session_id, 'color'=>$color, 'size'=>$size, 'options'=>$option])
        ->get('temporaryshoppingbasket')->row();
        $user_id = $this->session->userdata('user_id')??0;

        if(!empty($item)){
            $this->db->where(["ID"=>$item->ID])->update('temporaryshoppingbasket', ['Qty'=>($item->Qty + $qty)]);
            return $item->ID;
        }else{
            $data = [
                'SessionID'=>$session_id,
                'ipaddress'=>$_SERVER['REMOTE_ADDR'],
                'UserID'=> $user_id,
                'ProductID'=>$product_id,
                'model'=>$prd->model,
                'name'=>$prd->name,
                'Qty'=>$qty,
                'Price'=>$prd->price,
                'color'=>$color,
                'size'=>$size,
                'options'=>$option, 
                'isdiscount'=>'N', 
                'discount'=>0, 
                'offer'=>0
            ];
            $this->db->insert('temporaryshoppingbasket', $data);
            return $this->db->insert_id();
        }
    }

    public function remove_cart_item($item_id){
        return $this->db->where(["ID"=>$item_id])->delete('temporaryshoppingbasket');
    }

    public function cart(){
        $session_id = session_id();
        $items = $this->db->select('b.*, p.image')->from('temporaryshoppingbasket as b')
        ->join('products as p', 'p.product_id = b.ProductID', 'LEFT')
        ->where(['b.SessionID'=>$session_id])->get()->result_array();
        $total_amount = array_reduce($items, function ($carry, $itm) {
            return $carry + ($itm['Price'] * $itm['Qty']);
        }, 0);
        return [
            "total_items"=>count($items),
            "items"=>$items,
            "total"=>$total_amount,
        ];
    }
    public function update_cart($data){
        // 1. Start the transaction in manual mode
        $this->db->trans_strict(TRUE); 
        $this->db->trans_begin();
        // 3. Execute the bulk update 
        $this->db->update_batch('temporaryshoppingbasket', $data, 'ID');
        // 4. Check for errors and handle success/failure
        if ($this->db->trans_status() === FALSE) {
            // An error occurred! Roll back all changes automatically
            $this->db->trans_rollback();
            
            // Log the error and return false or show an error message
            log_message('error', 'Bulk update failed: ' . $this->db->_error_message());
            return FALSE;
        } else {
            // Everything succeeded! Commit the changes permanently to the database
            $this->db->trans_commit();
            return TRUE;
        }
    }

}
