<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt?utm_source=chatgpt.com");
mb_convert_encoding($livro, "UTF-8", "UTF-8");

$exclamacao = substr_count($livro, "!");
$interrogacao = substr_count($livro, "?");

echo "Pontos de exclamação: " . $exclamacao . "\n";
echo "Pontos de interrogação: " . $interrogacao . "\n";

if ($exclamacao > $interrogacao) {
    echo "O livro eh mais exclamativo";
} else  {
    echo "O livro eh mais interrogativo";
} 
