<?php
echo "hell <br>";

$a=$_POST["first"];
$b=$_POST["second"];
$c=$_POST["action"];
if ($b==0){
    echo "на ноль делить нельзя";
}
$result=eval("return $a $c $b;");
echo "$result <br>";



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