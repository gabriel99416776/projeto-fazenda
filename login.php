<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="fazenda.css">
    <title>Projeto (nome)</title>
</head>

<body>
    <div class="login-box">
        <h1>Login</h1>

        <form action="backlogin.php" method="POST">

            <div class="text-box">
                <i class="fa-solid fa-user"></i>
                <input type="text" placeholder="CPF:" required name="cpf">
            </div>

            <div class="text-box">
                <i class="fa-solid fa-lock"></i>
                <input type="password" placeholder="Senha:" required name="senha">
            </div>
            <?php if (isset($_GET['erro'])) { ?>
                <div style="color: red; text-align: center; margin-bottom: 10px;">
                    <?php if ($_GET['erro'] == 1) { ?>
                        <p>Email ou Senha Incorretos</p>
                    <?php } ?>
                    <?php if ($_GET['erro'] == 2) { ?>
                        <p>Por favor, preencha todos os campos.</p>
                    <?php } ?>
                </div>
            <?php } ?>
            <input type="submit" value="Entrar" class="btn">
        </form>



    </div>
    <script src="https://kit.fontawesome.com/4692085018.js" crossorigin="anonymous"></script>
</body>

</html>