<?php


namespace App;

class Auth
{
    public function authenticate($username, $password)
    {
        if ($username === "votre nom" && $password === "MDW21") {
            return true;
        }
        return false;
    }
}