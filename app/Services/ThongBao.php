<?php
namespace App\Services;

Class ThongBao{
    private $so;

    //Hàm thực hiện cái gì đó
    private function RandomNumber(){
        $this->so = rand(1,100);
    } 
    
    //Hàm khởi tạo
    public function __construct(){
        $this->RandomNumber();
    }

    // Hàm để trả về
    public function index(){
        return $this->so;
    }
    
}