<?php
    $choix = $_GET['choix'];
    $page = 'page2';

    if ($choix == 'combat') {
        $page_title = "COMBAT CONTRE LE GARDIEN DES YAOURTS";
        $story_text = "Le Gardien des Yaourts Périmés te lance des boules de moisissure ! Esquive et contre-attaque avec ta fourchette légendaire.";
    } 
    else if ($choix == 'negociation') {
        $page_title = "NÉGOCIATION AVEC LE FROMAGE OUBLIÉ";
        $story_text = "Le Fantôme du Fromage Oublié te raconte sa vie. Il était autrefois un camembert fier, mais on l'a oublié... pendant trois ans.";
    } 
    else {
        $page_title = "FUITE HÉROÏQUE";
        $story_text = "Tu cours vers le placard à biscuits, mais le sol est piégé ! Un faux pas et... BOUM ! Une explosion de miettes.";
    }

    include 'templates/layout.phtml';
?>