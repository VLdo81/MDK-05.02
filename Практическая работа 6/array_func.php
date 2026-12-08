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
    $num = [67, 69, 44, -42, 0, 777];
    $zeroIndex = array_search(0, $num); // ищет значение в массиве и возвращает ключ найденого элемента
    if ($zeroIndex != false) {
        $result = array_slice($num, 0, $zeroIndex +1); // выбирает часть массива с индекса 0 до $zeroIndex +1
        echo implode(" ", $result); // объединяет элементы массива в строку через разделитель
    }
    ?>
    <h2>Задание 2</h2>
    <?php 
    $num = [1, 2, 3, 4, 5];
    $prod = array_product($num); // вычисляет и возвращает произведение всех значений массива
    echo $prod;
    ?>
    <h2>Задание 3</h2>
    <?php 
    $num = [67, 69, 44, -42, 0, 777];
    $maxIndex = array_search(max($num), $num); // определяет индексы под которыми эти значения находятся
    $minIndex = array_search(min($num), $num);
    [$num[$maxIndex], $num[$minIndex]] = [$num[$minIndex], $num[$maxIndex]]; // меняем элементы местами
    print_r($num);
    ?>
    <h2>Задание 4</h2>
    <?php 
    $nums = [-4, 0, 42, 0, 67, 0];
    $zeroIndexes = array_keys($nums, 0, true); // возвращает массив ключей, второ2й параметр принимает исходное значение
    print_r($zeroIndexes);
    ?>
    <h2>Задание 5</h2>
    <?php 
    $nums = [-4, 0, 42, 0, 67, 0];
    function wz($a) {
        return $a != 0;
    }
    $withoutZero = array_filter($nums, "wz"); // оставляет в массиве только те элементы, для которых функция вернула true
    print_r($withoutZero);
    ?>
    <h2>Задание 6</h2>
    <?php 
    $unindexed = [2 => 1, 5 => 2, 9 => 3];
    $reindexed = array_values($unindexed); // извлекает все значения массива и заново их нумерует по порядку
    print_r($reindexed);
    $reindexedArray4 = array_values($zeroIndexes);
    print_r($reindexedArray4);
    ?>
    <h2>Задание 7</h2>
    <?php 
    $num = [67, 69, 44, -42, 0, 777];
    function odd($a) {
        return $a % 2 != 0;
    }
    $oddNum = array_filter($num, "odd");
    $percent = (count($oddNum) / count($num)) * 100; // count подсчитывает общее количество элементов
    echo "Нечётный чисел: $percent%";
    ?>
    <h2>Задание 8</h2>
    <?php 
    $num = [67, 69, 44, -42, 0, 777];
    function isPrime($a) {
        if ($a < 2) {
            return false;
        }
        for ($i = 2; $i <= sqrt($a); $i++) {
            if ($a % $i == 0) {
                return false;
            }
        }
        return true;
    }
    $primeIndex = array_filter($num, "isPrime", ARRAY_FILTER_USE_KEY); // ARRAY_FILTER_USE_KEY передаёт в callback-функцию ключи (индексы) массива вместо значений
    $sum = array_sum($primeIndex);
    echo "Сумма: $sum"
    ?>
</body>
</html>