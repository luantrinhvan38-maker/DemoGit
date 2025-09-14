<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 

    // . 
    echo "Hello Word !<br>";
    // . 
    echo str_word_count("Trinh Van Luan!!");
    echo "<br>"
    ?>
    <?php 
    // . 
    $x = 8;

    function LapPhuong() {
        global $x;
        $y = $x**3;
        echo $y;
    }
    LapPhuong();
    ?>
    <?php 
    // . 
    $text = "Trinh Van Luan";
    function reverse() {
        global $text;
        echo "<br>";
        echo strrev($text);
    }
    reverse();
    ?>
    <?php 
    $text = 123
    function is_int() {
        if...

    }
    ?>

</body>
</html>