<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function showAll()
    {
        return 'Это все страницы';
    }

    public function showOne($id)
    {
        $pages = [
            1 => 'страница 1',
            2 => 'страница 2',
            3 => 'страница 3',
            4 => 'страница 4',
            5 => 'страница 5',
        ];

        if (isset($pages[$id])) {
            return $pages[$id];
        } else {
            return 'Страница не найдена';
        }
    }
}