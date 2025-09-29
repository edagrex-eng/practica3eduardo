<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class ControllerUser extends Controller
{
    public function edit(request $request){
        $name = $request->input("name","Eduardo Aguilar");
        $data = ["oper" => "edit","nombre"=>$name];
        return view("index",$data);
    }
}