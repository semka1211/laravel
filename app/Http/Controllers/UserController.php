<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str; 

class UserController extends Controller
{
    public function index()
    {
        $users = DB::table('users')->get();
        return view('users.index', ['users' => $users]);
    }
    public function task4()
    {
        $sql = DB::table('users')->where('id', '!=', 3)->toSql();
        dd($sql);
    }
    public function task5()
{
    $start = microtime(true);
    
    DB::table('posts')->where('id', '>', 5)->get();
    
    $end = microtime(true);
    $time = $end - $start;
    
    return "Время выполнения: " . $time . " сек.";
}
    public function task6()
    {
        $users = DB::table('users')->select('name', 'email')->get();
        
        return response()->json($users);
    }

    public function task7()
    {
        $users = DB::table('users')->select('name', 'email as user_email')->get();
        
        return response()->json($users);
    }

    public function task8()
    {
        $users = DB::table('users')->where('age', 30)->get();
        
        return response()->json($users);
    }

    public function task9()
    {
        $users = DB::table('users')->where('age', '!=', 30)->get();
        
        return response()->json($users);
    }

        public function task10()
    {
        $users = DB::table('users')->where('age', '>', 30)->get();
        
        return response()->json($users);
    }
    public function task11()
    {
        $users = DB::table('users')->where('age', '<', 30)->get();
        return response()->json($users);
    }

    public function task12()
    {
        $users = DB::table('users')->where('age', '<=', 30)->get();
        return response()->json($users);
    }

    public function task13()
    {
        $users = DB::table('users')->whereBetween('age', [20, 30])->get();
        return response()->json($users);
    }

    public function task14()
    {
        $users = DB::table('users')
            ->where('age', 30)
            ->orWhere('id', '>', 4)
            ->get();
        return response()->json($users);
    }

    public function task15()
    {
        $users = DB::table('users')
            ->where('age', 30)
            ->orWhere('salary', 500)
            ->orWhere('id', '>', 4)
            ->get();
        return response()->json($users);
    }
    public function task16()
    {
        $users = DB::table('users')
            ->where('salary', 500)
            ->orWhereBetween('age', [20, 30])
            ->get();
        return response()->json($users);
    }

    public function task17()
    {
        $users = DB::table('users')
            ->whereBetween('age', [20, 30])
            ->orWhereBetween('salary', [400, 800])
            ->get();
        return response()->json($users);
    }

    public function task18()
    {
        $user = DB::table('users')->where('id', 3)->first();
        return response()->json($user);
    }

    public function task19()
    {
        $user = DB::table('users')->where('id', 3)->first();
        
        if (!$user) {
            return 'Пользователь с ID 3 не найден. Проверьте базу данных.';
        }

        return view('users.task19', ['user' => $user]);
    }

    public function task20()
    {
        $email = DB::table('users')->where('id', 3)->value('email');
        return response()->json(['email' => $email]);
    }
    public function task21()
    {
        $email = DB::table('users')->where('id', 3)->value('email');
        return view('users.task21', ['email' => $email]);
    }

    public function task22()
    {
        $names = DB::table('users')->pluck('name');
        return response()->json($names);
    }

    public function task23()
    {
        $names = DB::table('users')->pluck('name');
        return view('users.task23', ['names' => $names]);
    }

    public function task24()
    {
        $users = DB::table('users')->whereBetween('age', [30, 40])->get();
        return response()->json($users);
    }

    public function task25()
    {
        $users = DB::table('users')->whereNotBetween('age', [30, 40])->get();
        return response()->json($users);
    }

    public function task26()
    {
        $users = DB::table('users')->whereIn('id', [1, 2, 3, 5])->get();
        return response()->json($users);
    }

    public function task27()
    {
        $users = DB::table('users')->whereNotIn('id', [1, 2, 3, 5])->get();
        return response()->json($users);
    }

    
    public function task28()
    {
        $user = DB::table('users')->whereId(3)->first();
        return response()->json($user);
    }


    public function task29()
    {
        $user = DB::table('users')->whereName('john')->first(); 
        return response()->json($user);
    }

    public function task30()
    {
        $user = DB::table('users')->whereEmail('john@mail.com')->first();
        return response()->json($user);
    }

    public function task31()
    {
        $user = DB::table('users')->whereIdAndAge(3, 20)->first();
        return response()->json($user);
    }

    public function task32()
    {
        $user = DB::table('users')->whereIdOrAge(3, 20)->first();
        return response()->json($user);
    }
    
    public function task33()
    {
        $users = DB::table('users')->orderBy('age', 'asc')->get();
        return response()->json($users);
    }

    public function task34()
    {
        $users = DB::table('users')->orderBy('salary', 'desc')->get();
        return response()->json($users);
    }

    public function task35()
    {
        $users = DB::table('users')->oldest('created_at')->get();
        return response()->json($users);
    }

    public function task36()
    {
        $users = DB::table('users')->latest('created_at')->get();
        return response()->json($users);
    }

    public function task37()
    {
        $users = DB::table('users')
            ->where('age', '>', 30)
            ->oldest('created_at')
            ->get();
        return response()->json($users);
    }

    public function task38()
    {
        $users = DB::table('users')->latest('updated_at')->get();
        return response()->json($users);
    }

    public function task39()
    {
        $users = DB::table('users')
            ->where('age', '>', 30)
            ->oldest('updated_at')
            ->get();
        return response()->json($users);
    }


    public function task40()
    {
        $users = DB::table('users')->inRandomOrder()->get();
        return response()->json($users);
    }
    public function task41()
    {
        $user = DB::table('users')->inRandomOrder()->first();
        return response()->json($user);
    }
    public function task42()
    {
        $user = DB::table('users')
            ->whereBetween('age', [20, 30])
            ->inRandomOrder()
            ->first();
        return response()->json($user);
    }
    public function task43()
    {
        $users = DB::table('users')->take(3)->get();
        return response()->json($users);
    }

