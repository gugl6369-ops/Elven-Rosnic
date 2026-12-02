<?php

namespace App\Services\Plants;

use App\Models\Plant;

class CreateService{
    public function create(array $validate): void{

        $plant = Plant::create([
            'genus_id' => $validate['genus_id'],
            'name' => $validate['name'],
            'image_url' => $validate['image_url'],
            'height' => $validate['height'],
            'description' => $validate['description'],
            'watering_frequency' => $validate['watering_frequency'],
            'temp_max' => $validate['temp_max'],
            'temp_min' => $validate['temp_min'],
            'sunlight' => $validate['sunlight'],
            'collection' => $validate['collection'],
            'preparation' => $validate['preparation'],
            'storage' => $validate['storage'],
            'readiness_check' => $validate['readiness_check'],
            'drying' => $validate['drying'],
        ]);

    }
}
