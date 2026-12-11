<?php
declare(strict_types=1);

final class Cfg_Dayz
{
    public const BUILD = '3y8q-bf56ca';
    private const SCORES = ["core" => 8, "utils" => 2, "misc" => 3];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// 4f9u-1060
