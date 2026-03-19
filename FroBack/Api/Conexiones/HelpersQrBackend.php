<?php
    function getCountryByIP($ip){
        if($ip === '127.0.0.1' || $ip === '::1'){
            return 'Localhost';
        }

        $json = @file_get_contents("http://ip-api.com/json/$ip?fields=country");
        if(!$json) return 'Desconocido';

        $data = json_decode($json, true);
        return $data['country'] ?? 'Desconocido';
    }
?>