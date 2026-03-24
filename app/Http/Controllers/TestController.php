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
public function day()
{
    $day = 2; 

    return view('test.day', [
        'day' => $day
    ]);
}
public function season()
{
    $month = 3;

    return view('test.season', [
        'month' => $month
    ]);
}
public function ageCheck()
{
    $age = 19; 

    return view('test.age', [
        'age' => $age
    ]);
}
public function numbers()
{
    $arr = [1, 4, 7, 8];

    return view('test.numbers', [
        'arr' => $arr
    ]);
}
public function foreach()
{
    $arr = [1, 2, 3, 4, 5];

    return view('foreach.foreach', [
        'arr' => $arr
    ]);
}
public function seventwo()
{
    $arr = ['apple', 'banana', 'orange'];

    return view('foreach.seventwo', [
        'arr' => $arr
    ]);
}
public function sevensix()
{
    $arr = [1, 2, 3, 4, 5, 6];

    return view('foreach.sevensix', [
        'arr' => $arr
    ]);
}
public function sevenseven()
{
    $data = [1, 2, 3];

    return view('foreach.sevenseven', [
        'data' => $data
    ]);
}
 public function sevennine()
    {
        $sevennine = [
            ['name' => 'user1', 'surname' => 'surname1', 'salary' => 1000],
            ['name' => 'user2', 'surname' => 'surname2', 'salary' => 2000],
            ['name' => 'user3', 'surname' => 'surname3', 'salary' => 3000],
        ];
        return view('foreach.sevennine', compact('sevennine'));
    }
 public function forelse()
    {
        $arr = ['apple', 'banana', 'cherry'];
        return view('foreach.forelse', compact('arr'));
    }
 public function for()
    {
        return view('foreach.for');
    }
}


