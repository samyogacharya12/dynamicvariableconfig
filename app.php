<?php
// read JSON file as string
$json = file_get_contents("config.json");

// get environment variables (or use defaults if not set)
$apiUrl = getenv("API_URL") ?: "http://localhost:3000";
$dbPassword = getenv("DB_PASSWORD") ?: "defaultPass";

// replace placeholders in JSON (escape $ properly)
$json = str_replace(
    ["\${API_URL}", "\${DB_PASSWORD}"],
    [$apiUrl, $dbPassword],
    $json
);

// decode JSON into array
$config = json_decode($json, true);

// use config
echo "API URL: " . $config['apiUrl'] . PHP_EOL;
echo "DB Password: " . $config['dbPassword'] . PHP_EOL;
