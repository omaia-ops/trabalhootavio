<?php
$host="localhost";
$usuario="root";
$senha="";
$nomedobanco="livraria";

$conexao=mysqli_connect($host,$usuario,$senha,$nomedobanco);

if($conexao){
    echo "Conectando ao Banco.";
}else{
    echo "Falha na Conexão com o Banco.";
}
?>