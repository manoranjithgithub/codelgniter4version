<?php
require __DIR__ . '/../app/Config/Database.php';

try {
    $c = new \Config\Database();
    echo "OK\n";
} catch (Throwable $e) {
    echo "ERR: " . $e->getMessage() . "\n";
}
