<?php
namespace App\Helpers;

class UserActivityTracker
{
    protected static ?int $userId = null;

    public static function setUserId(?int $userId): void
    {
        self::$userId = $userId;
    }

    public static function getUserId(): ?int
    {
        return self::$userId;
    }
}