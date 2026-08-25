<?php 

require_once __DIR__ . '/../vendor/autoload.php'; // ligar o composer ao projecto 


$router = new AltoRouter(); // copiado
    $router->setBasePath("/PROJECTO_01_LISTAR");

    //ROTA
    //pagina oficial
    // CRUD
    $router->map('GET','/','Salva\\Projecto01Listar\\Controllers\\TarefaController#listarTarefa','listar'); // listar todas as tarefas 
    $router->map("GET","/eliminar/[i:id]","Salva\\Projecto01Listar\\Controllers\\TarefaController#eliminarTarefa","eliminar"); //eliminar uma tarefa
    $router->map("GET|POST","/actualisar/[i:id]","Salva\\Projecto01Listar\\Controllers\\TarefaController#opdateTarefa","opdate"); //eliminar uma tarefa

    



    $match =  $router->match(); // copiado
 
    
    

    

    // TODO COPIADO 
    if (is_array($match)) { // verifica se a rota existe
        list($controller, $action) = explode("#", $match['target']); // verifica controller e o metudo
        $obj = new $controller(); // e cria a classe controller

       if(is_callable(array($obj, $action))) {
        call_user_func_array(array($obj, $action), $match['params']);
       } // verifica se metudo pode ser chamado

    } else {
        http_response_code(404);
    } 