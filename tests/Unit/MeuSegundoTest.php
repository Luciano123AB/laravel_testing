<?php

test("O meu segundo teste", function() {

    $name = "Joao";

    expect($name)->toBeString($name);
});