    public function task44()
    {
        $users = DB::table('users')
            ->where('age', 30)
            ->take(3)
            ->get();
        return response()->json($users);
    }

    public function task45()
    {
        $users = DB::table('users')->skip(4)->take(10)->get();
        return response()->json($users);
    }

    public function task46()
    {
        $users = DB::table('users')
            ->where('age', 30)
            ->skip(2)
            ->take(10)
            ->get();
        return response()->json($users);
    }
        // --- ВСТАВКА (INSERT) ---

    // ЗАДАЧА 47: Вставка одного юзера
    public function task47()
{
    DB::table('users')->insert([
        'name' => 'User Insert 47',
        'email' => 'insert47@test.com',
        'password' => Hash::make('password'), // если поле есть
        'age' => 25,
        'salary' => 50000,
        // Поля из предыдущих миграций:
        'first_name' => 'First47',
        'last_name' => 'Last47',
        'birth_date' => '2000-01-01',
        'phone' => '+79990000047',
        'bio' => 'Bio text 47',
        'avatar' => 'avatar47.jpg',
        // Системные поля
        'email_verified_at' => now(),
        'remember_token' => Str::random(10),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    return '✅ Задача 47: Пользователь успешно вставлен!';
}
   public function task48()
{
    $id = DB::table('users')->insertGetId([
        'name' => 'User Insert 48',
        'email' => 'insert48@test.com',
        'password' => Hash::make('password'),
        'age' => 30,
        'salary' => 60000,
        // Обязательные поля:
        'first_name' => 'First48',
        'last_name' => 'Last48',
        'birth_date' => '1995-05-15',
        'phone' => '+79990000048',
        'bio' => 'Bio text 48',
        'avatar' => 'avatar48.jpg',
        // Системные поля
        'email_verified_at' => now(),
        'remember_token' => Str::random(10),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    return "✅ Задача 48: Пользователь вставлен. Его ID: $id";
}

    public function task49()
{
    $now = now();
    DB::table('users')->insert([
        [
            'name' => 'Bulk User 1', 'email' => 'bulk1@test.com', 'password' => Hash::make('password'),
            'age' => 20, 'salary' => 40000,
            'first_name' => 'Bulk1F', 'last_name' => 'Bulk1L', 'birth_date' => '2003-01-01',
            'phone' => '+79990000101', 'bio' => 'Bio 1', 'avatar' => 'b1.jpg',
            'email_verified_at' => $now, 'remember_token' => Str::random(10),
            'created_at' => $now, 'updated_at' => $now,
        ],
        [
            'name' => 'Bulk User 2', 'email' => 'bulk2@test.com', 'password' => Hash::make('password'),
            'age' => 22, 'salary' => 45000,
            'first_name' => 'Bulk2F', 'last_name' => 'Bulk2L', 'birth_date' => '2001-06-15',
            'phone' => '+79990000102', 'bio' => 'Bio 2', 'avatar' => 'b2.jpg',
            'email_verified_at' => $now, 'remember_token' => Str::random(10),
            'created_at' => $now, 'updated_at' => $now,
        ],
        [
            'name' => 'Bulk User 3', 'email' => 'bulk3@test.com', 'password' => Hash::make('password'),
            'age' => 24, 'salary' => 48000,
            'first_name' => 'Bulk3F', 'last_name' => 'Bulk3L', 'birth_date' => '1999-12-31',
            'phone' => '+79990000103', 'bio' => 'Bio 3', 'avatar' => 'b3.jpg',
            'email_verified_at' => $now, 'remember_token' => Str::random(10),
            'created_at' => $now, 'updated_at' => $now,
        ],
    ]);
    return '✅ Задача 49: 3 пользователя вставлены одним запросом!';
}
    // --- ОБНОВЛЕНИЕ (UPDATE) ---

    // ЗАДАЧА 50: Изменить юзера с id = 5
    public function task50()
    {
        DB::table('users')->where('id', 5)->update([
            'name' => 'Updated Name 5',
            'email' => 'updated5@test.com'
        ]);
        return '✅ Задача 50: Пользователь #5 обновлен!';
    }

    // ЗАДАЧА 51: Всем с age=30 установить salary=500
    public function task51()
    {
        DB::table('users')->where('age', 30)->update(['salary' => 500]);
        return '✅ Задача 51: Зарплата установлена в 500 для всех, кому 30 лет!';
    }

    // --- ИНКРЕМЕНТ/ДЕКРЕМЕНТ ---

    // ЗАДАЧА 52: Увеличить возраст юзера #5 на 1
    public function task52()
    {
        DB::table('users')->where('id', 5)->increment('age');
        return '✅ Задача 52: Возраст пользователя #5 увеличен на 1!';
    }

    // ЗАДАЧА 53: Всем с age=30 увеличить зарплату на 100
    public function task53()
    {
        DB::table('users')->where('age', 30)->increment('salary', 100);
        return '✅ Задача 53: Зарплата +100 для всех, кому 30 лет!';
    }

    // --- УДАЛЕНИЕ (DELETE) ---

    // ЗАДАЧА 54: Удалить юзера с id = 5
    public function task54()
    {
        DB::table('users')->where('id', 5)->delete();
        return '✅ Задача 54: Пользователь #5 удален!';
    }


    public function task55()
    {
        // DB::table('users')->delete();
        
        return 'Задача 55';
    }
      public function task57()
    {
        $users = DB::table('users')
            ->leftJoin('cities', 'users.city_id', '=', 'cities.id')
            ->select('users.*', 'cities.name as city_name')
            ->get();
            
        return response()->json($users);
    }
}