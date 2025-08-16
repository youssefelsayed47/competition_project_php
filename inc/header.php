<?php
    // connection to database
    include './inc/db.php';
    $firstName = $lastName = $email = "";
    $errors = [
                "firstNameError"  => "",
                "lastNameError"  => "",
                "emailError"  => "",
                "bad_emailError"  => ""
        ];

    if ($_SERVER["REQUEST_METHOD"] === "POST"){
        $firstName = $_POST["firstName"];
        $lastName = $_POST["lastName"];
        $email = $_POST["email"];



        // some validation
        if (empty($firstName)){
            // validate if the first name exist
            $errors["firstNameError"] = "نرجو ادخال الاسم الاول";
        }
        if (empty($lastName)){
            // validate if the نرجو ادخال الاسم الاخير"last name exist
            $errors["lastNameError"] = "نرجو ادخال الاسم الاخير";
        }
        if (empty($email)){
            // validate if email exist
            $errors["emailError"] = "نرجو ادخال البريد الألكتروني";
        }
        else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errors["bad_emailError"] = "الرجاء كتابة البريد الألكتروني بشكل صحيح";
        }
        if (!array_filter($errors)){
            // here we put the values from post to variables to store it
            // sanitize inputs by using mysqli_real_escape_string()
            $firstName = mysqli_real_escape_string($conn, $_POST["firstName"]);
            $lastName = mysqli_real_escape_string($conn, $_POST["lastName"]);
            $email = mysqli_real_escape_string($conn, $_POST["email"]);
            // view outputs as plain text
            // htmlspecialchars($var);

            // we store the values the databese by this query
            $sql = "INSERT INTO users(firstName, lastName, email)
            VALUES ('$firstName', '$lastName', '$email');";

            // here we will excute the query by mysqli_query function
            if(mysqli_query($conn, $sql) === TRUE){
                header("Location: ". $_SERVER["PHP_SELF"]);
            } else{
                echo "error " . mysqli_error($conn);
            }
        }
    }

    // علشان ارجع داتا من قاعدة البيانات أعمل الاتي
    $sql = "SELECT * FROM users ORDER BY RAND() LIMIT 1;";
    
    $result = mysqli_query($conn, $sql);
    $users = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_free_result($result);
    mysqli_close($conn);
?>