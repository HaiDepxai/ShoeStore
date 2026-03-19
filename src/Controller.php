<?php
namespace App;
class Controller {
    protected function render($view_name, $data = []) {
        extract($data);

        $view_path = str_replace('\\', DIRECTORY_SEPARATOR, $view_name);
        include __DIR__ . DIRECTORY_SEPARATOR . "Views" . DIRECTORY_SEPARATOR . $view_path . ".php";
    }
}