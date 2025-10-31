<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tyler's Website</title>
    <style>
        table{
            border: 1px solid;
            table-layout: auto;
            width: auto;
            white-space: nowrap;
        }
        /*td:first-child, th:first-child{*/
        /*}*/
        /*table{*/
        /*    margin-bottom: 50px;*/
        /*}*/
        td, th{
            padding: 8px 16px;
            width: 100px;
            border: 1px solid #ccc;
        }
        .create{
            font-size: 50px;
            border: 4px solid #ccc;
            font-style: normal;
            text-decoration: none;
        }
        .createuser{
            margin: 350px 0;
        }

    </style>
    <link rel="stylesheet" type="text/css" href="/css/base.css">
</head>
<body>
<header>
    <?php include '../includes/header.php'; ?>
</header>
<nav>
    <?php include '../includes/nav.php'; ?>
</nav>
<main>
    <h3>Customer Listing</h3>

    <table>
        <tr>
            <th>CustomerID</th>
            <th>FirstName</th>
            <th>LastName</th>
            <th>Address</th>
            <th>City</th>
            <th>State</th>
            <th>Zip</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Password</th>
        </tr>

        <?php

        try{
            include '../includes/db.php';

            $rs = mysqli_query($con, "Select * from customerlist");

            while ($row = mysqli_fetch_array($rs)){

                $customerID = $row['customerID'];
                $FirstName = $row['FirstName'];
                $LastName = $row['LastName'];
                $Address = $row['Address'];
                $City = $row['City'];
                $State = $row['State'];
                $Zip = $row['Zip'];
                $PhoneNumber = $row['PhoneNumber'];
                $Email = $row['Email'];
//                $Password = $row['Password'];
                $hashedPWD = $row['Password'];

                echo "<tr>";
                echo "<td><a href='customerupdate.php?id=$customerID'>$customerID</a></td>";
                echo "<td><a href='customerupdate.php?id=$customerID'>$FirstName</a></td>";
                echo "<td><a href='customerupdate.php?id=$customerID'>$LastName</a></td>";
                echo "<td>$Address</td>";
                echo "<td>$City</td>";
                echo "<td>$State</td>";
                echo "<td>$Zip</td>";
                echo "<td>$PhoneNumber</td>";
                echo "<td>$Email</td>";
//                echo "<td>$Password</td>";
                echo "<td>$hashedPWD</td>";
                echo "</tr>";
            }
        }catch (mysqli_sql_exception $ex){
            echo $ex;
        }
        ?>

    </table>
    <div class="createuser">
    <a class="create" href="customeradd.php">Create Account</a>
    </div>

</main>
<footer>
    <?php include '../includes/footer.php'; ?>
</footer>
</body>


</html>