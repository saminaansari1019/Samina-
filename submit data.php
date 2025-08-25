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
    if(isset($_GET['Submit'])){
        $name = $_GET['name'];
        $email = $_GET['email'];
        $age = $_GET['age'];
        $city = $_GET['city'];
        $gender = $_GET['gender'];
        $country = $_GET['Country'];
    
    ?>
    <div class="container my-5">
    <div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow p-4 bg-light">
            <h2 class="text-center text-success mb-4">Submitted Data</h2>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>name</strong><?php echo $name;?></li>
                <li class="list-group-item"><strong>email</strong><?php echo $email;?></li>
                <li class="list-group-item"><strong>age</strong><?php echo $age;?></li>
                <li class="list-group-item"><strong>city</strong><?php echo $city;?></li>
                <li class="list-group-item"><strong>gender</strong><?php echo $gender;?></li>
                <li class="list-group-item"><strong>country</strong><?php echo $country;}?></li>
            </ul>
           </div>
         </div>
        </div>
        </div>










<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>