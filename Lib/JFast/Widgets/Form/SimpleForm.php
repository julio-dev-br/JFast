<?php

namespace JFast\Widgets\Form;

class SimpleForm
{
    private $name, $action, $fields, $title;

    public function __construct($name)
    {
        $this->name = $name;
        $this->fields = [];
        $this->title = '';
    }

    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function addField($label, $name, $type, $value, $class = '')
    {
        $this->fields[] = [
            'label' => $label,
            'name'  => $name,
            'type'  => $type,
            'value' => $value,
            'class' => $class
        ];
    }

    public function setAction($action)
    {
        $this->action = $action;
    }

    public function show()
    {
        echo "<div class='card card-primary card-outline mb-4' style='margin:40px;'>\n";
        echo "<div class='card-header'><div class='card-title'>{$this->title}</div></div>\n";
        echo "<form method='POST' action='{$this->action}'>";
        echo "<div class='card-body'>\n";
        if ($this->fields) {
            foreach ($this->fields as $field) {
                echo "<div class='mb-3'>\n";
                echo "<label class='form-label'>{$field['label']}</label>\n";
                echo "<input type='{$field['type']}' name='{$field['name']}' value='{$field['value']}' class='{$field['class']}'>\n";
                echo "<div>\n <br />";
            }
        }
        echo "<div>\n";

        echo "<div class='card-footer'>\n";
        echo "<button type='submit' class='btn btn-primary'>Enviar</button>\n";
        echo "</div>\n";

        echo "</form>\n";
        echo "<div>\n";
    }
}
