<?php

//Vamos indicar que queremos usar uma instância do MainController:
use App\Http\Controllers\MainController;

//Vamos indicar que queremos efetuar um teste ao método index:
test("Estou a testar o MainController|index", function () {

    //Vamos criar uma instância do MainController:
    $mainController = new MainController();
    //Vamos chamar o método index:
    $result = $mainController->index();

    //Vamos verificar se o resultado é uma string:
    expect($result)->toBeString();
    //Vamos verificar se o resultado é igual a "Olá Mundo!":
    expect($result)->toEqual("Olá Mundo!");
});