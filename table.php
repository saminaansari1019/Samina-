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
    session_start();
    if(isset($_SESSION['Success Message'])){
        ?>
        <div class="container">
            <div class="row justify-content-center my-5">
                <div class="col-6">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <strong>Hey!</strong> <?php echo $_SESSION['Success Message'];
                   session_unset();
                        ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                </div>
            </div>
        </div>
        <?php
    }?>
                 <?php
    if(isset($_SESSION['Error Message'])){
        ?>
        <div class="container">
            <div class="row justify-content-center my-5">
                <div class="col-6">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <strong>Hey!</strong> <?php echo $_SESSION['Error Message'];
                   session_unset();
                        ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                </div>
            </div>
        </div>
        <?php
    }?>
    
    
    
   <div class="container">
    <div class="row justify-content-center pt-5">
        <div class="col-6 card shadow">
          <form action="form.php" method="post">
            <div class="my-3">
             <h1 class="text-center text-primary">user data</h1>
            </div>
            <div class="my-3">
                <input type="text" name="name" class="form-control" placeholder="Enter yoir first name">
            </div>
            <div class="my-3">
                <input type="email" name="email" class="form-control" placeholder="Enter yoir first Email">
            </div>
            <div class="my-3">
                <input type="number" name="age" class="form-control" placeholder="Enter yoir first Age">
            </div>
            <div class="my-3">
                <input type="text" name="city" class="form-control" placeholder="Enter yoir first City">
            </div>
            <div class="my-3">
                <label for="">Gender:</label>
                <label for=""class="ms-2 me-3">Male</label>
                <input type="radio"name="gender" value="Male" class="form-check-input">
                <label for=""class="ms-2 me-3">Female</label>
                <input type="radio"name="gender" value="Female" class="form-check-input">
                <label for=""class="ms-2 me-3">Other</label>
                <input type="radio"name="gender" value="Other" class="form-check-input">

            </div>
            <select name="Country" class="form-select">
                <option value="Pakistan" selected>Pakistan</option>
                <option value="Canada">Canada</option>
                <option value="America">America</option>
                <option value="Australia">Australia</option>
            </select>
            <div class="my-3 text-center">
             <input type="Submit" value="Submit" name="Submit" class="btn btn-primary w-75">   

            </div>
          </form>

        </div>

    </div>
   </div>
   





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>