<?php

function outer(){
    function inner(){
        function inner2(){
            echo "inner 2 function ";

        }
        inner2();
        

        echo "inner function";
    }
    echo "outer ";
    function outer2(){
        echo "pouter 2";
    }
    inner();
    outer2();
}

outer();
?>