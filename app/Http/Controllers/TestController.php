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
    public function showPerson()
{
    $name = 'Semen';
    $age = 20;
    $salary = 1000;

    return view('test.person', [
        'name' => $name,
        'age' => $age,
        'salary' => $salary
    ]);
}
public function t52()
{
    $class = 'red-text';

    return view('test.t52', [
        'class' => $class
    ]);
}
public function task53()
{
    return view('test.t53', [
        'val1' => 'Имя',
        'val2' => 'Фамилия',
        'val3' => 'Отчество'
    ]);
}
}


