<?php

namespace App\Enums;

use Kongulov\Traits\InteractWithEnum;

enum FundingBasisEnum: string
{
	use InteractWithEnum;

	case EQUITY = 'Equity';
	case GRANT = 'Grant';
	case LOAN = 'Loan';
}