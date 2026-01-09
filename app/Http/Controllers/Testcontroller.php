<?php

namespace App\Http\Controllers;

use App\http\Controllers\Controller;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function main(){
        return view('main');
    }
    public function people(){
        //$teacher = ['ครูพนอ,ครูภีรภัทร,ครูฉันทพัฒ'];
        $teacher =[
            ['teaid'=>'101','teaname'=>'ครูปกรณ์ ปัญญาดี','major'=>'เทคโนโลยีสารสนเทศ'],
            ['teaid'=>'102','teaname'=>'ครูฉันทพัฒน์ สมนึกเจริญสุข','major'=>'เทคโนโลยีสารสนเทศ'],
            ['teaid'=>'103','teaname'=>'ครูพงศิริ ธรรมวุฒิ','major'=>'เทคโนโลยีสารสนเทศ'],
            
        ];
        
       /* return view('people')(
        [
            'fname'=> 'นายสมชาย',
            'lname'=> 'ใจดี',
            'teacher'=> $teacher
        ] );
         */
        return view('people',compact('teacher'));
            
    }
    public function major(){
        return view('major');
    }
    public function contact(){
        return view('contact');
    }
    public function index(){
        return view('index');
    }
}
