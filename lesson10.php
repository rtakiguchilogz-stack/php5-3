<?php

$scores = [10, 60, 90, 70, 50];

foreach ($scores as $score) {

    if ($score >= 80) {
        echo $score . "点は優です。" . PHP_EOL;

    } elseif ($score >= 60) {
        echo $score . "点は良です。" . PHP_EOL;

    } elseif ($score >= 40) {
        echo $score . "点は可です。" . PHP_EOL;

    } else {
        echo $score . "点は不可です。" . PHP_EOL;
    }
}