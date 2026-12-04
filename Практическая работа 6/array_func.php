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
</body>
</html>