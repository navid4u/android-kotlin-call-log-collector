<?php
declare(strict_types=1);
const CALLSYNC_VERSION = '1.0.0';
const CALLSYNC_CONFIG = '/etc/callsync/config.ini';
function config(): array {
 static $c; if($c!==null)return $c;
 $c=parse_ini_file(getenv('CALLSYNC_CONFIG')?:CALLSYNC_CONFIG,true,INI_SCANNER_TYPED);
 if($c===false)throw new RuntimeException('Server configuration unavailable'); return $c;
}
function request_id(): string { static $id; return $id??=bin2hex(random_bytes(8)); }
header('X-Request-ID: '.request_id());
require_once __DIR__.'/db.php'; require_once __DIR__.'/phone_normalizer.php';

