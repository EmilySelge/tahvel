<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class StatApiController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $response = Http::post('https://andmed.stat.ee/api/v1/et/stat/IA001', [
            'query' => [
                [
                    'code' => 'Kaubagrupp',
                    'selection' => [
                        'filter' => 'item',
                        'values' => [
                            '1', '2', '3', '4', '5', '6', '7',
                            '8', '9', '10', '11', '12', '13'
                        ]
                    ]
                ]
            ],
            'response' => [
                'format' => 'csv'
            ]
        ]);

        dd($this->parseCsv($response->body()));
    }

    protected function parseCsv(string $csv): array
    {
        $lines = explode("\n", trim($csv));
        $header = str_getcsv(array_shift($lines));
        $data = [];

        foreach ($lines as $line) {
            if (empty(trim($line))) continue;
            $row = str_getcsv($line);
            $data[] = array_combine($header, $row);
        }

        return $data;
    }
}