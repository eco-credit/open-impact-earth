<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UserRepository.
 */
class BaseRepository
{
    protected Model $model;

    public function saveMultiple(array $data, bool $timestamps = true)
    {
        if ($timestamps) {
            $this->addTimeStamps($data);
        }

        $this->model::insert($data);
    }

    /**
     * @return void
     */
    private function addTimeStamps(&$data)
    {
        foreach ($data as &$piece) {
            $piece['created_at'] = date('Y-m-d H:i:s');
            $piece['updated_at'] = date('Y-m-d H:i:s');
        }
    }
}
