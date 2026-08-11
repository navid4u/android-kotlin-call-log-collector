<?php
declare(strict_types=1);
function json_response(array $body,int $status=200): never {http_response_code($status);header('Content-Type: application/json; charset=utf-8');echo json_encode($body,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);exit;}

