<html>
    <head>
        <title> Cadastro </title>
    </head>
<?php 
    // Faz a conexão com o SQL
    function conectaBD($banco){
        $servidor = "localhost";
        $usuario = "root";
        $senha = "usbw";
        $banco = $banco;
        $conexao = mysqli_connect($servidor, $usuario, $senha, $banco);
        return $conexao;
    }

    // Rotina para inclusão de um registro
    function incluirReg($nome, $tel, $email) {
        $con = conectaBD("Agenda");
        $sql = "INSERT INTO contatos ($nome, tel, email)
        VALUES ('$nome', '$tel', '$email')";
        $flag = true;
        if (mysqli_query($con, $sql)) {
            echo "Contato inserido com sucesso!";
        } else {
            echo "Erro: " . mysqli_error($conexao);
            $flag = false;
        }

        // Fechando o banco
        if ($flag){
            $con.close();
        }
    }

    function deletarReg($id) {
        $con = conectaBD("Agenda");
        $sql = "DELETE FROM contatos WHERE ";
    }

    // Listando dados da tabela
    function listar() {
        $con = conectaBD("Agenda");
        $sql = "SELECT * FROM contatos"; 
        $resultado = mysqli_query($conexao, $sql); 
        while ($linha = mysqli_fetch_assoc($resultado)) { 
            echo "ID: " . $linha['idcont'] . "<br>"; 
            echo "Nome: " . $linha['nome'] . "<br>"; 
            echo "Telefone: " . $linha['tel'] . "<br>"; 
            echo "Email: " . $linha['email'] . "<br>"; 
        } 

        $con.close();
    }

    // Lista as informações do banco de dados
    listar();

    if (isset($_REQUEST["nome"])) {
        $opc = $_REQUEST["opc"];
        $nomes = $_REQUEST["nome"];
        $telef = $_REQUEST["tel"];
        $email = $_REQUEST["email"];

        if ($opc == "inc"){
            incluirReg($nomes, $telef, $email);
            listar();
        }
        if ($opc == ""){
        
        }
    }
    
    // Verifica se é a primeira vez entrando no banco e faz um INSERT no banco de dados
    if(!empty($_REQUEST)) {
        
    
        $sql = "INSERT INTO contatos (nome, tel, email)
        VALUES ('$nomes', '$telef', '$email')";

        if (mysqli_query($conexao, $sql)){
            echo "Contato inserido com sucesso!";
        } else{
            echo "Erro: " . mysqli_error($conexao);
        }  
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