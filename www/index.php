<?php
    echo "hell <br>";

// калькулятор 1

    $a=$_POST["first"];
    $b=$_POST["second"];
    $c=$_POST["action"];
    if ($b==0){
        echo "на ноль делить нельзя";
    }
    $result=eval("return $a $c $b;");
    echo "$result <br>";


// калькулятор 2

    // $a=$_POST["first"];
    // $b=$_POST["second"];
    // $c=$_POST["action"];

    // if ($b==0){
    //     echo "на ноль делить нельзя";
    // }
    // switch ($c) {
    //     case '+':
    //         echo $a+$b;
    //         break;
    //     case '-':
    //         echo $a-$b;
    //         break;
    //     case '*':
    //         echo $a*$b;
    //         break;
    //     case '/':
    //         echo $a/$b;
    //         break;
    // }
    // echo "<pre>" . htmlentities(print_r($array, true)) . "</pre>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="index.php">
        <input placeholder="введите первое число" type="number" name="first" required><br>
        <input placeholder="выберите действие" type="text" pattern="[+/-*]" name="action" required><br>
        <input placeholder="введите второе число" type="number" name="second" requared>
        <button>ответ</button><br>
    </form>
</body>
</html>

<?php

// найти пацана старше 18

$list = [
    ['name' => 'Homelander', 'age' => 18],
    ['name' => 'Butcher', 'age' => 21],
    ['name' => 'Black Noir', 'age' => 19],
];

function checkAge($age){
    if ($age < 0) {
        throw new \Exception('Errorrr' . "<br>");
    }
}
try {
    foreach ($list as $hero) {
        checkAge($hero['age']);

        if ($hero['age'] > 18) {
            echo "{$hero['name']} - {$hero['age']}<br>";
        }
    }
} catch (\Exception $e) {
    echo 'Ошибка:' . "<br>";
}

// таблица умножения 1

    for ($a = 1; $a <=9; $a++){
    for($b=1; $b <=9; $b++){
        echo $a*$b .' ';

    }
    echo '<br>';
    }

// таблица умножения 2

    for ($i = 2; $i<=9; $i++){
        for($j = 2; $j<=9; $j++) {
            print_r  ($i . '*' . $j . '=' . $j*$i . '<br>') ;
        }
    }

// найти город Москва

    $mass = ['Москва', 'Алагир', 'Метрополис'];
    foreach ($mass as $find){
        if ($find == 'Москва')
            echo 'Нашел! <br>';
        else echo 'Не нашел! <br>';
        break;
    }
?>


