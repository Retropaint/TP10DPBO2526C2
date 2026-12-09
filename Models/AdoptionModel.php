<?php
require_once __DIR__ . '/BaseModel.php';

class AdoptionModel extends BaseModel
{
    public function __construct(PDO $db)
    {
        parent::__construct($db, 'adoptions', [
            'animal_id', 'adopter_id', 'adoption_date', 'notes'
        ]);
    }
}
