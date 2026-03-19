<?php
    function limiteQrPorPlan($plan){
        return match($plan){
            'free' => 5,
            'pro' => 999999,
            'enterprise' => 999999,
            default => 0
        };
    }
?>