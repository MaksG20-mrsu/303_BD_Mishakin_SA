<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $location): void
{
    header('Location: ' . $location);
    exit;
}

function text_length(string $text): int
{
    return (int) preg_match_all('/./su', $text);
}

function read_text(array $source, string $key): string
{
    $value = $source[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

function read_int(array $source, string $key): ?int
{
    $value = read_text($source, $key);
    if (preg_match('/^\d{1,9}$/', $value) !== 1) {
        return null;
    }

    return (int) $value;
}

function read_int_list(array $source, string $key): array
{
    $values = $source[$key] ?? [];
    if (!is_array($values)) {
        return [];
    }

    $result = [];
    foreach ($values as $value) {
        if (is_string($value) && preg_match('/^\d{1,9}$/', $value) === 1) {
            $result[] = (int) $value;
        }
    }

    return array_values(array_unique($result));
}

function is_valid_date(string $value): bool
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

    return $date !== false && $date->format('Y-m-d') === $value;
}

function is_valid_time(string $value): bool
{
    $time = DateTimeImmutable::createFromFormat('!H:i', $value);

    return $time !== false && $time->format('H:i') === $value;
}

function time_to_minutes(string $time): int
{
    return ((int) substr($time, 0, 2)) * 60 + (int) substr($time, 3, 2);
}

function minutes_to_time(int $minutes): string
{
    return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
}

function format_date_with_weekday(string $date): string
{
    $weekdays = [1 => 'пн', 2 => 'вт', 3 => 'ср', 4 => 'чт', 5 => 'пт', 6 => 'сб', 7 => 'вс'];
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if ($parsed === false) {
        return $date;
    }

    return $parsed->format('d.m.Y') . ' (' . $weekdays[(int) $parsed->format('N')] . ')';
}

function format_datetime(string $dateTime): string
{
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $dateTime);

    return $parsed === false ? $dateTime : $parsed->format('d.m.Y H:i');
}

function format_money(float $amount): string
{
    return number_format($amount, 2, '.', ' ');
}

function normalize_license_plate(string $plate): string
{
    $plate = (string) preg_replace('/\s+/u', '', $plate);
    $lower = preg_split('//u', 'абвгдеёжзийклмнопрстуфхцчшщъыьэюя', -1, PREG_SPLIT_NO_EMPTY);
    $upper = preg_split('//u', 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ', -1, PREG_SPLIT_NO_EMPTY);

    return strtr(strtoupper($plate), array_combine($lower, $upper));
}
