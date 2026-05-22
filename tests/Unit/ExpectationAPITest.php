<?php

describe("Test expectation function (API)", function () {
    it("tests the toBe() function", function () {
        
        $value = 10;

        //Valida se o valor é 10:
        expect($value)->toBe(10);

        //Valida se o valor é inteiro e é igual a 10:
        expect($value)
            ->toBeInt(10)
            ->toBe(10);
    });

    it("tests the toBeTrue() and toBeFalse() functions", function () {
        
        $value01 = true;
        $value02 = false;

        //Valida se o valor é true:
        expect($value01)->toBeTrue();
        //Valida se o valor é false:
        expect($value02)->toBeFalse();
    });

    it("tests the toBeNull() function", function () {
        
        $value = null;

        //Valida se o valor é null:
        expect($value)->toBeNull();
    });

    it("tests the toBeEmpty() function", function () {
        
        $value = "";

        //Valida se o valor é vazio:
        expect($value)->toBeEmpty();
    });

    it("tests the toBeArray() function", function () {
        
        $value = [];

        //Valida se o valor é array:
        expect($value)->toBeArray();
    });

    it("tests the toBeIn() function", function () {
        
        $value = 10;
        $values = [10, 20, 30];

        //Valida se o valor é array:
        expect($value)->toBeIn($values);
    });

    it("tests the toBeJson() function", function () {
        
        $value = '{"name":"joao"}';

        //Valida se o valor é um json válido:
        expect($value)->toBeJson();
    });

    it("tests the toBeMatch() function", function () {
        
        $value = "Hello World";

        //Valida se o valor bate certo com a espressão regular:
        expect($value)->toMatch("/Hello World/");
    });

    it("tests the toBeUppercase() function", function () {
        
        $value = "WORLD";

        //Valida se o valor está todo em maiúsculas:
        expect($value)->toBeUppercase();
    });
});