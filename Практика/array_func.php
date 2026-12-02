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
</body>
</html>