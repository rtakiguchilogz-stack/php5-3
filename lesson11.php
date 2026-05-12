<?php

$data = [
    ['name' => '田中', 'age' => '25', 'gender' => '男'],
    ['name' => '鈴木', 'age' => '20', 'gender' => '男'],
    ['name' => '佐藤', 'age' => '23', 'gender' => '女'],
];

foreach ($data as $person) {
    echo $person['name']
    . $person['age']
    . $person['gender']
    . PHP_EOL;
}

echo $data[1]['age'] . PHP_EOL;