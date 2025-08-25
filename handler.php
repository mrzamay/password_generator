<?php

$options = [];
$numbs = range(0, 9);
$chars = range("a", "z");
$bigChars = range("A", "Z");
$specialChars = str_split("!@#$%^&*");

$length = $_GET['range'];

foreach ($_GET as $key => $value) {
    if ($value == 'on') $options[] = $key;
}

$password = '';

foreach ($options as $option) {
    switch ($option) {
        case "numbers":
            $password .= randFromPool($numbs);
            break;
        case "bigChars":
            $password .= randFromPool($bigChars);
            break;
        case "smallChars":
            $password .= randFromPool($chars);
            break;
        case "special":
            $password .= randFromPool($specialChars);
            break;
    }
}

for ($i = strlen($password) - 1; $i < $length; $i++) {
    $currOption = rand(0, count($options) - 1);
    switch ($options[$currOption]) {
        case "numbers":
            $password .= randFromPool($numbs);
            break;
        case "bigChars":
            $password .= randFromPool($bigChars);
            break;
        case "smallChars":
            $password .= randFromPool($chars);
            break;
        case "special":
            $password .= randFromPool($specialChars);
            break;
    }
}

echo "<H1>Your password is:\n" . $password . "</H1>";

function randFromPool(array $arr)
{
    $length = count($arr);
    return $arr[rand(0, $length - 1)];
}