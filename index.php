```php
<?php
/*
=========================================================
DATALOGGER6 REMOTE SERVER
File: index.php

Purpose:
1. Remove the root URL 403 Forbidden error.
2. Provide a simple server home page.
3. Provide links to existing PHP endpoints.
4. Do not modify database or sensor receiving programs.
=========================================================
*/

date_default_timezone_set("Asia/Kolkata");

$serverName = "DATALOGGER6 REMOTE SERVER";
$serverTime = date("d-m-Y H:i:s");

$links = [
    [
        "name" => "Server Status",
        "file" => "status.php",
        "description" => "Check server and database status"
    ],
    [
        "name" => "Receive Sensor Data",
        "file" => "receive_sensor.php",
        "description" => "Sensor data receiving endpoint"
    ],
    [
        "name" => "Save CSV Data",
        "file" => "save3_csv.php",
        "description" => "CSV data saving endpoint"
    ],
    [
        "name" => "Sync LittleFS",
        "file" => "sync_littlefs.php",
        "description" => "LittleFS synchronisation endpoint"
    ],
    [
        "name" => "Sync SD Card",
        "file" => "sync_sdcard.php",
        "description" => "SD card synchronisation endpoint"
    ]
];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>DATALOGGER6 REMOTE SERVER</title>

<style>

body {
    font-family: Arial, sans-serif;
    background: #eef2f7;
    margin: 0;
    padding: 20px;
    color: #263238;
}

.container {
    max-width: 850px;
    margin: 35px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.10);
}

h1 {
    text-align: center;
    color: #174a78;
    margin-bottom: 8px;
}

.subtitle {
    text-align: center;
    color: #607080;
    margin-bottom: 25px;
}

.status {
    background: #e4f7e9;
    color: #18743a;
    padding: 14px;
    border-radius: 7px;
    text-align: center;
    font-weight: bold;
    margin-bottom: 25px;
}

.info {
    background: #f4f7fa;
    padding: 15px;
    border-radius: 7px;
    margin-bottom: 20px;
    line-height: 1.8;
}

h2 {
    color: #174a78;
    font-size: 20px;
}

.link-box {
    display: block;
    text-decoration: none;
    background: #f5f8fc;
    border: 1px solid #dce5ee;
    padding: 15px;
    margin: 12px 0;
    border-radius: 7px;
    color: #174a78;
}

.link-box:hover {
    background: #e6f0fa;
}

.link-box strong {
    font-size: 16px;
}

.link-box small {
    display: block;
    color: #607080;
    margin-top: 5px;
}

.footer {
    text-align: center;
    margin-top: 30px;
    color: #778899;
    font-size: 13px;
}

</style>

</head>

<body>

<div class="container">

<h1>DATALOGGER6</h1>

<div class="subtitle">
REMOTE DATA LOGGER MONITORING SERVER
</div>

<div class="status">
SERVER HOME PAGE IS RUNNING
</div>

<div class="info">

<strong>Server:</strong>
<?php echo htmlspecialchars($serverName); ?>

<br>

<strong>Date and Time:</strong>
<?php echo htmlspecialchars($serverTime); ?>

<br>

<strong>PHP Version:</strong>
<?php echo htmlspecialchars(PHP_VERSION); ?>

</div>

<h2>Available Server Services</h2>

<?php foreach ($links as $link): ?>

<a class="link-box"
   href="<?php echo htmlspecialchars($link['file']); ?>">

<strong>
<?php echo htmlspecialchars($link['name']); ?>
</strong>

<small>
<?php echo htmlspecialchars($link['description']); ?>
</small>

</a>

<?php endforeach; ?>

<div class="footer">

DATALOGGER6 REMOTE SERVER
<br>
Powered by PHP and Apache

</div>

</div>

</body>
</html>
```