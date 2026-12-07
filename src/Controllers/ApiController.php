<?php
class ApiController { public function classes(): void { require_login(); header('Content-Type: application/json; charset=utf-8'); echo json_encode((new CookingClass())->all(true),JSON_UNESCAPED_UNICODE); } }
