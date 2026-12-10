<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt?utm_source=chatgpt.com");
mb_convert_encoding($livro, "UTF-8", "UTF-8");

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
