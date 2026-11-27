<?php 
declare(strict_types=1);

$autoloadPath= __DIR__ . "/../vendor/autoload.php";

if(!file_exists($autoloadPath)){
    http_response_code(500);
    exit('Erro: Execute: "Composer Dump-autoload" para gerar o autoload.php');
}
require_once $autoloadPath;

if(isset($_GET['url'])){
    $url=$_GET['url'];
} else{
    $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH ?? '?');
    if ($url == ''){
        $url = 'chamado/index';
    }
}

$segmentos= explode('/', trim($url, '/'));
// Encontrar o Nome do Controller
$controllerNome = ucfirst($segmentos[0]) . 'Controller';

// Encontrar o Método
$metodo = $segmentos[1] ?? 'index';

// Encontrar os Parametros
$parametros = array_slice($segmentos, 2);

// Encontra o arquivo do controller
$caminhoArquivo = "app\\Controllers\\{$controllerNome}";


// Validações Controller, Classe e  Método
    if(class_exists($caminhoArquivo)){
        $controller = new $caminhoArquivo();
        if(method_exists($controller, $metodo)){
            // Chama o Método passando os parametros da Url Automaticamente
            call_user_func_array([$controller, $metodo], $parametros);
        }else{
            http_response_code(404);
            echo "<h1> Erro 404</h1><p>Ação {$metodo} não encontrado no controller</p>";
        }
        
    }else{
        http_response_code(500);
        echo "<h1>Erro 500</h1><p>Classe {$controllerNome} mal configurado</p>";
    }
?>