<?php

require_once("modelo/CartaPokemon.php");

function espacamento(){
   echo "\n-------------------------------\n";
   sleep(1);
   echo "-------------------------------\n \n";
}

function pontinhos()
{
   echo".";
   sleep(1);
   echo".";
   sleep(1);
   echo".";
   sleep(1);
}


$pokedex = array();

$tentativas = 3;

$pontuação = 0;

$maiorPontuação = 0;

//CRIAÇÃO DOS OBJETOS
$rolycoly = new CartaPokemon(
   "rolycoly",
    "rocky",
   "On sunny days, Rolycoly will come out onto grassy plains and roll around. Then it will eat the grass that gets tangled in its wheel-like leg.",
   "Geração VIII"
   );

   array_push($pokedex,$rolycoly);
$feebas = new CartaPokemon(
   "feebas",
   "water",
   "This tough Pokémon is perfectly fine even in dirty water. However, due to its ragged, shabby appearance, it isn’t popular.",
   "Geração III"
);

array_push($pokedex,$feebas);

$fraxure = new CartaPokemon(
   "fraxure",
   "dragon",
   "Because its tusks don’t grow back once they break, this Pokémon apparently won’t use them unless truly necessary.",
   "Geração V"
);

array_push($pokedex,$fraxure);


$cherrim = new CartaPokemon(
   "cherrim",
   "grass",
   "As a bud, it barely moves. It sits still, placidly waiting for sunlight to appear.",
   "Geração IV"
);

array_push($pokedex,$cherrim);

$stufful = new CartaPokemon(
   "stufful",
   "normal, fight",
   "Its fluffy fur is a delight to pet, but carelessly reaching out to touch this Pokémon could result in painful retaliation.",
   "Geração VII"
);

array_push($pokedex,$stufful);

$archeops = new CartaPokemon(
   "archeops",
   "flying, rock",
   "It needs a running start to take off. If Archeops wants to fly, it first needs to run nearly 25 mph, building speed over a course of about 2.5 miles.",
   "Geração V"
);

array_push($pokedex,$archeops);

$dreepy = new CartaPokemon(
   "dreepy",
   "dragon, ghost",
   "In the evening, groups of Dreepy will fly at high speeds over the ocean and poke at Pokémon in the water for fun.",
   "Geração VIII"
);

array_push($pokedex,$dreepy);

//PROGRAMA PRINCIPAL
espacamento();
echo"Bem vindo ao jogo \"VOCÊ POKEDEX\" \n";
sleep(2);
espacamento();
echo "surgiram 7 pokemons aleatorios de todas as gerações de pokemons e depois iremos sortear 1 para que você adivinhe.\n";
echo "você tera 3 tentativas por cada pokemon\n";
sleep(2);

$pokemonEscolhido = $pokedex[array_rand($pokedex)];

do{
espacamento();
echo("
         MENU
1-CONSULTAR POKEMONS LIBERADOS
2-DAR PALPITE
3-RECEBER DICAS
4-VER PONTUAÇÃO E VIDAS
0-SAIR
");
$opcao = readline("opção: ");
espacamento();
switch($opcao)
{
   case 0:
      echo"Espero que tenha se divertido sendo por um dia uma pokedex.=)";
      break;
      
      case 1:
         foreach($pokedex as $pokemon)
         {
            espacamento();
            sleep(2);
            echo $pokemon;
         }
      break;
      
      case 2;
      
         echo $pokemonEscolhido->getNome();
            $resposta = readline("qual o seu palpite? ");
            if($resposta == $pokemonEscolhido->getNome() )
            {
               echo("você ganhou!! o pokemon é\n");
               pontinhos();
               $pontuação += rand(30, 50) * $tentativas;
               echo $pokemonEscolhido . $pokemonEscolhido->getDescricao();

               echo "\nsua pontuação atual é " . $pontuação . "\n";
               echo "Gostaria de outra tentativa?\n";
               $novaTentativa = readline("(s/n): ");
               if($novaTentativa == "s")
               {
                  $pokemonEscolhido = $pokedex[array_rand($pokedex)];
                  echo "Novo pokemon escolhido boa sorte!\n";
                  
                  $tentativas = 3;
                  break;
               }else
               echo "pontuação final é " . $pontuação . "\n" . "Espero que tenha se divertido sendo uma pokedex. te vejo outro dia.";
               $opcao = 0;
               break;
               
            }else
            echo("você errou... tente novamente\n");
            $tentativas -= 1;

            if($tentativas == 0)
            {
               echo "Você perdeu o jogo... gostaria de outra tentativa?\n";
               $novaTentativa = readline("(s/n): ");
               if($novaTentativa == "s")
               {
                  $pokemonEscolhido = $pokedex[array_rand($pokedex)];
                  echo "seus pontos serão rezetados, porem sua maior pontuação sera preservada.\n";
                  
                  if($maiorPontuação < $pontuação)
                  {
                     $maiorPontuação = $pontuação;
                  }

                  echo "Novo pokemon escolhido boa sorte!\n";
                  $tentativas = 3;
                  break;
               }else
               break;
            }

            break;
      case 3:
         echo "o tipo do pokemon sorteado é " . $pokemonEscolhido->getTipo() . "\n";
         break;
      
      case 4:
         echo "pontuação: " . $pontuação . "\n" . "tentativas restantes: " . $tentativas . "\n";
         
      
}
}while($opcao != 0);


//TESTES DE COMANDOS 

//Para sortear itens de uma lista em PHP, utiliza-se a função shuffle(). Essa função embaralha os elementos de um array de forma aleatória, modificando o array original.



      // $lista = array("maçã", "banana", "laranja", "uva", "morango");
      // shuffle($lista);

      // // Imprime a lista embaralhada
      // print_r($lista);



      // $numeros = range(1, 10); // Cria um array de 1 a 10
      // shuffle($numeros); // Embaralha o array
      // print_r($numeros); // Exibe o array embaralhado



// Se você precisa selecionar apenas alguns itens aleatórios da lista sem alterar a lista original, pode usar a função array_rand(). Ela retorna as chaves dos elementos selecionados aleatoriamente.



      // $lista = array("maçã", "banana", "laranja", "uva", "morango");
      // $chaves_aleatorias = array_rand($lista, 2); // Seleciona 2 itens aleatórios

      // // Imprime os elementos selecionados
      // foreach($chaves_aleatorias as $chave) {
      //   echo $lista[$chave] . "<br>";
      // }

      // // Imprime a lista original
      // print_r($lista);




// //Para selecionar um único item aleatório, você pode usar array_rand() com um único parâmetro:
// $lista = array("maçã", "banana", "laranja", "uva", "morango");
// $chave_aleatoria = array_rand($lista); // Seleciona 1 item aleatório

// // Imprime o elemento selecionado
// echo $lista[$chave_aleatoria];

// // Imprime a lista original
// print_r($lista);
