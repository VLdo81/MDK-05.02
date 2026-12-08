<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Анонимные функции</h1>
    <h2>Применение коллбека</h2>
    <?php 
    $nums = [22, 42, 67, 69];
    $res = array_map(function($num) {
        return $num ** 2;
    }, $nums);
    var_dump($res);
    ?>
    <p>Отфильтруйте массив, чтобы в него попали числа меньше 30,используя анонимную функцию</p>
    <?php 
    $nums = [22, 42, 67, 69];
    $res = array_filter($nums, function ($num) {
        return $num < 30;
    });
    print_r($res);
    ?>
    <h2>Анонимные функции в переменных</h2>
    <?php 
    $func = function($a) {
        return $a ** 3;
    };
    echo $func(3);
    ?>
    <h2>Захват внешних переменных</h2>
    <?php 
    $k = 5;
    $res = array_filter($nums, function($num) use ($k) {
        return $num % $k == 0;
    });
    var_dump($res);
    ?>
</body>
</html>