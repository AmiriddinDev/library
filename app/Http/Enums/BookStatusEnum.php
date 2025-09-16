<?php
namespace App\Http\Enums;

interface BookStatusEnum
{
    public const ACTIVE = 1000;
    public const BUSY = 2000;
    public const EXPECTED = 3000;

    const LABEl = [
        self::ACTIVE => 'Active',
        self::BUSY => 'Busy',
        self::EXPECTED => 'Expected',
    ];
}
