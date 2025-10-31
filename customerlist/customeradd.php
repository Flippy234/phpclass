<?php
session_start();

$CustomerKey = sprintf('%04X%04X%04X%04X%04X%04X%04X%04X', mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(16384, 20479), mt_rand(32768, 49151), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535));

include '../includes/db.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!empty($_POST["txtFirstName"]) && !empty($_POST["txtLastName"]) &&
    !empty($_POST["txtPhone"]) && !empty($_POST["txtEmail"]) &&
    !empty($_POST["txtAddress"]) && !empty($_POST["txtCity"]) &&
    !empty($_POST["txtState"]) && !empty($_POST["txtZip"]) &&
    !empty($_POST["txtPassword"])){

    $txtFirstName = $_POST["txtFirstName"];
    $txtLastName = $_POST["txtLastName"];
    $txtPhoneNumber = $_POST["txtPhone"];
    $txtEmail = $_POST["txtEmail"];
    $txtAddress = $_POST["txtAddress"];
    $txtCity = $_POST["txtCity"];
    $txtState = $_POST["txtState"];
    $txtZip = $_POST["txtZip"];
    $txtPassword = $_POST["txtPassword"];

    $sql = mysqli_prepare($con, "Select CustomerKey, customerID from customerlist where Password = ?");
        mysqli_stmt_bind_param($sql, "s",$hashedPWD);
        mysqli_stmt_execute($sql);
        $result = mysqli_stmt_get_result($sql);
        $row = mysqli_fetch_array($result);

        if ($row!=null){
            $CustomerKey = $row["CustomerKey"];
            $hashedPWD = md5($txtPassword . $CustomerKey);
        }

    try {
        $sql = mysqli_prepare($con, "insert into customerlist (FirstName, LastName, PhoneNumber, Email, Address, City, State, Zip, Password, CustomerKey) VALUES (?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($sql, "sssssssss", $txtFirstName, $txtLastName, $txtPhoneNumber, $txtEmail, $txtAddress, $txtCity, $txtState, $txtZip, $hashedPWD, $CustomerKey);
        mysqli_stmt_execute($sql);

        header("Location:index.php");

    } catch (mysqli_sql_exception $ex) {
        echo "Error: " . $ex;
    }
}
 ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tyler's Website</title>
    <link rel="stylesheet" type="text/css" href="/css/base.css">
    <style>

        .gc{
            align-items: center;
            background-color: #aaaaaa;
            border-radius: 10px;
        }
        label{
            text-align: right;
        }
        input, select{
            width: 75%;
            padding: 6px;
            border: 1px solid #aaa;
            border-radius: 4px;
            font-size: 16px;
        }

        div{
            text-align: center;
            padding: 10px 0;
            font-size: 20px;
        }

        .customer, .address, .security{
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 12px 20px;
            align-items: center;
            margin-top: 10px;
        }

        .account h3{
            text-align: center;
            padding: 10px 0;
            font-size: 60px;
        }


        .footer{
            width: auto;
            border: 2px dashed #555555;
            color: darkgrey;
            align-items: center;
        }

        .container{
            border: 2px dashed #ccc;
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container-title {
            display: block;
            text-align: left;
            border: 2px dashed darkolivegreen;
            font-size: x-large;
            margin-bottom: 10px;
            padding-left: 10px;
        }


        .create, .reset{
            margin-bottom: 10px;
            width: 120px;
            background-color: grey;
        }

        form{
            display: flex;
            flex-direction: column;
            max-width: 600px;
            margin: auto;
            padding: 20px;
            border: 4px solid steelblue;
            background-color: lightsteelblue;
        }
    </style>
</head>
<body>
<header>
    <?php include '../includes/header.php'; ?>
</header>
<nav>
    <?php include '../includes/nav.php'; ?>
</nav>
<main>
    <div class="account"><h3>Create Account</h3></div>
<form method="post">
    <div class="gc">
        <div class="container">
            <div class="container-title">Customer</div>
        <div class="customer">
            <div class="item1">First Name:</div>
            <div class="item2"><input type="text" name="txtFirstName" id="txtFirstName" /></div>
            <div class="item3">Last Name:</div>
            <div class="item4"><input type="text" name="txtLastName" id="txtLastName" /></div>
            <div class="item5"><label for="phone">Phone Number:</label></div>
            <div class="item6"><input type="tel" name="txtPhone" id="txtPhone" placeholder="ex: (414) 516-5156" /></div>
            <div class="item7"><label for="email">Email Address:</label></div>
            <div class="item8"><input type="email" name="txtEmail" id="txtEmail" /></div>
        </div>
        </div>

        <div class="container">
            <div class="container-title">Address</div>
            <div class="address">
                <label for="txtAddress">Address:</label>
                <input type="text" name="txtAddress" id="txtAddress" />

                <label for="txtCity">City:</label>
                <input type="text" name="txtCity" id="txtCity" />

                <label for="txtZip">Zip Code:</label>
                <input type="text" name="txtZip" id="txtZip" />

                <label for="txtState">State:</label>
                <select name="txtState" id="txtState">
                    <option value="WI">WI</option>
                    <option value="AL">AL</option>
                    <option value="AK">AK</option>
                    <option value="AZ">AZ</option>
                    <option value="AR">AR</option>
                    <option value="CA">CA</option>
                    <option value="CO">CO</option>
                    <option value="CT">CT</option>
                    <option value="DE">DE</option>
                    <option value="DC">DC</option>
                    <option value="FL">FL</option>
                    <option value="GA">GA</option>
                    <option value="HI">HI</option>
                    <option value="ID">ID</option>
                    <option value="IL">IL</option>
                    <option value="IN">IN</option>
                    <option value="IA">IA</option>
                    <option value="KS">KS</option>
                    <option value="KY">KY</option>
                    <option value="LA">LA</option>
                    <option value="ME">ME</option>
                    <option value="MD">MD</option>
                    <option value="MA">MA</option>
                    <option value="MI">MI</option>
                    <option value="MN">MN</option>
                    <option value="MS">MS</option>
                    <option value="MO">MO</option>
                    <option value="MT">MT</option>
                    <option value="NE">NE</option>
                    <option value="NV">NV</option>
                    <option value="NH">NH</option>
                    <option value="NJ">NJ</option>
                    <option value="NM">NM</option>
                    <option value="NY">NY</option>
                    <option value="NC">NC</option>
                    <option value="ND">ND</option>
                    <option value="OH">OH</option>
                    <option value="OK">OK</option>
                    <option value="OR">OR</option>
                    <option value="PA">PA</option>
                    <option value="RI">RI</option>
                    <option value="SC">SC</option>
                    <option value="SD">SD</option>
                    <option value="TN">TN</option>
                    <option value="TX">TX</option>
                    <option value="UT">UT</option>
                    <option value="VT">VT</option>
                    <option value="VA">VA</option>
                    <option value="WA">WA</option>
                    <option value="WV">WV</option>
                    <option value="WY">WY</option>
                </select>
            </div>
        </div>
    <div class="container">
        <div class="container-title">Security</div>
        <div class="security">
            <label for="txtPassword">Password:</label>
            <input type="password" name="txtPassword" id="txtPassword" />

            <label for="txtConfirmPassword">Password:</label>
            <input type="password" name="txtConfirmPassword" id="txtConfirmPassword" placeholder="please confirm your password" />
        </div>
    </div>
    <div class="container">
            <div class="footer">
            <input class="create" id="submit" type="submit" value="Create Account" />
            <input class="reset" type="reset" value="Reset" />
            </div>
    </div>
</form>

</main>
<footer>
    <?php include '../includes/footer.php'; ?>
</footer>
</body>
</html>