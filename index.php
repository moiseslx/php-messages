<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensagens</title>
</head>
<body>
    <h1>Escreva sua Mensagem</h1>
    <form action="process.php" method="POST">
        <label for="message">Mensagem:</label><br>
        <input type="text" id="message" name="message" required><br><br>
        <input type="submit" value="Enviar Mensagem">
    </form>
</body>
</html>