<?php
require_once __DIR__ . '/../vendor/autoload.php';

use ChocolateLib\CustomChocolateFactory;

$factory = new CustomChocolateFactory();

$snack1 = $factory->orderSnack('milk');
echo "\n";

$snack2 = $factory->orderSnack('dark');
echo "\n";

$snack3 = $factory->orderSnack('white');