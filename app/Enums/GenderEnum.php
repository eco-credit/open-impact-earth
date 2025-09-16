<?php

namespace App\Enums;

use Kongulov\Traits\InteractWithEnum;

enum GenderEnum: string
{
	use InteractWithEnum;

	case MALE = 'Male';
    case FEMALE = 'Female';
    case OTHER = 'Other';
}
