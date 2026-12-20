<?php
declare(strict_types=1);

class Validation
{
    public static function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    
    public static function isValidPassword(string $password, int $minLength = 8): bool
    {
        return strlen($password) >= $minLength
            && preg_match('/[A-Z]/', $password) === 1
            && preg_match('/[a-z]/', $password) === 1
            && preg_match('/\d/', $password) === 1
            && preg_match('/[^A-Za-z0-9]/', $password) === 1;
    }


    public static function isValidName(string $name): bool
    {
        return preg_match("/^[\p{L}][\p{L} '\-]{1,49}$/u", trim($name)) === 1;
    }

    
    public static function isValidPhone(string $phone): bool
    {
        return preg_match('/^\+?\d{7,15}$/', $phone) === 1;
    }

    public static function isValidUrl(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    public static function isValidAge(int $age): bool
    {
        return $age >= 0 && $age <= 120;
    }
}
