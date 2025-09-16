<?php
namespace App\Http\Enums;

interface RentStatusEnum
{
    public const RENT = 1000;
    public const OVERDUE = 2000;
    public const FINISHED = 3000;

    public const LABEL = [
        self::RENT => "Rent",
        self::OVERDUE => "Overdue",
        self::FINISHED => "Finished",
    ];
}
