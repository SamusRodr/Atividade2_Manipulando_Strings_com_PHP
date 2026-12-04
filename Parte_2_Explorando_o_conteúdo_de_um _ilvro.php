<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt?utm_source=chatgpt.com");
mb_convert_encoding($livro, "UTF-8", "UTF-8");

$bytes = strlen($livro);
$caracteres = mb_strlen($livro);
$linhas = substr_count($livro, "\n");
$alice = substr_count($livro,"Alice"); //Conta a quantidade de vezes q o nome alice aparece

echo $livro;

print "O livro tem $bytes bytes e $caracteres caracteres e $linhas linhas\n\n"; //A o pq do numero de bytes ser diferente dos de caracteres é pq o numero de bytes podem variar dependendo do caractere. EX: a = 1 byte á = 2 bytes
print "O nome 'Alice' aparece $alice vezes\n\n\n\n";


print "TESTES AVULSOS: \n\n";

print "O nome 'Alice' (em minusculo) aparece ". substr_count($livro, "alice") . " vezes";

$livro = strtolower($livro);

print "\n\nMas quando o livro está totalmente em letras minúsculas o nome Alice(em minúsculo) aparece " . substr_count($livro, "alice") . " vezes";
 // Antes nao aparecia nenhuma vez por causa q no portugues nome sempre esta em letra maiuscula e tendo em vista que é um livro escrito e traduzido por profissionais seria bem improvavel de eles errarem essa regra básica.
 // Mas quando deixa o livro totalmente em letra minúscula o numero de vezes em que o nome 'Alice' em minúsculo aparece o mesmo número de vezes q aparece o nome de forma escrita normal aparece no livro.
