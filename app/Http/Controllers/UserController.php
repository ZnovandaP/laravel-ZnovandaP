<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
  public function __construct(private UserService $userService)
  {
    $this->userService = $userService;
  }

  public function loginPage()
  {
    return view('pages.auth.login');
  }

  public function login(Request $request)
  {
    return $this->userService->authenticate($request);
  }

  public function logout(Request $request)
  {
    return $this->userService->logout($request);
  }
}
