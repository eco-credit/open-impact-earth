<?php

namespace App\Services;

use App\Enums\RoleEnum;
use App\Repositories\UserRepository;

class UserService
{
    public function __construct(protected UserRepository $userRepository) {}

    public function createMultipleUsers($data)
    {
        $userGroups = [];

        foreach ($data as $user) {
            $userGroups[$user['selected_group']][] = $user;
        }

        $users = [];

        $updateUsers = [];

        foreach ($userGroups as $key => &$group) {
            $output = auth()->user()->organization
                ->outputs()
                ->where('code', $key)
                ->select('id')
                ->first();

            if (! $output) {
                continue;
            }

            foreach ($group as &$user) {
                $user['output_id'] = $output->id;

                if (! isset($user['selected_cbt'])) {
                    if (! isset($user['﻿selected_cbt'])) {
                        continue;
                    }
                    $user['selected_cbt'] = $user['﻿selected_cbt'];
                }

                $fieldOfficer = auth()->user()->organization
                    ->users()
                    ->where('role', RoleEnum::FIELD_OFFICER)
                    ->where('code', $user['selected_cbt'])
                    ->select('id')
                    ->first();

                if (! $fieldOfficer) {
                    continue;
                }

                if ($user['member_action'] == 'register') {
                    $user['last_name'] = $user['second_name'];
                }

                $user['role'] = RoleEnum::LAND_MANAGER;

                $user['organization_id'] = auth()->user()->organization->id;
                $user['field_officer_id'] = $fieldOfficer->id;
                $user['unique_identifier'] = $user['unique'] ?? '';

                if ($user['member_action'] == 'register') {
                    $user['last_name'] = $user['second_name'];
                    $code = trim($user['first_name']).'_'.trim($user['last_name']);
                    $user['code'] = strtolower(str_replace(' ', '_', $code));
                }

                // Validate Data!

                if ($user['member_action'] == 'register') {
                    $user = $this->parseData($user);
                    $users[] = $user;
                } else {
                    $user = $this->parseUpdateData($user);
                    $updateUsers[] = $user;
                }
            }
        }

        $this->userRepository->updateMultiple($updateUsers);

        $this->userRepository->saveMultiple($users);

    }

    /**
     * @return string[]
     */
    private function parseData(array $data): array
    {
        $userCols = [
            'last_name' => '',
            'first_name' => '',
            'gender' => '',
            'dob' => '',
            'livelihood' => '',
            'position' => '',
            'role' => '',
            'output_id' => '',
            'field_officer_id' => '',
            'unique_identifier' => '',
            'code' => '',
            'email' => '',
            'telephone_number' => '',
            'organization_id' => '',
            'location' => '',
            'slug' => '',
        ];

        foreach ($userCols as $key => $piece) {
            if ($key === 'slug') {
                $slug = str_replace(' ', '-', strtolower($userCols['first_name'].' '.$userCols['last_name']));
                $userCols[$key] = $slug;

                continue;
            }
            $userCols[$key] = $data[$key] ?? '';
        }

        return $userCols;
    }

    private function parseUpdateData($data)
    {
        $user = [];

        if (isset($data['edit_first_name'])) {
            $user['first_name'] = $data['edit_first_name'];
        }

        if (isset($data['edit_second_name'])) {
            $user['last_name'] = $data['edit_second_name'];
        }

        if (isset($data['edit_third_name'])) {
            $user['third_name'] = $data['edit_third_name'];
        }

        if (isset($data['edit_id_type'])) {
            $user['id_type'] = $data['edit_id_type'];
        }

        if (isset($data['edit_unique'])) {
            $user['unique_identifier'] = $data['edit_unique'];
        }

        if (isset($data['edit_gender'])) {
            $user['gender'] = $data['edit_gender'];
        }

        if (isset($data['edit_dob'])) {
            $user['dob'] = $data['edit_dob'];
        }

        if (isset($data['edit_livelihood'])) {
            $user['livelihood'] = $data['edit_livelihood'];
        }

        if (isset($data['edit_email'])) {
            $user['email'] = $data['edit_email'];
        }

        if (isset($data['edit_telephone_number'])) {
            $user['telephone_number'] = $data['edit_telephone_number'];
        }

        if (isset($data['edit_member_savings_balance'])) {
            $user['member_savings_balance'] = $data['edit_member_savings_balance'];
        }

        if (isset($data['edit_member_credit_balance'])) {
            $user['member_credit_balance'] = $data['edit_member_credit_balance'];
        }

        $user['group_member_name_ver'] = $data['group_member_name_ver'];

        return $user;
    }
}
