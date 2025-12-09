<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }
    body{
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        flex-direction: column;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
    }
    h1{
        color: #333;
        text-align: center;
        margin-bottom: 20px;
        padding: 10px;
        max-width: 400px;
        font-size: 24px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    p{
        font-size: 16px;
        opacity: 0.8;
        line-height: 1.5;
    }
    form{
        display: flex;
        flex-direction: column;
        width: 355px;
        background: #fff;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
       margin: 20px 0;
       animation: fadeIn 1s ease-in-out;
       gap: 3px; 
       padding-bottom: 30px;
    }
    label{
        font-weight: bold;
        color: #333;
        font-size: 17px;
        display: block;
        align-items: center;
        gap: 5px;
        margin-top: 25px;
    }
    input[type="text"]{
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 7px;
        font-size: 14px;
        transition: border-color 0.3s;
        background: #f9f9f9;
        border-color: #ddd;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
    }
    input[type="submit"]{
        padding: 10px;
        border: none;
        border-radius: 7px;
        font-size: 16px;
        background: linear-gradient(to right, #2575fc);
        color: white;
        cursor: pointer;
        transition: 0.3s;
        font-weight: bold;
        cursor: pointer;
        margin-top: 10px;
        letter-spacing: 1px;
    }
    input[type="submit"]:hover{
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(37, 117, 252, 0.4);
    }
    input[type="submit"]:active{
        transform: scale(0.95);
    }
    @keyframes slideup {
        from {
            transform: translateY(20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    @media(max-width: 600px){
        body{
            padding: 10px;
        }
        form{
            width: 100%;
            padding: 15px;
        }
    }
    @media(max-width: 400px){
        h1{
            font-size: 20px;
        }
        label{
            font-size: 15px;
        }
        input[type="text"]{
            font-size: 12px;
        }
        input[type="submit"]{
            font-size: 14px;
        }
    }
</style>
<body>
    <h1>Welcome to my Form</h1>
    <p>Please fill in the information below:</p>
    <form action="" method="post">
        <label for="firstname">First name:</label><br>
        <input type="text" id="firstname" name="firstname" required><br>
        <label for="lastname">Last name:</label><br>
        <input type="text" id="lastname" name="lastname" required><br>
        <label for="email">Email:</label><br>
        <input type="text" id="email" name="email" required><br><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = htmlspecialchars($_POST['firstname']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $email = htmlspecialchars($_POST['email']);
}
?>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydatabase";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>