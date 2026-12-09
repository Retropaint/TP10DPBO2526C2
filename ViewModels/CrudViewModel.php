<?php
require_once __DIR__ . '/BaseViewModel.php';

// Handle list, form, create, update, and delete operations for one entity.
class CrudViewModel extends BaseViewModel
{
    private BaseModel $model;
    private string $entity;
    private string $label;
    private array $fields;
    private array $columns;

    public function __construct(BaseModel $model, string $entity, string $label, array $fields, array $columns)
    {
        $this->model = $model;
        $this->entity = $entity;
        $this->label = $label;
        $this->fields = $fields;
        $this->columns = $columns;
    }

    public function handle(string $action, int $id): string
    {
        if ($action === 'delete' && $id > 0) {
            try {
                $this->model->delete($id);
                return $this->renderLayout('<p class="success">Record deleted.</p><p><a href="?entity=' .
                    $this->escape($this->entity) . '">Back to list</a></p>', 'Delete ' . $this->label);
            } catch (PDOException $exception) {
                return $this->renderLayout('<p class="error">This record is referenced by another record and cannot be deleted.</p>
                    <p><a href="?entity=' . $this->escape($this->entity) . '">Back to list</a></p>', 'Delete ' . $this->label);
            }
        }

        if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [];
            foreach ($this->columns as $column) {
                $data[$column] = trim((string)($_POST[$column] ?? ''));
            }

            $errors = $this->validate($data);
            if (!$errors) {
                try {
                    if ($id > 0) {
                        $this->model->update($id, $data);
                    } else {
                        $this->model->create($data);
                    }
                    header('Location: ?entity=' . urlencode($this->entity));
                    exit;
                } catch (PDOException $exception) {
                    $errors[] = 'The record could not be saved. Check unique values and related record IDs.';
                }
            }

            return $this->form($id, $data, $errors);
        }

        if ($action === 'form') {
            return $this->form($id);
        }

        return $this->listing();
    }

    private function validate(array $data): array
    {
        $errors = [];
        foreach ($this->columns as $column) {
            if ($data[$column] === '') {
                $errors[] = ucfirst(str_replace('_', ' ', $column)) . ' is required.';
            }
        }

        if (isset($data['age_years']) && (!ctype_digit($data['age_years']) || (int)$data['age_years'] < 0)) {
            $errors[] = 'Age must be a non-negative whole number.';
        }

        if (isset($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }

        if (isset($data['adoption_date']) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['adoption_date'])) {
            $errors[] = 'Enter a valid date.';
        }

        return $errors;
    }

    private function listing(): string
    {
        $rows = '';
        foreach ($this->model->all() as $record) {
            $cells = '<td>' . $this->escape($record['id']) . '</td>';
            foreach ($this->columns as $column) {
                $cells .= '<td>' . $this->escape($record[$column] ?? '') . '</td>';
            }
            $id = (int)$record['id'];
            $cells .= '<td class="actions"><a href="?entity=' . $this->escape($this->entity) .
                '&action=form&id=' . $id . '">Edit</a> <a class="delete" href="?entity=' .
                $this->escape($this->entity) . '&action=delete&id=' . $id .
                '" onclick="return confirm(\'Delete this record?\')">Delete</a></td>';
            $rows .= '<tr>' . $cells . '</tr>';
        }

        $headers = '<th>ID</th>';
        foreach ($this->columns as $column) {
            $headers .= '<th>' . $this->escape(ucwords(str_replace('_', ' ', $column))) . '</th>';
        }
        $headers .= '<th>Actions</th>';

        $content = $this->renderTemplate(__DIR__ . '/../Views/list.html', [
            'ENTITY_LABEL' => $this->escape($this->label),
            'ENTITY' => $this->escape($this->entity),
            'HEADERS' => $headers,
            'ROWS' => $rows ?: '<tr><td colspan="' . (count($this->columns) + 2) . '">No records found.</td></tr>',
        ]);

        return $this->renderLayout($content, $this->label);
    }

    private function form(int $id, array $data = [], array $errors = []): string
    {
        $record = $id > 0 ? ($this->model->find($id) ?? []) : [];
        $data = array_merge($record, $data);
        $inputs = '';

        foreach ($this->fields as $column => $definition) {
            $value = $data[$column] ?? ($definition['default'] ?? '');
            $label = $this->escape($definition['label']);
            $escapedValue = $this->escape($value);
            $type = $definition['type'] ?? 'text';

            $inputs .= '<label>' . $label;
            if ($type === 'select') {
                $inputs .= '<select name="' . $this->escape($column) . '" required>';
                foreach ($definition['options'] as $optionValue => $optionLabel) {
                    $selected = ((string)$value === (string)$optionValue) ? ' selected' : '';
                    $inputs .= '<option value="' . $this->escape($optionValue) . '"' . $selected . '>' .
                        $this->escape($optionLabel) . '</option>';
                }
                $inputs .= '</select>';
            } else {
                $inputs .= '<input type="' . $this->escape($type) . '" name="' . $this->escape($column) .
                    '" value="' . $escapedValue . '" required>';
            }
            $inputs .= '</label>';
        }

        $errorHtml = '';
        foreach ($errors as $error) {
            $errorHtml .= '<p class="error">' . $this->escape($error) . '</p>';
        }

        $content = $this->renderTemplate(__DIR__ . '/../Views/form.html', [
            'ENTITY_LABEL' => $this->escape($this->label),
            'ENTITY' => $this->escape($this->entity),
            'ID' => (string)$id,
            'FORM_FIELDS' => $inputs,
            'ERRORS' => $errorHtml,
            'FORM_TITLE' => $id > 0 ? 'Edit ' . $this->escape($this->label) : 'Add ' . $this->escape($this->label),
        ]);

        return $this->renderLayout($content, $this->label);
    }
}
