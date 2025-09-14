<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="cadlivro.css">
</head>
<body>
    <center>
    <div class="container-livro">
      <p>Cadastre-se O Livro Escolhido Aqui!</p>
    </div>
    </center>

    <form method="POST" action="livros.php">
        <label for ="text">Título:</label>
        <input type="text" id="titulo" name="titulo" required><br>
        <label for="text">Autor:</label>
        <input type="text" id="autor" name="autor" required><br>

        <label for="text">Categoria:</label>
        <select name="categoria" id="categoria" riquered>
            <option disabled selected>Seleciona Uma das Categorias!</option>
            <option value="Romance">Romance</option>
            <option value="Ficcao">Ficção</option>
            <option value="Terror">Terror</option>
            <option value="Fantasia">Fantasia</option>
            <option value="Tecnicos">Técnico</option>
            <option value="Infantil">Infantil</option>
            <option value="Aventura">Aventura</option>
            <option value="Auto-Ajuda">Auto-Ajuda</option>

        </select>


        <label for="text">Editora:</label>
        <input type="text" id="editora" name="editora" required><br>
        <label for="text">Número de Páginas:</label>
        <input type="number" id="n_paginas" name="n_paginas" required><br>
        <br>
        <center>
        <input type="submit" value="Registrar" name="Registrar"></a>
        </center>
    </form>
</body>
</html>