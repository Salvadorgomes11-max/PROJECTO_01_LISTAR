<?php 
namespace Salva\Projecto01Listar\Controllers;

use Salva\Projecto01Listar\Models\TarefaModel;

class TarefaController{
    Private $Model;

    public function  __construct(){
        $this->Model = new TarefaModel;
    }


    public function listarTarefa(){
        $tarefas = $this->Model->buscarTarefa(); // recebi os dados do model 
        $umaTarefa = null;
        require_once __DIR__ . "/../Views/Listar.php"; //devo enviar para a pagina 
        
    }

    public function opdateTarefa($id){
        

            $tarefas = $this->Model->buscarTarefa(); // obter dados de todas tarefas 
            $umaTarefa = $this->Model->buscarUmaTarefa($id); // obter dados de uma tarefa
        
            require_once __DIR__ . "/../Views/Listar.php";
            
        

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            $nome = $_POST["name"]; // guardar na variavel 
            $descricao = $_POST["descricao"]; // guardar na variavel 
            $statuto = $_POST["Statuto"]; // guardar na variavel 

            $dadosActualisados = $this->Model->actualisarDados($nome, $descricao, $statuto, $id); // Enviar para Model

            if($dadosActualisados){
               header("Location: /PROJECTO_01_LISTAR/");
               exit; 
            } else {
                echo "Erro ao actualisar";
            }
        }
        
    }

    public function eliminarTarefa($id){
        $eliminarTarefa = $this->Model->deleteTarefa($id);

        if($eliminarTarefa){
           header("Location: /PROJECTO_01_LISTAR/");
           exit;
        } else {
            echo "Erro ao Eliminar a tarefa";
        }
        
    }
}