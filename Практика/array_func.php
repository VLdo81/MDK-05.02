<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Функции для массивов</h1>
    <h2>Слияние массиво - array_merge</h2>
    <?php 
    $nums = [1, 2, 3, 4, 5];
    $nums2 = [6, 7, 8, 9];
    $res = array_merge($nums, $nums2);
    var_dump($res)
    ?>
    <h2>Замена ключей и значений местами - array_flip</h2>
    <?php 
    var_dump(array_flip($nums));
    ?>
    <h2>Поиск элементов - array_search</h2>
    <?php 
    echo array_search(8, $res);
    ?>
    <h2>Функции, изменяющие массив - sort</h2>
    <?php 
    sort($nums);
    var_dump($nums);
    ?>
    <h2>Перемешивание массива - shuffle</h2>
    <?php 
    shuffle($nums);
    var_dump($nums);
    ?>
    <h2>Применение коллбека к элементам массива - array_map</h2>
    <?php 
    function double($a) {
        return $a * 2;
    }
    var_dump(array_map('double', $nums));
    ?>
    <h2>Фильтрация массива - array_filter</h2>
    <?php 
    function isPositive($a) {
        return $a > 0;
    }
    $nums3 = [6, 67, -8, -79];
    var_dump(array_filter($nums3, 'isPositive'));
    ?>
    <h2>Получение одного значения - array_reduce</h2>
    <?php 
    function sum($summ, $a) {
        return $summ + $a;
    }
    echo array_reduce($nums, 'sum', 0);
    ?>
    <h2>Пользовательская сортировка - usort</h2>
    <?php 
    $words = ['one', 'two', 'three', 'four'];
    function compare($a, $b) {
        $la = strlen($a);
        $lb = strlen($b);
        if ($la > $lb) return 1;
        elseif ($la < $lb) return 0;
        else return -1;
    }
    usort($words, 'compare');
    print_r($words);
    echo '<h2>Обычная сортировка строк</h2>';
    sort($words);
    print_r($words)
    ?>
    <h2>Применение функции к элементу - array_walk</h2>
    <?php 
    function square(&$a, $i) {
        $a **= 2;
    }
    array_walk($nums, 'square');
    print_r($nums);
    ?>
</body>
</html>