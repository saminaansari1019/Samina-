<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $a = 0;
    $b = 10;

    if($a && $b){
        echo "test 1 : both a and b are true<br/>";
    }
    else{
        echo "test 1 : either a or b is false<br/>";
    }
    if($a and $b){
        echo "test 2 : both a and b are true<br/>";
    }
    else{
        echo "test 2 : either a or b is false<br/>";
    }
    if($a || $b){
        echo "test 3 : both a and b are true<br/>";
    }
    else{
        echo "test 3 : either a or b is false<br/>";
    }
    if($a or $b){
        echo "test 4 : either a and b are true<br/>";
    }
    else{
        echo "test 4 : both a or b is false<br/>";
    }

    $a = 10;
    $b = 0;

    if($a){
        echo "test 5 : a is true<br/>";
    }
    else{
        echo "test 5 : a is false<br/>";
    }
    if($b){
        echo "test 6 : b is true<br/>";
    }
    else{
        echo "test 6 : b is false<br/>";
    }
    if( !$a){
        echo "test 7 : a is true<br/>";
    }
    else{
        echo "test 7 : a is false<br/>";
    }
    if( !$b){
        echo "test 8 : b is true<br/>";
    }
    else{
        echo "test 8 : b is false<br/>";
    }

    
    
    
    
    
    
    
    ?>
</body>
</html>