#!/usr/bin/env php
<?php

/**
 * Start the Laravel development server
 */

$host = '127.0.0.1';
$port = 8000;

echo "Laravel development server started at http://$host:$port\n";
echo "Press Ctrl+C to stop the server\n";

$command = "php -S $host:$port -t public server.php";

passthru($command);
