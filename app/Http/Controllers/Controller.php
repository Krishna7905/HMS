<?php
// Controller.php is the base controller file in Laravel. 
// It allows all other controllers to inherit common features like
//  request validation and user authorization using reusable traits.

namespace App\Http\Controllers; // The path of controller

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;    //The core Laravel controller which your controller is built upon

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
