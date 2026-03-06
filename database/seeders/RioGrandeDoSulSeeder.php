<?php

namespace Database\Seeders;

use App\Models\Municipality;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class RioGrandeDoSulSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Get all RS municipalities
        $response = Http::get('https://servicodados.ibge.gov.br/api/v1/localidades/estados/43/municipios');

        if (!$response->successful()) {
            return;
        }

        $cities = $response->json();
        $cityIds = collect($cities)->pluck('id')->toArray();

        // 2. Fetch population for all cities from Census 2022
        // We chunk to avoid URL length issues
        $chunks = array_chunk($cityIds, 50); // Smaller chunks for reliability
        $populationMap = [];

        foreach ($chunks as $chunk) {
            $idsString = implode(',', $chunk);
            // URL from the user request
            $popUrl = "https://servicodados.ibge.gov.br/api/v3/agregados/9514/periodos/2022/variaveis/93?localidades=N6[{$idsString}]";
            $popResponse = Http::get($popUrl);

            if ($popResponse->successful()) {
                $data = $popResponse->json();

                // The structure for aggregados is: [ { "resultados": [ { "series": [ { "localidade": { "id": "..." }, "serie": { "2022": "..." } } ] } ] } ]
                if (!empty($data) && isset($data[0]['resultados'][0]['series'])) {
                    foreach ($data[0]['resultados'][0]['series'] as $item) {
                        $id = $item['localidade']['id'];
                        $popValue = $item['serie']['2022'] ?? 0;
                        $populationMap[$id] = (int)$popValue;
                    }
                }
            }
        }

        // 3. Update or Create entries
        foreach ($cities as $city) {
            $id = $city['id'];
            $population = $populationMap[$id] ?? 0;

            Municipality::updateOrCreate(
            ['ibge_id' => $id],
            [
                'name' => $city['nome'],
                'population' => $population,
                'cep_count' => rand(100, 5000)
            ]
            );
        }
    }
}
