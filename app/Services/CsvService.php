<?php

namespace App\Services;

use Exception;

class CsvService
{
    /**
     * @throws Exception
     */
    public function csvFromPath($path): array
    {
        return $this->toArray($path);
    }

    public function toArray($path): array
    {
        $data = array_map('str_getcsv', file($path));

        $data = $this->formatData($data);

        return $this->parseEmptyValues($data);
    }

    private function formatData(array $importData): array
    {
        $returnData = [];

        if (! isset($importData[0]) || ! isset($importData[1])) {
            return [];
        }

        $heading = $importData[0];

        unset($importData[0]);

        $arrayKey = $this->getKey($importData[1]);

        foreach ($importData as $data) {
            if (! isset($data[$arrayKey])) {
                continue;
            }

            if (! isset($returnData[$data[$arrayKey]])) {
                $returnData[$data[$arrayKey]] = [];
            }

            $formattedData = [];
            foreach ($data as $key => $piece) {
                if ($heading[$key] == 'group_member_name') {
                    $piece = str_replace(' ', '_', $piece);
                }

                $formattedData[$heading[$key]] = $piece;
            }

            $returnData[$data[$arrayKey]][] = array_filter($formattedData);
        }

        return $returnData;
    }

    private function getKey($data)
    {
        foreach ($data as $key => $value) {
            if ($value == 'register_member'
                || $value == 'resource_map'
                || $value == 'transaction_record'
                || $value == 'verify_action'
                || $value == 'fund_set_up'
            ) {
                return $key;
            }
        }
    }

    private function parseEmptyValues(array $data): array
    {
        foreach ($data as &$datum) {
            foreach ($datum as &$row) {
                $row = array_filter($row, function ($value) {
                    return $value !== 'n/a';
                });
            }
        }

        unset($datum, $row);

        return $data;
    }
}
