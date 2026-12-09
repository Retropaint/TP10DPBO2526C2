<?php
require_once __DIR__ . '/BaseModel.php';

class SpeciesModel extends BaseModel
{
    public function __construct(PDO $db)
    {
        parent::__construct($db, 'species', ['name', 'description']);
    }
}
