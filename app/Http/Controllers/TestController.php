<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function show()
    {
        return 'TestController';
    }
    public function sum($num1, $num2)
    {
        return $num1 + $num2;
    }
    public function showw() { 
	    return view('test'); 
	}
    public function showUser()
{
    $name = 'Semen';
    $surname = 'Lebedev';

    return view('test.test', [
        'name' => $name,
        'surname' => $surname
    ]);
    }
}


