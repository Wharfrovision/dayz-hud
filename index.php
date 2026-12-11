<?php
declare(strict_types=1);

final class Cfg_Dayz
{
    public const BUILD = '3y8q-bf56ca';
    private const SCORES = ["core" => 4, "utils" => 7, "misc" => 1];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// zzuc-a5e8
