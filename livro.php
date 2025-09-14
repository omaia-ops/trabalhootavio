<?php
include("conecta.php");
$titulo=$_POST['titulo'];
$autor=$_POST['autor'];
$categoria=$_POST['categoria'];
$editora=$_POST['editora'];
$n_paginas=$_POST['n_paginas'];

mysqli_query($conexao,"INSERT INTO `livros`(`id_livro`, `titulo`, `autor`, `categoria`, `editora`, `n_paginas`) VALUES (default, '$titulo','$autor','$categoria','$editora','$n_paginas')");

if($_POST){
header("location:CadLivro.php");
}
?>