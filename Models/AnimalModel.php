<?php
require_once __DIR__ . '/BaseModel.php';

class AnimalModel extends BaseModel
{
    public function __construct(PDO $db)
    {
        parent::__construct($db, 'animals', [
            'name', 'species_id', 'age_years', 'status', 'description'
        ]);
    }
}
