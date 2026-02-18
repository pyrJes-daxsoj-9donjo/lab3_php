<?php
// Получаем имя файла из ссылки
$filename = $_GET['file'] ?? '';

// Если имя файла не передано — ошибка
if (empty($filename)) {
    die('Ошибка: файл не указан');
}

// Полный путь к файлу (файлы в папке /files/)
$filepath = __DIR__ . '/files/' . $filename;

// Проверяем, есть ли файл
if (!file_exists($filepath)) {
    die('Ошибка: файл не найден');
}

// Получаем IP и дату
$ip = $_SERVER['REMOTE_ADDR'];
$datetime = date('Y-m-d H:i:s');

// Строка для лога (имя_файла;дата;ip;)
$log_entry = "$filename;$datetime;$ip;" . PHP_EOL;

// Путь к лог-файлу
$logfile = __DIR__ . '/downloads.log';

// Записываем в лог
file_put_contents($logfile, $log_entry, FILE_APPEND | LOCK_EX);

// Отправляем файл на скачивание
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
header('Content-Length: ' . filesize($filepath));
readfile($filepath);
exit;
?>