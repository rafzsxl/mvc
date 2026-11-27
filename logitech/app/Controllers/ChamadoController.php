<?php
declare(strict_types=1);

namespace App\Controllers;


class ChamadoController{
    public function index():void{
        echo "<h2>LogiTech Sistemas - Listagem de Chamados</h2>";
        echo "<h2> <p>Rota Padrão adicionada com Sucesso!!</p>";
    }

    public function criar():void{
        echo "<h2>Formulário para Chamado</h2>";
    }

    public function exibir(string $id='0') :void{
        echo "h2>Exibindo chamado: #{$id}</h2>";
    }
}
?>