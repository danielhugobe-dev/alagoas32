<?php
error_reporting(0);
ini_set('display_errors', 0);

$clickStatsPath = __DIR__ . '/click_stats.json';
$clickStats = ['consultar_clicks' => 0, 'enter_clicks' => 0];

if (file_exists($clickStatsPath)) {
    $clickStats = json_decode(@file_get_contents($clickStatsPath), true) ?? $clickStats;
}

$clickStats['enter_clicks'] = (int)($clickStats['enter_clicks'] ?? 0) + 1;

@file_put_contents($clickStatsPath, json_encode($clickStats, JSON_PRETTY_PRINT), LOCK_EX);

header('Content-Type: application/json; charset=UTF-8');
echo json_encode(['success' => true, 'enter_clicks' => $clickStats['enter_clicks']]);
