<?php

beforeEach(function () {
    $this->number01 = 10;
    $this->number02 = 20;
});

describe("Testes com hooks", function () {
    it("test 1", function () {
        expect($this->number01)->toBe(10);
    });

    it("test 2", function () {
        expect($this->number02)->toBe(20);
    });
});

afterEach(function () {
    unset($this->number01);
    unset($this->number02);
});