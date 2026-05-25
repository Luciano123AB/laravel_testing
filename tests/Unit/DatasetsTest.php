<?php

describe("Testes com datasets", function () {
    
    //Coleção de dados:
    $clients = [
        ['Joao', 18],
        ['Carlos', 25],
        ['Ana', 35]
    ];

    //Teste:
    it("verifies if all clients have name", function ($name, $age) {
        expect($name)->toBeString();
    })->with($clients);

    it("verifies if all clients are adults", function ($name, $age) {
        expect($age)->toBeGreaterThanOrEqual(18)->toBeInt();
    })->with($clients);
});