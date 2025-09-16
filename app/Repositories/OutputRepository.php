<?php

namespace App\Repositories;

use App\Models\Output;
use App\Models\User;

/**
 * Class OutputRepository.
 */
class OutputRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new Output;
    }

    public function findByUserAndCode(User $user, string $code, array $fields = []): ?Output
    {
        $output = $user->organization
            ->outputs()
            ->where('code', $code);

        if ($fields) {
            $output->select($fields);
        }

        return $output->first();
    }
}
