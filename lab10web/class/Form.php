<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $options : pasangan value => label (select, radio, checkbox)
     * $attrs   : required, placeholder, maxlength, default
     */
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox",
                    "password", "date", "email", "number"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "attrs" => $attrs
        ];
    }

    public function setValues(array $values) { $this->values = $values; }
    public function setErrors(array $errors) { $this->errors = $errors; }

    /* ---------- CSRF ---------- */
    public static function csrfToken()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        if (empty($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf_token"];
    }

    public static function verifyCsrf()
    {
        $token = $_POST["csrf_token"] ?? "";
        return is_string($token) && hash_equals(self::csrfToken(), $token);
    }

    /* ---------- Helper internal ---------- */
    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function valueOf($field)
    {
        if (array_key_exists($field["name"], $this->values)) {
            return $this->values[$field["name"]];
        }
        return $field["attrs"]["default"] ?? "";
    }

    private function attrString($field)
    {
        $out = "";
        if (!empty($field["attrs"]["required"])) $out .= " required";
        foreach (["placeholder", "maxlength"] as $a) {
            if (isset($field["attrs"][$a])) {
                $out .= " " . $a . '="' . $this->e($field["attrs"][$a]) . '"';
            }
        }
        return $out;
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST" class="form">';
        echo '<input type="hidden" name="csrf_token" value="' . $this->e(self::csrfToken()) . '">';
        echo '<table class="form-table">';

        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $value = $this->valueOf($field);
            $req   = !empty($field["attrs"]["required"]);
            $label = $this->e($field["label"]) . ($req ? ' <span class="req">*</span>' : '');

            echo '<tr><td><label>' . $label . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="5"' . $this->attrString($field) . '>'
                        . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $this->attrString($field) . '>';
                    foreach ($field["options"] as $v => $lbl) {
                        $sel = ((string)$v === (string)$value) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($lbl) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $lbl) {
                        $chk = ((string)$v === (string)$value) ? " checked" : "";
                        echo '<label class="inline"><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk
                            . ($req ? " required" : "") . '> ' . $this->e($lbl) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $checked = array_map("strval", (array)$value);
                    foreach ($field["options"] as $v => $lbl) {
                        $chk = in_array((string)$v, $checked, true) ? " checked" : "";
                        echo '<label class="inline"><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($lbl) . '</label> ';
                    }
                    break;

                case "password":
                    // Password tidak pernah diisi ulang demi keamanan.
                    echo '<input type="password" name="' . $name . '"' . $this->attrString($field) . '>';
                    break;

                default: // text, date, email, number
                    echo '<input type="' . $field["type"] . '" name="' . $name
                        . '" value="' . $this->e($value) . '"' . $this->attrString($field) . '>';
            }

            if (!empty($this->errors[$field["name"]])) {
                echo '<div class="error">' . $this->e($this->errors[$field["name"]]) . '</div>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
