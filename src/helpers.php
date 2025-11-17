<?php 

if(!function_exists("inr")){
    function inr($amount){
        return "₹ ". number_format($amount, 2);
    }
}