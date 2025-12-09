<?php
namespace App\Services\Interfaces\Auth;

interface AuthServicesInterface {
    public function login($request);
    public function getMe();
    public function logout();
    public function refresh($request);
}
