<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{public function index()
    {


$name = '山田太郎';
$age = 25; 
$hobbies = ['プログラミング', '読書', '旅行']; 

    // 2. profile.blade.php を呼び出し、データを渡す
return view('profile', [
'name' => $name,
'age' => $age,
'hobbies' => $hobbies]);

} //
}
