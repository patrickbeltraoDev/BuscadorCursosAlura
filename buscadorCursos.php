<?php

    use BuscadorCursoAlura\Buscador;

    require 'vendor/autoload.php';
    // require 'src/Buscador.php';

    use GuzzleHttp\Client;
    use Symfony\Component\DomCrawler\Crawler;

    // $client = new Client(['verify' => 'C:/PHP 8.4/extras/ssl/cacert.pem'], ["base_uri" => "https://www.alura.com.br/"]);
    $client = new Client(['verify' => 'C:/PHP 8.4/extras/ssl/cacert.pem']);
    $crawler = new Crawler();

    $buscador = new Buscador($client, $crawler);
    $cursos = $buscador->buscar("https://www.alura.com.br/cursos-online-programacao/php");

    foreach ($cursos as $curso) {
        echo $curso . PHP_EOL;
    }
