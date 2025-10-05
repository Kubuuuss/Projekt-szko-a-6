<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InfoJI</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
<form action="#" method="POST">
    <div id="loginpage"  class="login">
    Login: <br>
    <input type="text" maxlength="15"  name="loginmain" id=""> <br>
    Hasło: <br>
    <input type="password" maxlength="16" name="haslomain" id="">  <br>
    <input type="submit" value="Zarejestruj"> <br>
    <a onclick="Register()" href="#">Jeśli niemasz konta kliknij tutaj</a>
    </div>
    </form>

    <form action="#" method="POST">
    <div id="registerpage" class="register">
    Imię: <br>
    <input type="text" maxlength="20" name="imie" id=""> <br>
    Nazwisko: <br>
    <input type="text" maxlength="20" name="nazwisko" id=""> <br>
    Login: <br>
    <input type="text" maxlength="15" name="login" id=""> <br>
    Hasło: <br>
    <input type="password" maxlength="16" name="haslo" id="">  <br>
    <input type="submit" value="Zarejestruj"> 
    <p name="komunikat"></p>
    </div>
    
</form>

<?php
$login = $_POST["login"];
$haslo = $_POST["haslo"];
$imie = $_POST["imie"];
$nazwisko = $_POST["nazwisko"];
$loginmain = $_POST["loginmain"];
$haslomain = $_POST["haslomain"];
$komunikat = $_POST["komunikat"];

$conn = mysqli_connect("localhost","root","","shop");
if(!$conn){
echo "Błąd połączenia z bazą danych";
};

if($login != null && $haslo != null && $imie != null && $nazwisko != null){
$query = "INSERT INTO  Uzytkownik (imie,nazwisko,login,haslo)
VALUES
('$imie','$nazwisko','$login','$haslo')";
$result = mysqli_query($conn, $query);
}else{
    $komunikat = "Zadne pole nie moze byc puste";
};


$query2 = "SELECT login,haslo FROM Uzytkownik";
$result2 = mysqli_query($conn, $query2);

if ($row = mysqli_fetch_assoc($result2)){
if($loginmain == $row["login"] && $haslomain == $row["haslo"]){

    echo "<script>window.location.href = 'page.php';</script>";
    exit();
 

};
};



mysqli_close($conn);
?>

<script src="script.js"></script>
    
</body>
</html>