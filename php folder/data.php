<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <?php
    $a = 12;
    $b = 20;
    if($a ==$b){
        echo "a is equal to b<br/>";
    }
    else{
        echo "a is not equal to b<br/>";
    }
    if($a>$b){
        echo "a is greater than b<br/>";
    }
    else{
        echo "a is not greater than b<br/>";
    }
    if($a<$b){
        echo"a is less than b<br/>";
    }
    else{
        echo "a is not less than b<br/>";
    }
    if($a !=$b){
        echo "a is not equal to b<br/>";
    }
    else{
        echo "a is equal to b<br/>";
    }
    if($a>=$b){
        echo "a is either greater than or equal to b<br/>";
    }
    else{
        echo "a is neither greater tha not equal to b<br/>";
    }
    if($a<=$b){
        echo "a is either less than or equal to b<br/>";
    }
    else{
        echo "a is neither less than nor equal to b<br/>";
    }
     ?>
</body>
</html>