<?php
if(isset($_GET ['nome']) && isset($_GET['idade'])){
    $nome = htmlspecialchars($_GET ['nome']);
    $idade = htmlspecialchars($_GET ['idade']);
    $email = htmlspecialchars($_GET ['e-mail']);
    echo "Olá, seja bem-vindo $nome, você tem $idade anos, seu e-mail é $email ";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu formulario</title>
</head>
<body>
    <h2>Exemplo de formulario</h2>
    <form action="formularios.php">
        <label for="nome">Seu nome</label>
        <input type="text" id="nome" name="nome">
        <label for="text">Idade</label>
        <input type="text" id="idade" name="idade">
        <label for="email">Email</label>
        <input type="e-mail" id="e-mail" name="e-mail">
        <button type="submit">Enviar</button>
    </form>   


</body>
</html>