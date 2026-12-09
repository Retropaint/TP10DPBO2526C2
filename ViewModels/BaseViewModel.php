<?php
// Render pure HTML templates by replacing named placeholders with escaped values.
class BaseViewModel
{
    protected function escape(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    protected function renderTemplate(string $file, array $values = []): string
    {
        $html = file_get_contents($file);

        foreach ($values as $key => $value) {
            $html = str_replace('{{' . $key . '}}', (string)$value, $html);
        }

        return preg_replace('/\{\{[A-Z0-9_]+\}\}/', '', $html);
    }

    protected function renderLayout(string $content, string $title): string
    {
        return $this->renderTemplate(
            __DIR__ . '/../Views/layout.html',
            ['TITLE' => $this->escape($title), 'CONTENT' => $content]
        );
    }
}
