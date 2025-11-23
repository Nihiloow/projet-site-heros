<?php
    $fin = $_GET['fin'];
    $page = 'page5';

    if ($fin == 'victoire') {
        $page_title = "VICTOIRE !";
        $story_text = "Félicitations, héros ! Tu as vaincu le Frigo-Donjon et gagné le Sandwich de la Victoire Éternelle. Mais attention... il est à la confiture de cornichons.";
    } 
    else if ($fin == 'special') {
        $page_title = "FIN ALTERNATIVE";
        $story_text = "Le Dragon adore ta pizza ! Vous créez ensemble le premier restaurant 'Dragon & Donjon'. Tu deviens célèbre, mais tu dois cuisiner des pizzas surgelées pour l'éternité.";
    } 
    else {
        $page_title = "ÉCHEC...";
        $story_text = "Tu te réveilles dans ton lit, le ventre vide. Tout ça n'était qu'un rêve ? Non... ton pyjama est couvert de miettes. Le Frigo-Donjon t'a marqué à jamais.";
    }
    include 'templates/layout.phtml';
?>