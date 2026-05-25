<html>
    <head>
        <title> Cadastro </title>
    </head>
<?php 
    $servidor = "localhost"; 
    $usuario = "root"; 
    $senha = "usbw"; 
    $banco = "agenda";
    $conexao = mysqli_connect($servidor, $usuario, $senha, $banco); 

    if(isset($_REQUEST["nome"])){
        $nomes = $_REQUEST["nome"];
        $telef = $_REQUEST["tel"];
        $email = $_REQUEST["email"];
    
        $sql = "INSERT INTO contatos (nome, tel, email)
        VALUES ('$nomes', '$telef', '$email')";

        if (mysqli_query($conexao, $sql)){
            echo "Contato inserido com sucesso!";
        } else{
            echo "Erro: " . mysqli_error($conexao);
        }  
    }

    // Listando dados da tabela
    $sql = "SELECT * FROM contatos"; 
    $resultado = mysqli_query($conexao, $sql); 
    while ($linha = mysqli_fetch_assoc($resultado)) { 
        echo "ID: " . $linha['idcont'] . "<br>"; 
        echo "Nome: " . $linha['nome'] . "<br>"; 
        echo "Telefone: " . $linha['tel'] . "<br>"; 
        echo "Email: " . $linha['email'] . "<br>"; 
    } 
?> 

    <body>
        <form action="banco.php">
            Nome: <br>
            <input type="text" name="nome"> <br>
            Telefone: <br>
            <input type="text" name="tel"> <br>
            E-Mail: <br>
            <input type="text" name="email"> <br>
            <input type="submit" value="Incluir"> <br>
        </form>
    </body>
</html>