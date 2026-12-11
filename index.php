<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud-Operation</title>
    <style>
        *{
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }
        body{
            background:white;
            margin:0;
            padding:20px;
        }
        label{
            display:block;
            margin-top:15px;
            margin-buttom:5px;
            font-weight:bold;
            color:#333;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"]{
            width:50%;
            padding:10px;
            border:1px solid;
            border-radius:8px;
        }
        button[type="submit"]{
            width:50%;
            margin-top:20px;
            padding:12px;
            border:none;
            cursor:pointer;
            color:white;
            background:blue;
        }
        </style>
</head>
<body>
    <div class="container">
    <form action="" method="post">
    <label>Name</label>
    <input type="text" placeholder="Enter the name" name="name">
    <label>Email</label>
    <input type="email" placeholder="Enter the email" name="email">
    <label>Password</label>
    <input type="text" placeholder="Enter the password" name="password">
    <label>Mobile</label>
    <input type="text" placeholder="Enter the mobile" name="mobile">
    <button type="submit">Submit</button>
</div>



    </form>
</body>
</html>