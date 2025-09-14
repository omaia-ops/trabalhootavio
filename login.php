<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST['usuario']) && !empty($_POST['senha'])) {

        include('conecta.php');
        $usuario = $_POST['usuario'];
        $senha = $_POST['senha'];

        $dados = mysqli_query($conexao, "SELECT * FROM `usuario` WHERE `login`='$usuario'");

        while ($item = mysqli_fetch_array($dados)) {


            if (password_verify($senha,$item['senha'])){
                echo "<br> A senha digitada está correta!!";
                header("location:menu.php");
            } else {
                echo "<br> Usuário ou Senha Inválidas!!";
            }
        }
    }
}

?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css"
        integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/61b248fb6c.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="login.css">
</head>

<body>
    
    <div class="container" style="margin-top: 15%;">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="card">

                    <div class="card-header text-center">
                        <h1>Login</h1>
                    </div>

                    <div class="card-body">

                        <form action="" method="post">
                            <fieldset>
                                <div class="form-group">
                                    <label form="usuario">Usuário</label><br>
                                    <input type="text" name="usuario" required class="form-control">
                                </div>
                                <div class="form-group">
                                    <label form="senha">Senha</label><br>
                                    <input type="password" name="senha" required class="form-control">
                                </div>
                                <input type="submit" value="Login" name="cadastrar" class="btn btn-sucess btn-block">

                                <div class="text-center"></div>

                                <center>
                                    <a href="cadastrar.php">Cadastrar-se</a>
                                </center>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

    <script>
        const $aviso = document.querySelector(".alerta");
        if ($aviso) {
            setTimeout(() => {
                $aviso.remove();
            }, 2000);
        }
    </script>

    </script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous">
    </script>
</body>

</html>