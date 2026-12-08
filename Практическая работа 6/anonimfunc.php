<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Практическая работа 6</h1>
    <h2>Задание 1</h2>
    <?php 
    $nums = [42, 67, 52, 69];
    $evenNums = array_filter($nums, function($num) {
        return $num % 2 == 0;
    });
    if (empty($evenNums)) {
        echo "Чётных чисел нет";
    }
    else {
        print_r($evenNums);
    }
    ?>
    <h2>Задание 2</h2>
    <?php 
    $nums = [42, 67, 52, 69];
    $cubes = array_map(function ($num) {
        return $num ** 3;
    }, $nums);
    print_r($cubes);
    ?>
    <h2>Задание 3</h2>
    <?php 
    $nums = [42, 67, 52, 69];
    $count = count($nums);
    $sum = array_reduce($nums, function ($carry, $num) {
        return $carry + $num;
    }, 0);
    $product = array_reduce($nums, function ($carry, $num) {
        return $carry * $num;
    }, 1);
    $arithmeticMean = $sum / $count;
    $geometricMean = pow($product, 1 / $count);
    echo "Среднее арифметическое: $arithmeticMean <br> Среднее геометрическое: $geometricMean";
    ?>
</body>
</html>