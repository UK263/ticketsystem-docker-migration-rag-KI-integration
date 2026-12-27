<?php
$host = getenv('MYSQL_HOST') ?: 'mysql';
$user = getenv('MYSQL_USER') ?: 'livezilla';
$pass = getenv('MYSQL_PASSWORD');
$db = getenv('MYSQL_DATABASE') ?: 'livezilla';

if ($pass === false || $pass === '') {
    fwrite(STDERR, "MYSQL_PASSWORD fehlt\n");
    exit(1);
}

mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = @new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    fwrite(STDERR, 'Verbindung fehlgeschlagen: ' . $mysqli->connect_error . "\n");
    exit(1);
}

$result = $mysqli->query('SELECT 1 AS ok');
if (!$result) {
    fwrite(STDERR, 'Query fehlgeschlagen: ' . $mysqli->error . "\n");
    exit(1);
}

$row = $result->fetch_assoc();
if (!isset($row['ok']) || (string) $row['ok'] !== '1') {
    fwrite(STDERR, "Unerwartetes Query-Ergebnis\n");
    exit(1);
}

echo 'PHP ' . PHP_VERSION . ', Server ' . $mysqli->server_info . ", SELECT 1 ok\n";
