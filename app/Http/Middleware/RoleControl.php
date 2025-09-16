<?php

namespace App\Http\Middleware;

use App\Enums\RoleEnum;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleControl
{
    public function handle(Request $request, Closure $next, string $mode, ...$roles): Response
    {
        $user = Auth::user();

        if (! $user) {
            abort(403);
        }

        $normalizedRoles = $this->normalizeRoles($roles);

        $isInList = in_array($user->role, $normalizedRoles, true);

        if (in_array(strtolower($mode), ['allow', 'only'], true)) {
            if (! $isInList) {
                abort(403);
            }
        } elseif (in_array(strtolower($mode), ['deny', 'except'], true)) {
            if ($isInList) {
                abort(403);
            }
        } else {
            // Default to allow-mode if mode is unrecognized
            if (! $isInList) {
                abort(403);
            }
        }

        return $next($request);
    }

    /**
     * @param array<int, string> $roles
     * @return array<int, RoleEnum>
     */
    private function normalizeRoles(array $roles): array
    {
        $result = [];

        foreach ($roles as $roleString) {
            $roleString = trim((string) $roleString);
            if ($roleString === '') {
                continue;
            }

            // Try match by enum NAME (e.g. COMPLIANCE_ANALYST)
            foreach (RoleEnum::cases() as $case) {
                if (strtoupper($case->name) === strtoupper($roleString)) {
                    $result[] = $case;
                    continue 2;
                }
            }

            // Try match by enum VALUE (e.g. 'Compliance Analyst')
            $byValue = RoleEnum::tryFrom($roleString);
            if ($byValue) {
                $result[] = $byValue;
                continue;
            }

            // Try relaxed value match (case-insensitive)
            foreach (RoleEnum::cases() as $case) {
                if (strtoupper($case->value) === strtoupper($roleString)) {
                    $result[] = $case;
                    continue 2;
                }
            }
        }

        return $result;
    }
} 