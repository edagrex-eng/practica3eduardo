<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class ControllerUser extends Controller
{
    public function edit(){
        $data = ["oper" => "edit"];
        return view("index",$data);
    }
}