<?php

namespace App\Enums;

use Kongulov\Traits\InteractWithEnum;

enum MapTypeEnum: string
{
	use InteractWithEnum;

    case FARM = 'Farm';
    case NONE = 'None';
    case REEF = 'Reef';
    case BEACH = 'Beach';
    case OTHER = 'Other';
    case FOREST = 'Forest';
    case PASTURE = 'Pasture';
    case MANGROVE = 'Mangrove';
    case RANGELAND = 'Rangeland';

    public static function getColourForMap(string $value): string
    {
        return match ($value) {
            self::FARM->value => '#f8bb86',
            self::REEF->value => '#8888e4',
            self::BEACH->value => '#d4b779',
            self::OTHER->value => '#e3342f',
            self::FOREST->value => '#b55400',
            self::PASTURE->value => '#38c172',
            self::MANGROVE->value => '#ffa500',
            self::RANGELAND->value => '#3a48c1',
            self::NONE->value => '',
        };
    }
}
