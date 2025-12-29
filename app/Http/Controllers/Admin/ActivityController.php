<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{

    public static function index()
    {
        return view('admin.home', [
            'activities' => Activity::with('user') //with('user') se utiliza para cargar la relación con el modelo User
                ->latest() //latest() ordena por fecha de creación descendente
                ->paginate(20), //latest() ordena por fecha de creación descendente
        ]);
    }
}
?>