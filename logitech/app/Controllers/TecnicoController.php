<?php
declare(strict_types=1);

namespace App\Controllers;

class TecnicoController{
    public function index():void{
        echo "<h2>LogiTech Sistemas - Listagem de Tecnicos</h2>";
        echo "<h2> <p>Rota Padrão adicionada com Sucesso!!</p>";
    }

    public function perfil(string $id='0') :void{
        echo "h2>Exibindo Tecnico: #{$id}</h2>";
    }
}
?>