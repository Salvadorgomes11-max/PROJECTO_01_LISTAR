<?php 
namespace Salva\Projecto01Listar\Config;
use PDO;
use PDOException;

class DataBase{
    public function conectar(){

        try{
            $host = "localhost"; 
            $bdd = "microprojecto";         
            $username = "root";
            $password = "";
           

            $conexao = new PDO("mysql:host=$host; dbname=$bdd", "$username", "$password");
            $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            return $conexao;

        } catch(PDOException $e){
            echo "ERRO na conexao: " . $e->getMessage();
        }
    }
}