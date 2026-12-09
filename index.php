<?php
// Route each request to the appropriate model and ViewModel.
include 'database.php';
include 'Models/SpeciesModel.php';
include 'Models/AnimalModel.php';
include 'Models/AdopterModel.php';
include 'Models/AdoptionModel.php';
include 'ViewModels/CrudViewModel.php';

try {
    $db = (new Database())->connect();
} catch (PDOException $exception) {
    http_response_code(500);
    exit('Database connection failed. Check project/config/database.php and import the SQL file.');
}

$entity = (string)($_GET['entity'] ?? '');
$action = (string)($_GET['action'] ?? 'list');
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;

$speciesModel = new SpeciesModel($db);
$animalModel = new AnimalModel($db);
$adopterModel = new AdopterModel($db);

$configurations = [
    'species' => [
        'model' => $speciesModel,
        'label' => 'Species',
        'columns' => ['name', 'description'],
        'fields' => [
            'name' => ['label' => 'Name'],
            'description' => ['label' => 'Description'],
        ],
    ],
    'animals' => [
        'model' => new AnimalModel($db),
        'label' => 'Animals',
        'columns' => ['name', 'species_id', 'age_years', 'status', 'description'],
        'fields' => [
            'name' => ['label' => 'Name'],
            'species_id' => ['label' => 'Species ID'],
            'age_years' => ['label' => 'Age (years)', 'type' => 'number', 'default' => '0'],
            'status' => [
                'label' => 'Status',
                'type' => 'select',
                'default' => 'Available',
                'options' => ['Available' => 'Available', 'On Hold' => 'On Hold', 'Adopted' => 'Adopted']
            ],
            'description' => ['label' => 'Description'],
        ],
    ],
    'adopters' => [
        'model' => new AdopterModel($db),
        'label' => 'Adopters',
        'columns' => ['full_name', 'email', 'phone'],
        'fields' => [
            'full_name' => ['label' => 'Full name'],
            'email' => ['label' => 'Email', 'type' => 'email'],
            'phone' => ['label' => 'Phone'],
        ],
    ],
    'adoptions' => [
        'model' => new AdoptionModel($db),
        'label' => 'Adoptions',
        'columns' => ['animal_id', 'adopter_id', 'adoption_date', 'notes'],
        'fields' => [
            'animal_id' => ['label' => 'Animal ID', 'type' => 'number'],
            'adopter_id' => ['label' => 'Adopter ID', 'type' => 'number'],
            'adoption_date' => ['label' => 'Adoption date', 'type' => 'date'],
            'notes' => ['label' => 'Notes'],
        ],
    ],
];

if ($entity === '') {
    $home = file_get_contents(__DIR__ . '/Views/home.html');
    echo str_replace(
        ['{{TITLE}}', '{{CONTENT}}'],
        ['Home', $home],
        file_get_contents(__DIR__ . '/Views/layout.html')
    );
    exit;
}

if (!isset($configurations[$entity])) {
    http_response_code(404);
    exit('Unknown section.');
}

$config = $configurations[$entity];
$viewModel = new CrudViewModel(
    $config['model'],
    $entity,
    $config['label'],
    $config['fields'],
    $config['columns']
);

try {
    echo $viewModel->handle($action, $id);
} catch (Throwable $exception) {
    http_response_code(500);
    echo 'An unexpected error occurred. Check the database values and application configuration.';
}
