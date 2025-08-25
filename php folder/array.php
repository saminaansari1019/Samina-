<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    // $age = array('samina' => 25 ,'fayyaz' => 30 );
    // echo $age['samina'] ."</br>";  
    //  echo $age['fayyaz']; 
    
    $employee = array(
        array("samina", 25 ,"web developer", 50000),
        array("fayyaz", 30 ,"manager", 60000),
        array("zain", 25 ,"CEO", 50000),
    );
    echo $employee[0] [0] . " " . $employee[0][1] ." ". $employee[0][2] ." ". $employee[0][3] ."</br>";
     echo $employee[1] [0] . " " . $employee[1][1] ." ". $employee[1][2] ." ". $employee[1][3]."</br>" ;
      echo $employee[2] [0] . " " . $employee[2][1] ." ". $employee[2][2] ." ". $employee[2][3];
    
    ?>
</body>
</html>