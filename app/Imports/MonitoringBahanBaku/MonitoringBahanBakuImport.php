<?php

namespace App\Imports\MonitoringBahanBaku;

use App\Models\BahanBaku;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use DB;

class MonitoringBahanBakuImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure, SkipsOnError
{
    use Importable, SkipsFailures, SkipsErrors;

    /**
    * @param Collection $collection
    */
    public function model(array $MonitoringBahanBaku)
    {
        $bahanBaku = BahanBaku::find($MonitoringBahanBaku['no']);

        $errors = [];
        if (empty($bahanBaku)) {
            $errors[] = $MonitoringBahanBaku;
        } else {
            $takaranSesudah = 0;
            if ($MonitoringBahanBaku['takaran_sesudah'] == "") {
                $takaranSesudah = $MonitoringBahanBaku['takaran_sebelum'];
            } else {
                $takaranSesudah = $MonitoringBahanBaku['takaran_sesudah'];
            }

            DB::transaction(function () use ($bahanBaku, $takaranSesudah) {
                $bahanBaku->update([
                    'takaran' => $takaranSesudah
                ]);
            });
        }
    }

    public function rules(): array
    {
        return [
            'takaran_sesudah' => 'nullable|numeric',
        ];
    }

    /**
     * @return array
     */
    public function customValidationAttributes()
    {
        return ['takaran_sesudah' => 'takaran sesudah'];
    }
}
