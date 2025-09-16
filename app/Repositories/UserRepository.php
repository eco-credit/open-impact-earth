<?php

namespace App\Repositories;

use App\Models\Output;
use App\Models\User;

class UserRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new User;
    }

    public function findByProjectAndCode(Output $project, string $code, array $fields = [])
    {
        $landManager = $project->landManagers()
            ->where('code', $code);

        if ($fields) {
            $landManager->select($fields);
        }

        return $landManager->first();
    }

    public function updateMultiple(array $updateUsers)
    {
        foreach ($updateUsers as $updateUser) {
            $user = auth()->user()->organisation->landManagers()->where('code', $updateUser['group_member_name_ver'])->first();

            if (! $user) {
                continue;
            }

            $code = trim($updateUser['first_name'] ?? $user->first_name).'_'.trim($updateUser['last_name'] ?? $user->last_name);
            $user['code'] = strtolower(str_replace(' ', '_', $code));

            if ($user) {
                $user->update($updateUser);
            }
        }
    }
}
