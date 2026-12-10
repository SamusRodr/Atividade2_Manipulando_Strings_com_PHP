<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt?utm_source=chatgpt.com");
mb_convert_encoding($livro, "UTF-8", "UTF-8");

$bytes = strlen($livro);
$caracteres = mb_strlen($livro);
$linhas = substr_count($livro, "\n");

echo $livro;

print "O livro tem $bytes bytes e $caracteres caracteres e $linhas linhas\n\n"; //A o pq do numero de bytes ser diferente dos de caracteres é pq o numero de bytes podem variar dependendo do caractere. EX: a = 1 byte á = 2 bytes

$livro = strtolower($livro);
print "O número de palavras q usam o sufixo 'mente' é de " . substr_count($livro, "mente\n\n");

$palavras = ["rei", "gato", "a"];

foreach($palavras as $palavra) {

    //Usando o substr_count:
    $contador1 = substr_count($livro, $palavra);

    //Usando o preg_match_all:
    
    $contador2 = preg_match_all('/\b' . $palavra . '\b/u', $livro, $resultado);
    
    print "Palavra: '$palavra'\n";
    print "No substr_count '$palavra' aparece $contador1 vezes\n";
    print "No preg_match_all '$palavra' $contador2 vezes\n\n"; 
     
    //O resultado é diferente pq o substr_count conta o quanto de vezes o 'a' aparece inclusive dentro das palavras enquanto o preg_match_all conta o quanto de vezes q a palavra 'a' aparece isoladamente
}
