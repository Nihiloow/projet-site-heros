<?php
    $defi = $_GET['defi'];
    $page = 'page4';

    if ($defi == 'affronter') {
        $page_title = "LE COMBAT FINAL";
        $story_text = "Le Dragon des Surgelés te défie : 'Résous mon énigme ou je te transforme en glace ! Quel est le plat le plus redouté des donjons ?'";
    } 
    else if ($defi == 'partenariat') {
        $page_title = "PARTENARIAT CULINAIRE";
        $story_text = "Le Dragon des Surgelés, séduit par ton idée de partenariat, te propose : 'Cuisinons ensemble ! Mais choisis bien tes ingrédients...'";
    } 
    else {
        $page_title = "L'ÉNIGME DU DRAGON";
        $story_text = "Le Dragon des Surgelés te pose une énigme : 'Je suis chaud et froid à la fois, je réchauffe mais je peux brûler, qui suis-je ?'";
    }
    include 'templates/layout.phtml';
?>