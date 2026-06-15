<?php

    $servidor = "localhost";
    $nomeBanco = "carros";
    $usuarioBanco = "root";
    $senhaBanco = "";   

    $opcoesPDO = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

    $conexao = new PDO(
        "mysql:host=$servidor;dbname=$nomeBanco",
        $usuarioBanco,
        $senhaBanco,
        $opcoesPDO
    );


function Cadastrar($id, $modelo, $ano, $preco, $cor){


    $marcaId = $id;
    $modelo = $modelo;
    $ano = $ano;
    $preco = $preco;
    $cor = $cor;

    $sqlInserir = "
        INSERT INTO carros
        (marca_id, modelo, ano, preco, cor)
        VALUES
        (?, ?, ?, ?, ?)
    ";

    $comandoSQL = $conexao->prepare($sqlInserir);

    $comandoSQL->execute([
        $marcaId,
        $modelo,
        $ano,
        $preco,
        $cor
    ]);

    echo "Carro cadastrado com sucesso!";
}

$query = "
    SELECT
        carros.id,
        marcas.nome AS marca,
        carros.modelo,
        carros.ano,
        carros.preco,
        carros.cor
    FROM carros
    INNER JOIN marcas
        ON carros.marca_id = marcas.id";

function LerTudo($query)
{

    $sqlConsulta = $query

    $resultadoConsulta = $conexao->query($sqlConsulta);

    $listaCarros = $resultadoConsulta->fetchAll();

    return $listaCarros;

}


// CONSULTA UM CARRO ESPECÍFICO
  /*  $idCarro = 1;

    $sqlConsulta = "
        SELECT *
        FROM carros
        WHERE id = ?
    ";

    $comandoSQL = $conexao->prepare($sqlConsulta);

    $comandoSQL->execute([$idCarro]);

    $carroEncontrado = $comandoSQL->fetch();

    echo "<hr>Modelo: " . $carroEncontrado['modelo'];

    */

function Atualizar($conexao, $id, $modelo, $ano, $preco, $cor)
{

    $sqlAtualizar = "
        UPDATE carros
        SET
            modelo = ?,
            ano = ?,
            preco = ?,
            cor = ?
        WHERE id = ?
    ";

    $comandoSQL = $conexao->prepare($sqlAtualizar);

    $sucesso = $comandoSQL->execute([
        $modelo,
        $ano,
        $preco,
        $cor,
        $id
    ]);

    if ($sucesso) {
        echo "Carro atualizado com sucesso!<br>";
    } else {
        echo "Erro ao atualizar o carro.<br>";
    }
}


function Deletar($conexao, $id)
{
    
    $sqlExcluir = "
        DELETE FROM carros
        WHERE id = ?
    ";

    $comandoSQL = $conexao->prepare($sqlExcluir);

    $sucesso = $comandoSQL->execute([$id]);

    if ($sucesso) {
        echo "Carro removido com sucesso!<br>";
    } else {
        echo "Erro ao remover o carro.<br>";
    }
}


//consultaid, cadastrar, alterar e excluir
?>