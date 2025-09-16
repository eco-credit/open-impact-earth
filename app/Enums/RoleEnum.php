<?php

namespace App\Enums;

use Kongulov\Traits\InteractWithEnum;

enum RoleEnum: string
{
	use InteractWithEnum;

	case ADMIN = 'Admin';
    case COMPLIANCE_ANALYST = 'Compliance Analyst';
    case CLIENT_OWNER = 'Client Owner';
    case EXTERNAL_USER = 'External User';
    case FIELD_OFFICER = 'Field Officer';
    case LAND_MANAGER = 'Land Manager';
    case PROJECT_MANAGER = 'Project Manager';
    case THIRD_PARTY = 'Third Party';

    static public function systemUserRoles(): array
    {
        return [
            self::FIELD_OFFICER->value,
            self::PROJECT_MANAGER->value,
        ];
    }
}
