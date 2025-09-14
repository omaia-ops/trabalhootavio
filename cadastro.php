<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="cadastro.css">
</head>
<body>
    <center>
    <div class="caixa-especial">
      <p>Cadastre-se Aqui!</p>
    </div>
    </center>

    <form method="POST" action="clientes.php">
        <label for ="text">Nome:</label>
        <input type="text" id="nome" name="nome" required><br>
        <label for="text">Endereço:</label>
        <input type="text" id="endereco" name="endereco" required><br>
        <label for="text">CPF:</label>
        <input type="text" id="cpf" name="cpf" required><br>
        <label for="text">Telefone:</label>
        <input type="text" id="telefone" name="telefone" required><br>
        <label for="text">Email:</label>
        <input type="email" id="email" name="email" required><br>
        <br>
        <a href="/CadLivro.php"><input type="submit" value="Cadastrar" name="Cadastrar"></a>
    </form>
</body>
</html>