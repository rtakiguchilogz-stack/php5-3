<?php

date_default_timezone_set('Asia/Tokyo');

$week = ['日曜日', '月曜日', '火曜日', '水曜日', '木曜日', '金曜日', '土曜日'];

$day = date('w');

echo date('Y年m月d日') . '（' . $week[$day] . '）' . PHP_EOL;