<?php

    $tipo = $_GET['tipo'];

    $key = 'EStmSd9zXJzUoABZyo9QCzBus1JKh4ZlCkobQbKO4de62GYTUeGNI6FUdeaO';

    if($tipo == 'baneados') {

        $curl = curl_init();

        curl_setopt($curl, CURLOPT_URL, 'http://play.mithrandircraft.es:4000/mithrandircraft/api/v1/first-50-punishments?key='.$key);

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

        $result = curl_exec($curl);

        curl_close($curl);

        echo $result;

    }

    if($tipo == 'curas') {

        $curl = curl_init();

        curl_setopt($curl, CURLOPT_URL, 'http://play.mithrandircraft.es:4000/mithrandircraft/api/v1/priests?key='.$key);

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

        $result = curl_exec($curl);

        curl_close($curl);

        echo $result;

    }

    if($tipo == 'parejas') {

        $curl = curl_init();

        curl_setopt($curl, CURLOPT_URL, 'http://play.mithrandircraft.es:4000/mithrandircraft/api/v1/partners?key='.$key);

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

        $result = curl_exec($curl);

        curl_close($curl);

        echo $result;

    }
	
	if($tipo == 'stats') {

        $curl = curl_init();

        curl_setopt($curl, CURLOPT_URL, 'http://play.mithrandircraft.es:4000/mithrandircraft/api/v1/pvpstats?key='.$key);

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

        $result = curl_exec($curl);

        curl_close($curl);

        echo $result;

    }

?>