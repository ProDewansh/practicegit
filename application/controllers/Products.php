<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller {

  

    public function __construct() {
     parent::__construct();
     $this->load->model('Product_model');
    }
    public function index() {
     // $data['products'] = $this->Product_model->get_all();
     // $this->load->view('products/index', $data);
     $data['products'] = $this->Product_model->get_all();
     $this->load->view('products/index',$data);
    }

    public function store(){
     $data = [
      'name' => $this->input->post('name'),
      'price' => $this->input->post('price'),
      'quantity' => $this->input->post('quantity')
  ];
  $this->Product_model->insert($data);
  redirect('products');

    }

    public function edit($id){
     $data['product'] =$this->Product_model->get($id);
     $this->load->view('products/edit', $data);
    }

    
    public function update($id) {
     $data = [
         'name' => $this->input->post('name'),
         'price' => $this->input->post('price'),
         'quantity' => $this->input->post('quantity')
     ];

     $this->Product_model->update($id, $data);
     redirect('products');
 }

 public function delete($id) {
  $this->Product_model->delete($id);
  redirect('products');
}


}