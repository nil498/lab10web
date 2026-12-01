
<?php

class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text")
    {
        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type
        ];
    }

    private function e($value)
    {
        return htmlspecialchars(
            (string)$value,
            ENT_QUOTES,
            "UTF-8"
        );
    }

    public function displayForm($values = [])
    {
        echo '<form action="' . $this->e($this->action)
            . '" method="POST">';

        foreach ($this->fields as $field) {

            $name = $this->e($field["name"]);
            $value = $values[$field["name"]] ?? "";

            echo '<label>' . $this->e($field["label"]) . '</label>';

            echo '<input type="' . $this->e($field["type"])
                . '" name="' . $name
                . '" value="' . $this->e($value)
                . '" required>';
        }

        echo '<button type="submit" class="btn">'
            . $this->e($this->submit)
            . '</button>';

        echo '</form>';
    }
}

?>
