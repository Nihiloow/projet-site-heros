<?php

$action = $_GET['action'];
$page = 'page3';

if ($action == 'duel') {
    $page_title = "LE PASSAGE SECRET";
    $story_text = "Le Gardien des Yaourts Périmés, vaincu, t'avoue : 'Derrière moi, il y a... le Micro-Onde Ancestral !' Mais attention, il est gardé par le Dragon des Surgelés.";
} 
else if ($action == 'pain') {
    $page_title = "L'AMI FROMAGE";
    $story_text = "Le Fantôme du Fromage Oublié, touché par ton geste, devient ton allié. 'Ensemble, nous pouvons affronter le terrible Dragon des Surgelés !'";
} 
else {
    $page_title = "LA SALLE DU MICRO-ONDE";
    $story_text = "Tu arrives dans la salle du Micro-Onde Ancestral. Le Dragon des Surgelés te regarde, suspicieux. 'Qui ose pénétrer dans mon domaine ?'";
}

include 'templates/layout.phtml';

?>