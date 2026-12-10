<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt?utm_source=chatgpt.com");
mb_convert_encoding($livro, "UTF-8", "UTF-8");
//13. Conte quantas vezes cada um dos seguintes personagens é citado no livro:
$personagens = [];

$personagens['chapeleiro'] = mb_substr_count($livro, "Chapeleiro");
$personagens['coelho'] = mb_substr_count($livro, "Coelho");
$personagens['gato'] = mb_substr_count($livro, "Gato");
$personagens['lagarta'] = mb_substr_count($livro, "Lagarta");
$personagens['duquesa'] = mb_substr_count($livro, "Duquesa");
$personagens['lebre'] = mb_substr_count($livro, "Lebre");
$personagens['grifo'] = mb_substr_count($livro, "Grifo");
$personagens['tartaruga'] = mb_substr_count($livro, "Tartaruga");

arsort($personagens);

echo str_pad("|\tPERSONAGEM", 20);
echo str_pad("QUANTIDADE", 17) . "|";
echo "\n";


foreach ($personagens as $nome => $quantidade) {
    echo "|\t" . str_pad($nome, 20);
    echo str_pad(number_format($quantidade, 0, ',', '.'), 15) . "|";
    echo "\n";
}
//14. Identifique qual é a maior palavra presente no livro, considerando a quantidade de letras.
$palavras = preg_split('/\s+/', $livro);
$maiorPalavra = " ";

foreach ($palavras as $palavra) {
    if (mb_strlen($palavra) > mb_strlen($maiorPalavra)) {
        $maiorPalavra = $palavra;
    }
}

echo "\n\nMaior palavra: " . $maiorPalavra;
echo "\nQuantidade de letras: " . mb_strlen($maiorPalavra);

//15. Analise a pontuação do livro: ele é mais exclamativo ou interrogativo? Conte a quantidade de pontos de exclamação (!) e de interrogação (?) e compare os resultados.
$exclamacao = substr_count($livro, "!");
$interrogacao = substr_count($livro, "?");

echo "\n\nPontos de exclamação: " . $exclamacao . "\n";
echo "Pontos de interrogação: " . $interrogacao . "\n";

if ($exclamacao > $interrogacao) {
    echo "O livro eh mais exclamativo";
} else  {
    echo "O livro eh mais interrogativo";
} 
