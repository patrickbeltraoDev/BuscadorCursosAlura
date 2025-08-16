<?php

    namespace BuscadorCursoAlura;

    use GuzzleHttp\ClientInterface;
    use Symfony\Component\DomCrawler\Crawler;

class Buscador
{
    private $client;
    private $crawler;
    public function __construct(ClientInterface $client, Crawler $crawler)
    {
        $this->client = $client;
        $this->crawler = $crawler;
    }
    public function buscar(string $url): array
    {
        // $resposta = $client->request('GET', 'https://www.alura.com.br/cursos-online-programacao/php');
        // ATRAVÉS DO OBJETO QUE ESTA INSTANCIANDO ESSA CLASSE,
        //ACESSANDO A PROPRIEDADE CLIENTE QUE É UM OBJETO DA CLASSE GUZZLE
        // CONSEGUE ACESSAR UM MÉTODO REQUEST() QUE É NECESSÁRIO PARA REALIZAR UMA REQUISIÇÃO HTTP
        $resposta = $this->client->request("GET", $url);
        $html = $resposta->getBody();

        $this->crawler->addHtmlContent($html);

        $elementoDOM = $this->crawler->filter("span.card-curso__nome");
        $cursos = [];

        foreach ($elementoDOM as $curso) {
            $cursos[] = $curso->textContent;
        }
        return $cursos;
    }
}
