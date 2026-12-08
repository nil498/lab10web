<?php
class Form
{
    private $fields = [];

    public function addField($name, $label, $type = "text")
    {
        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type
        ];
    }

    public function displayForm()
    {
        echo '<form method="POST">';

        foreach ($this->fields as $field) {
            echo '<p>';
            echo '<label>' . htmlspecialchars($field["label"]) . '</label><br>';
            echo '<input type="' . htmlspecialchars($field["type"]) .
                 '" name="' . htmlspecialchars($field["name"]) . '">';
            echo '</p>';
        }

        echo '<button type="submit">Simpan</button>';
        echo '</form>';
    }
}