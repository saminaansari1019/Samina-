<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <h1 class="text-center text-primary pt-1">User Data</h1>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-6">
                <table class="table table-striped table-hovar text-center table-bordered">
                    <thead>
                        <th>id</th>
                        <th>name</th>
                        <th>email</th>
                        <th>age</th>
                        <th>city</th>
                        <th>gender</th>
                        <th>country</th>
                        <th>Actions</th>
                    </thead>
                    <tbody>
                        <?php
                        include('connection.php');
                        $sql ="SELECT * FROM  `form`";
                        $query= mysqli_query($con, $sql);
                        while($row = mysqli_fetch_row($query)){
                        ?>
                        <tr>
                            <td><?php echo $row[0]?></td>
                            <td><?php echo $row[1]?></td>
                            <td><?php echo $row[2]?></td>
                            <td><?php echo $row[3]?></td>
                            <td><?php echo $row[4]?></td>
                            <td><?php echo $row[5]?></td>
                            <td><?php echo $row[6]?></td>
                            <td><?php echo 'delete|update'?></td>
                        </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
    
</body>
</html>