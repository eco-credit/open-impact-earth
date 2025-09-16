<?php

namespace App\Enums;

use Kongulov\Traits\InteractWithEnum;

enum MilestoneFileTypeEnum: string
{
	use InteractWithEnum;

	case SMARTPHONE = 'Smartphone';
	case DRONE = 'Drone';
	case SATELLITE = 'Satellite';
}