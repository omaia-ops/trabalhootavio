<?php
include("conecta.php");
$nome=$_POST['nome'];
$endereco=$_POST['endereco'];
$cpf=$_POST['cpf'];
$telefone=$_POST['telefone'];
$email=$_POST['email'];

mysqli_query($conexao,"INSERT INTO `livros`(`id_cliente`, `nome`, `endereco`, `cpf`, `telefone`, `email`) VALUES (default, '$nome','$endereco','$cpf','$telefone','$email')");

if($_POST){
header("location:CadCli.php");
}
?>