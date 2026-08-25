<?php 
namespace Salva\Projecto01Listar\Models;
use Salva\Projecto01Listar\Config\DataBase;
use PDO;

class TarefaModel{
    private $DataBase; // OBJECTO
    private $conexao; // CONEXAO 

    public function  __construct(){

        $this->DataBase = new DataBase;
        $this->conexao = $this->DataBase->conectar();

    }

    public function buscarTarefa(){

        $sql = "SELECT * FROM listar_tarefas ";
        $stm = $this->conexao->prepare($sql);
        $stm->execute();
        $tarefas = $stm->fetchAll(PDO::FETCH_ASSOC);
        
        return $tarefas;
    }

    public function buscarUmaTarefa($id){
        $sql = "SELECT * FROM listar_tarefas WHERE id = :id";
        $stm = $this->conexao->prepare($sql);
        $stm->bindParam(":id", $id, PDO::PARAM_INT);
        $stm->execute();
        return $stm->fetch(PDO::FETCH_ASSOC);

    }

    public function actualisarDados($nome, $descricao, $statuto, $id){
        $sql = "UPDATE listar_tarefas
        SET nome = :nome, descricao = :descricao, statuto = :estatuto
        WHERE id = :id";

        $stm =$this->conexao->prepare($sql);

        return $stm->execute([
            ':nome' => $nome ,
            ':descricao' => $descricao,
            ':estatuto' => $statuto,
            ':id' => $id
        ]);

    }

    public function deleteTarefa($id){
        $sql = "DELETE FROM listar_tarefas WHERE id = :id";
        $stm = $this->conexao->prepare($sql);
        $stm->bindParam(":id", $id, PDO::PARAM_INT);

        return $stm->execute();

    }
}