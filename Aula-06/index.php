
<?php
    // ==========> importa a consulta <============
    require_once("conexao.php");
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Banco de dados + php</title>
</head>
<body>
    <div class="consulta">
    <h1>Usuários Cadastrados</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Senha</th>
            <th>Data de Criação</th>
            <th>Editar</th>
            <th>Deletar</th>
        <tr>

<?php
// ==========> Realiza a consulta <============
    $sql = "SELECT * FROM usuarios";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0){
        
        while ($linha = mysqli_fetch_assoc($resultado)){
            echo"<tr>";
            echo"<td>" . $linha['id']. "</td>";
            echo"<td>" . $linha['nome']. "</td>";
            echo"<td>" . $linha['email']. "</td>";
            echo"<td>" . $linha['senha']. "</td>";
            echo"<td>" . $linha['data_criacao']. "</td>";
            $IdUsuario= $linha['id'];
            echo"<td>" . "<a href='edicao.php?id=$IdUsuario'>Editar - </a></td>";
            echo"<td>" . "<a href='deletar.php?id=$IdUsuario'>Deletar </a></td>";
            echo"<tr>";

        }
        
    }
    else{
        echo "dados não encontrados";
    }
    ?>
    </table>
</div>
<div class="cadastro">
    <form action="cadastro.php" method="POST">
        <label for="nome">Nome do usuário:</label>
        <input type=text name="nome" id="nome">
        <br>
        <label for=""email">Email do usuário:</label>
        <input type="email" name="email" id="email">
        <br>
        <label for="senha">Senha do usuário:</label>
        <input type="password" name="senha" id="senha">
        <br>
        <input type="submit" value="Enviar">
    </form>
</div>
    
</body>
</html>
   
