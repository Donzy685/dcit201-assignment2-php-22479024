<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!preg_match('/^[A-Za-z0-9_-]+$/D', $basename)) {
        throw new InvalidArgumentException('The file name may only have letters, digits, - and _');
    }

    $dir = __DIR__ . DIRECTORY_SEPARATOR . 'output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $relative = 'output/' . $basename . '.' . $e->getFileExtension();
    file_put_contents(__DIR__ . DIRECTORY_SEPARATOR . $relative, $e->export($rows));

    return $relative;
}
