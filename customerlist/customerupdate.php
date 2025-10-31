<?php
session_start();

include '../includes/db.php';

if (!empty($_POST["txtFirstName"]) && !empty($_POST["txtLastName"]) &&
    !empty($_POST["txtAddress"]) && !empty($_POST["txtCity"]) &&
    !empty($_POST["txtState"]) && !empty($_POST["txtZip"]) &&
    !empty($_POST["txtPhone"]) && !empty($_POST["txtEmail"]) &&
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
    $txtID = $_POST["txtID"];

    try {
        if (!empty(_POST["txtPassword"])) {
            $txtPassword = $_POST["txtPassword"];


            $sql = mysqli_prepare($con, "Select CustomerKey FROM customerlist WHERE = ?");
            mysqli_stmt_bind_param($sql, "i",$txtID);
            mysqli_stmt_execute($sql);
            $result = mysqli_stmt_get_result($sql);
            $row = mysqli_fetch_array($result);
            $CustomerKey = $row["CustomerKey"];

            $hashedPWD = md5($txtPassword . $CustomerKey);

    try {
        $sql = mysqli_prepare($con, "update customerlist set FirstName = ?, LastName = ?, Address = ?, City = ?, State = ?, 
                        Zip = ?, PhoneNumber = ?, Email = ?, Password = ? 
                    where customerID = ?");
        mysqli_stmt_bind_param($sql, "sssssssssi", $txtFirstName, $txtLastName, $txtAddress, $txtCity, $txtState, $txtZip, $txtPhoneNumber, $txtEmail, $hashedPWD, $txtID);
        mysqli_stmt_execute($sql);

        header("Location:index.php");
        exit();

    } catch (mysqli_sql_exception $ex) {
        echo "Error: " . $ex;
    }
}

//mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if(isset($_GET["id"])){
    $id = $_GET["id"];
//        echo $id;

    include '../includes/db.php';

    $sql = mysqli_prepare($con, "Select * from customerlist where customerID = ?");
    mysqli_stmt_bind_param($sql, "s",$id);
    mysqli_stmt_execute($sql);
    $result = mysqli_stmt_get_result($sql);
    $row = mysqli_fetch_array($result);

    $txtFirstName = $row["FirstName"];
    $txtLastName = $row["LastName"];
    $txtAddress = $row["Address"];
    $txtCity = $row["City"];
    $txtState = $row["State"];
    $txtZip = $row["Zip"];
    $txtPhoneNumber = $row["PhoneNumber"];
    $txtEmail = $row["Email"];
    $txtPassword = $row["Password"];

}else{
    header("Location:index.php");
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
    <script type="text/javascript">
        function DeleteCustomer(FirstName, LastName, id){
            if(confirm("Are you sure you want to DELETE " + FirstName + LastName + "?")){
                document.location.href = 'customerdelete.php?id=' + id;
            }
        }
    </script>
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
    <div class="account"><h3>Update Account</h3></div>
<form method="post">
    <div class="gc">
        <div class="container">
            <div class="container-title">Customer</div>
        <div class="customer">
            <div class="item1">First Name:</div>
            <div class="item2"><input type="text" name="txtFirstName" id="txtFirstName" value ="<?=$txtFirstName?>" /></div>
            <div class="item3">Last Name:</div>
            <div class="item4"><input type="text" name="txtLastName" id="txtLastName" value="<?=$txtLastName?>" /></div>
            <div class="item5"><label for="phone">Phone Number:</label></div>
            <div class="item6"><input type="tel" name="txtPhone" id="txtPhone" placeholder="ex: (414) 516-5156" value="<?=$txtPhoneNumber?>" /></div>
            <div class="item7"><label for="email">Email Address:</label></div>
            <div class="item8"><input type="email" name="txtEmail" id="txtEmail" value="<?=$txtEmail?>" /></div>
        </div>
        </div>

        <div class="container">
            <div class="container-title">Address</div>
            <div class="address">
                <label for="txtAddress">Address:</label>
                <input type="text" name="txtAddress" id="txtAddress" value="<?=$txtAddress?>" />

                <label for="txtCity">City:</label>
                <input type="text" name="txtCity" id="txtCity" value="<?=$txtCity?>"/>

                <label for="txtZip">Zip Code:</label>
                <input type="text" name="txtZip" id="txtZip" value="<?=$txtZip?>" />

                <label for="txtState">State:</label>
                <select name="txtState" id="txtState">
                    <option value="WI" <?= ($txtState == 'WI') ? 'selected' : ' '?>>WI</option>
                <option value="AL" <?= ($txtState == 'AL') ? 'selected' : ' '?>>AL</option>
                <option value="AK" <?= ($txtState == 'AK') ? 'selected' : ' '?>>AK</option>
                <option value="AZ" <?= ($txtState == 'AZ') ? 'selected' : ' '?>>AZ</option>
                <option value="AR" <?= ($txtState == 'AR') ? 'selected' : ' '?>>AR</option>
                <option value="CA" <?= ($txtState == 'CA') ? 'selected' : ' '?>>CA</option>
                <option value="CO" <?= ($txtState == 'CO') ? 'selected' : ' '?>>CO</option>
                <option value="CT" <?= ($txtState == 'CT') ? 'selected' : ' '?>>CT</option>
                <option value="DE" <?= ($txtState == 'DE') ? 'selected' : ' '?>>DE</option>
                <option value="DC" <?= ($txtState == 'DC') ? 'selected' : ' '?>>DC</option>
                <option value="FL" <?= ($txtState == 'FL') ? 'selected' : ' '?>>FL</option>
                <option value="GA" <?= ($txtState == 'GA') ? 'selected' : ' '?>>GA</option>
                <option value="HI" <?= ($txtState == 'HI') ? 'selected' : ' '?>>HI</option>
                <option value="ID" <?= ($txtState == 'ID') ? 'selected' : ' '?>>ID</option>
                <option value="IL" <?= ($txtState == 'IL') ? 'selected' : ' '?>>IL</option>
                <option value="IN" <?= ($txtState == 'IN') ? 'selected' : ' '?>>IN</option>
                <option value="IA" <?= ($txtState == 'IA') ? 'selected' : ' '?>>IA</option>
                <option value="KS" <?= ($txtState == 'KS') ? 'selected' : ' '?>>KS</option>
                <option value="KY" <?= ($txtState == 'KY') ? 'selected' : ' '?>>KY</option>
                <option value="LA" <?= ($txtState == 'LA') ? 'selected' : ' '?>>LA</option>
                <option value="ME" <?= ($txtState == 'ME') ? 'selected' : ' '?>>ME</option>
                <option value="MD" <?= ($txtState == 'MD') ? 'selected' : ' '?>>MD</option>
                <option value="MA" <?= ($txtState == 'MA') ? 'selected' : ' '?>>MA</option>
                <option value="MI" <?= ($txtState == 'MI') ? 'selected' : ' '?>>MI</option>
                <option value="MN" <?= ($txtState == 'MN') ? 'selected' : ' '?>>MN</option>
                <option value="MS" <?= ($txtState == 'MS') ? 'selected' : ' '?>>MS</option>
                <option value="MO" <?= ($txtState == 'MO') ? 'selected' : ' '?>>MO</option>
                <option value="MT" <?= ($txtState == 'MT') ? 'selected' : ' '?>>MT</option>
                <option value="NE" <?= ($txtState == 'NE') ? 'selected' : ' '?>>NE</option>
                <option value="NV" <?= ($txtState == 'NV') ? 'selected' : ' '?>>NV</option>
                <option value="NH" <?= ($txtState == 'NH') ? 'selected' : ' '?>>NH</option>
                <option value="NJ" <?= ($txtState == 'NJ') ? 'selected' : ' '?>>NJ</option>
                <option value="NM" <?= ($txtState == 'NM') ? 'selected' : ' '?>>NM</option>
                <option value="NY" <?= ($txtState == 'NY') ? 'selected' : ' '?>>NY</option>
                <option value="NC" <?= ($txtState == 'NC') ? 'selected' : ' '?>>NC</option>
                <option value="ND" <?= ($txtState == 'ND') ? 'selected' : ' '?>>ND</option>
                <option value="OH" <?= ($txtState == 'OH') ? 'selected' : ' '?>>OH</option>
                <option value="OK" <?= ($txtState == 'OK') ? 'selected' : ' '?>>OK</option>
                <option value="OR" <?= ($txtState == 'OR') ? 'selected' : ' '?>>OR</option>
                <option value="PA" <?= ($txtState == 'PA') ? 'selected' : ' '?>>PA</option>
                <option value="RI" <?= ($txtState == 'RI') ? 'selected' : ' '?>>RI</option>
                <option value="SC" <?= ($txtState == 'SC') ? 'selected' : ' '?>>SC</option>
                <option value="SD" <?= ($txtState == 'SD') ? 'selected' : ' '?>>SD</option>
                <option value="TN" <?= ($txtState == 'TN') ? 'selected' : ' '?>>TN</option>
                <option value="TX" <?= ($txtState == 'TX') ? 'selected' : ' '?>>TX</option>
                <option value="UT" <?= ($txtState == 'UT') ? 'selected' : ' '?>>UT</option>
                <option value="VT" <?= ($txtState == 'VT') ? 'selected' : ' '?>>VT</option>
                <option value="VA" <?= ($txtState == 'VA') ? 'selected' : ' '?>>VA</option>
                <option value="WA" <?= ($txtState == 'WA') ? 'selected' : ' '?>>WA</option>
                <option value="WV" <?= ($txtState == 'WV') ? 'selected' : ' '?>>WV</option>
                <option value="WY" <?= ($txtState == 'WY') ? 'selected' : ' '?>>WY</option>
                </select>
            </div>
        </div>
    <div class="container">
        <div class="container-title">Security</div>
        <div class="security">
            <label for="txtPassword">Password:</label>
            <input type="password" name="txtPassword" id="txtPassword" value="<?=$txtPassword?>" />

            <label for="txtConfirmPassword">Password:</label>
            <input type="password" name="txtConfirmPassword" id="txtConfirmPassword" value="<?=$txtPassword?>" placeholder="please confirm your password" />
        </div>
    </div>
    <div class="container">
            <div class="footer">
                <div class="item9">
                    <input type="submit" value="Update Customer" />
                    <input type="button" value="Delete Customer" onclick="DeleteCustomer('<?=$txtFirstName?>', '<?=$txtLastName?>', '<?=$id?>')" />
                </div>
            <input class="reset" type="reset" value="Reset" />
            </div>
        <input type="hidden" name="txtID" id="txtID" value="<?=$id?>" />
    </div>
</form>

</main>
<footer>
    <?php include '../includes/footer.php'; ?>
</footer>
</body>
</html>