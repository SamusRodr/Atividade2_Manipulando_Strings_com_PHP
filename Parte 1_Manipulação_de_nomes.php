<?php
$nome = readline("Diga seu nome completo: ");
$nome_sem_espaco = str_replace(" ", "", $nome);
$primeiro_nome = explode(" ", $nome);

print "\nNome digitado: $nome \n";
print "Nome digitado sem espaços: $nome_sem_espaco \n";
print "Quantidade de caracteres: " . mb_strlen($nome_sem_espaco);
print "\nNome em letras maiúsculas: " . strtoupper($nome);
print "\nNome em letras maiúsculas: " . strtolower($nome);
print "\nPrimeiro nome: " . $primeiro_nome[0];
print "\nNome subistituindo A por @: " . str_replace("a", "@", $nome);
