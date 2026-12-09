<?php
require_once __DIR__ . '/BaseModel.php';

class AdopterModel extends BaseModel
{
    public function __construct(PDO $db)
    {
        parent::__construct($db, 'adopters', ['full_name', 'email', 'phone']);
    }
}
