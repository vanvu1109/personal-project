<?php
namespace App\Services\Interfaces\Auth;

interface RefreshTokenServicesInterface{
    public function create($request);
    public function findTokenValid($token = '');
    public function revokeAllTokenValid($userId = 0);
}