
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background-color:#f2f2f2;
            padding:20px;
        }
        .table{
            width:80%;
            border-collapse:collapse;
            background-color:white;
            box-shadow: 0 0 10px rgba(0,0,0.1);
        }
        .table th{
            background-color:#4CAF50;
            color:white;
            padding:12px;
            text-align:center;
        }
        .table td{
            padding:10px;
            border-buttom:1px solid #ddd;
        }
        .btn-update{
            background-color:blue;
            color:white;
            text-decoration:none;
            font-size:20px;
            padding:8px 18px;
    

        }
        .btu-delete{
            background-color:red;
            color:white;
          text-decoration:none;
         font-size:20px;
         padding:8px 18px;



        }
        .school{
            border-radius:5px;
  }
        </style>
</head>
<body>
    <div class="school">
        <button type=Add user>Add user</button><br><br>
    <table class = "table">
        <thead>
            <tr>
               <th scope="col">S1 no </th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Password</th>
                <th scope="col">Mobile</th>
                <th scope="col">Operations</th>

</tr>
</thead>
<tbody>
<?php
include'config.php';
$sql = "Select * from `crud`";
$result=mysqli_query($conn,$sql);
if($result){
    while($row=mysqli_fetch_assoc($result)){
   $id=$row['id'];
   $name=$row['name'];
   $email=$row['email'];
   $password=$row['password'];
   $mobile=$row['mobile'];
  echo '<tr>
   <td scope="row">'.$id.'</td>
   <td>'.$name.'</td>
   <td>'.$email.'</td>
   <td>'.$password.'</td>
    <td>'.$mobile.'</td>
    <td>
    <a href="update.php?id=<?php echo $id; ?>" class="btn-update">Update</a>
    <a href="delete.php?id=<?php echo $id; ?>" class="btu-delete">Delete</a>
    </td>
    </tr>';
    }
}
?>

</body>
</html>


<?php $conn->close();?>