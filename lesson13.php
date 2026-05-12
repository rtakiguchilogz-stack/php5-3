<?php

date_default_timezone_set('Asia/Tokyo');

echo date('Y年m月d日 H時i分s秒') . PHP_EOL;

echo date('Y年m月d日 H時i分s秒', strtotime('+3 days')) . PHP_EOL;

echo date('Y年m月d日 H時i分s秒', strtotime('-12 hours')) . PHP_EOL;

$start = new DateTime('2020-01-01');
$now = new DateTime();

$diff = $start->diff($now);

echo $diff->days . "日" . PHP_EOL;