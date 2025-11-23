# Ensemble des prompts et des réponses en lien avec les IA utilisés dans le projet

## MistralAI :

* Prompt : 

Afin de réaliser un site internet où l'utilisateur est le héros d'une histoire, imagine un court récit que je pourrais utiliser comme thème du site.

Pour plus de précision, l'histoire doit tenir sur un total de 5 pages au maximum, sachant que la première page propose 3 voies différentes.

Pour le scénario, essaye d'imaginer quelque chose d'absurde et humoristique puisque le site est très court.

Je t'impose d'inventer l'histoire autour du thème suivant : Donjon de jeu vidéo.

* Réponse :

Voici un court récit absurde et humoristique, inspiré des donjons de jeu vidéo, où l’utilisateur est le héros. L’histoire tient sur 5 pages, avec 3 choix dès la première page.

Titre : Le Donjon du Déjeuner Perdu

Page 1 : L’Appel du Frigo

Scène : Un donjon sombre, éclairé par la lueur verdâtre d’un frigo ouvert. Des bruits de pas résonnent. Tu es là, en pyjama, une fourchette à la main.

Texte :
« Tu te réveilles en sursaut. Minuit. Ton estomac gronde. Le frigo t’appelle. Mais attention : ce n’est pas un frigo ordinaire. C’est le Frigo-Donjon, gardé par des créatures aussi étranges que tes restes de pizza. »

Choix :

* Affronter le Gardien des Yaourts Périmés (un monstre gluant et acide)
* Négocier avec le Fantôme du Fromage Oublié (il veut juste qu’on se souvienne de lui)
* Tenter une fuite héroïque… vers le placard à biscuits (mais attention aux pièges à miettes)

Page 2 : Le Combat ou la Négociation
(Selon le choix de la page 1)

Si choix 1 :

Scène : Un combat épique contre un yaourt géant, armé d’une cuillère en plastique.

Texte :
« Le Gardien des Yaourts Périmés te lance des boules de moisissure ! Esquive et contre-attaque avec ta fourchette légendaire. »

Choix :

* Frapper avec la fourchette (risque de la casser)
* Lui proposer un duel de date de péremption (il adore ça)

Si choix 2 :

Scène : Un fromage bleu qui pleurniche dans un coin.

Texte :
« Le Fantôme du Fromage Oublié te raconte sa vie. Il était autrefois un camembert fier, mais on l’a oublié… pendant trois ans. »

Choix :

* Lui promettre de le manger (il sera éternellement reconnaissant)
* Lui offrir un morceau de pain (il fond en larmes de joie)

Si choix 3 :

Scène : Un couloir rempli de miettes explosives.

Texte :
« Tu cours vers le placard à biscuits, mais le sol est piégé ! Un faux pas et… BOUM ! Une explosion de miettes. »

Choix :

* Sauter par-dessus les miettes (acrobaties requises)
* Manger les miettes pour les désamorcer (risque d’indigestion)

Page 3 : La Rencontre Inattendue
(Selon les choix précédents, mais toujours absurde)

Exemple (si choix 1 + duel de date) :

Scène : Le yaourt, vaincu, te révèle un passage secret.

Texte :
« Le Gardien des Yaourts Périmés t’avoue : “Derrière moi, il y a… le Micro-Onde Ancestral !” Mais attention, il est gardé par le Dragon des Surgelés. »

Choix :

* Affronter le Dragon des Surgelés (il crache des boules de glace)
* Lui proposer un partenariat culinaire (il adore les nuggets)

Page 4 : L’Épreuve Finale
(Toujours plus absurde)

Exemple (si choix du Dragon) :

Scène : Un dragon en aluminium, crachant des glaçons.

Texte :
« Le Dragon des Surgelés te défie : “Résous mon énigme ou je te transforme en glace ! Quel est le plat le plus redouté des donjons ?” »

Choix :

* Répondre “Les légumes surgelés” (il fond de rire)
* Répondre “La soupe en sachet” (il s’évanouit de peur)

Page 5 : La Récompense (ou pas)
(Fin alternative selon les choix)

Si victoire :

Scène : Le Frigo-Donjon s’illumine. Tu trouves… un sandwich parfait, encore frais !

Texte :
« Félicitations, héros ! Tu as vaincu le Frigo-Donjon et gagné le Sandwich de la Victoire Éternelle. Mais attention… il est à la confiture de cornichons. »

Si échec :

Scène : Tu te réveilles dans ton lit, le ventre vide.

Texte :
« Tout ça n’était qu’un rêve ? Non… ton pyjama est couvert de miettes. Le Frigo-Donjon t’a marqué à jamais. »


## DeepSeek :

Promp :

Génère un css simple pour ce main phtml :

<h2><?php echo $page_title; ?></h2>

<?php if ($page == 'page1') { ?>
<div>
    <p>Un donjon sombre, éclairé par la lueur verdâtre d'un frigo ouvert. Des bruits de pas résonnent. Tu es là, en pyjama, une fourchette à la main.</p>
</div>
<?php } ?>

<div>
    <p><?php echo $story_text; ?></p>
</div>

<hr>

<div>
    <?php if ($page == 'page1') { ?>
        <form method="GET" action="page2.php">
            <input type="hidden" name="choix" value="combat">
            <button type="submit">Affronter le Gardien des Yaourts Périmés</button>
        </form>

        <form method="GET" action="page2.php">
            <input type="hidden" name="choix" value="negociation">
            <button type="submit">Négocier avec le Fantôme du Fromage Oublié</button>
        </form>

        <form method="GET" action="page2.php">
            <input type="hidden" name="choix" value="fuite">
            <button type="submit">Tenter une fuite héroïque vers le placard à biscuits</button>
        </form>

    <?php } else if ($page == 'page2') { ?>
        <?php if ($choix == 'combat') { ?>
            <form method="GET" action="page3.php">
                <input type="hidden" name="action" value="fourchette">
                <button type="submit">Frapper avec la fourchette</button>
            </form>

            <form method="GET" action="page3.php">
                <input type="hidden" name="action" value="duel">
                <button type="submit">Lui proposer un duel de date de péremption</button>
            </form>

        <?php } else if ($choix == 'negociation') { ?>
            <form method="GET" action="page3.php">
                <input type="hidden" name="action" value="manger">
                <button type="submit">Lui promettre de le manger</button>
            </form>

            <form method="GET" action="page3.php">
                <input type="hidden" name="action" value="pain">
                <button type="submit">Lui offrir un morceau de pain</button>
            </form>

        <?php } else { ?>
            <form method="GET" action="page3.php">
                <input type="hidden" name="action" value="sauter">
                <button type="submit">Sauter par-dessus les miettes</button>
            </form>

            <form method="GET" action="page3.php">
                <input type="hidden" name="action" value="manger_miettes">
                <button type="submit">Manger les miettes pour les désamorcer</button>
            </form>
        <?php } ?>

    <?php } else if ($page == 'page3') { ?>
        <?php if ($action == 'duel' || $action == 'pain') { ?>
            <form method="GET" action="page4.php">
                <input type="hidden" name="defi" value="affronter">
                <button type="submit">Affronter le Dragon des Surgelés</button>
            </form>

            <form method="GET" action="page4.php">
                <input type="hidden" name="defi" value="partenariat">
                <button type="submit">Lui proposer un partenariat</button>
            </form>

        <?php } else { ?>
            <form method="GET" action="page4.php">
                <input type="hidden" name="defi" value="enigme">
                <button type="submit">Lancer un défi au dragon</button>
            </form>

            <form method="GET" action="page4.php">
                <input type="hidden" name="defi" value="fuite">
                <button type="submit">Reculer prudemment</button>
            </form>
        <?php } ?>

    <?php } else if ($page == 'page4') { ?>
        <?php if ($defi == 'affronter') { ?>
            <form method="GET" action="page5.php">
                <input type="hidden" name="fin" value="victoire">
                <button type="submit">Répondre "Les légumes surgelés"</button>
            </form>

            <form method="GET" action="page5.php">
                <input type="hidden" name="fin" value="echec">
                <button type="submit">Répondre "La soupe en sachet"</button>
            </form>

        <?php } else if ($defi == 'partenariat') { ?>
            <form method="GET" action="page5.php">
                <input type="hidden" name="fin" value="victoire">
                <button type="submit">Proposer des nuggets</button>
            </form>

            <form method="GET" action="page5.php">
                <input type="hidden" name="fin" value="special">
                <button type="submit">Proposer une pizza surgelée</button>
            </form>

        <?php } else { ?>
            <form method="GET" action="page5.php">
                <input type="hidden" name="fin" value="victoire">
                <button type="submit">Répondre "Le micro-onde"</button>
            </form>

            <form method="GET" action="page5.php">
                <input type="hidden" name="fin" value="echec">
                <button type="submit">Répondre "Le frigo"</button>
            </form>
        <?php } ?>

    <?php } else if ($page == 'page5') { ?>
        <form method="GET" action="page1.php">
            <button type="submit">Recommencer l'aventure</button>
        </form>
    <?php } ?>
</div>

Réponse :

/* Reset de base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Georgia', serif;
    line-height: 1.6;
    color: #333;
    background-color: #f5f5f5;
    padding: 20px;
    max-width: 800px;
    margin: 0 auto;
}

/* Titre principal */
h1 {
    color: #2c3e50;
    text-align: center;
    margin-bottom: 30px;
    font-size: 2.5em;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
}

/* Titre de la page */
h2 {
    color: #e74c3c;
    text-align: center;
    margin-bottom: 20px;
    font-size: 1.8em;
    border-bottom: 3px solid #3498db;
    padding-bottom: 10px;
}

/* Description de la scène */
.scene-description {
    font-style: italic;
    color: #7f8c8d;
    text-align: center;
    margin-bottom: 25px;
    font-size: 1.1em;
    background-color: #ecf0f1;
    padding: 15px;
    border-radius: 8px;
    border-left: 4px solid #3498db;
}

/* Texte de l'histoire */
.story-text {
    background-color: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    margin-bottom: 25px;
    font-size: 1.1em;
    border: 1px solid #bdc3c7;
}

.story-text p {
    margin-bottom: 0;
}

/* Ligne de séparation */
hr {
    border: none;
    height: 2px;
    background: linear-gradient(90deg, transparent, #3498db, transparent);
    margin: 30px 0;
}

/* Conteneur des choix */
.choices {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Styles des formulaires et boutons */
form {
    margin: 0;
}

button {
    width: 100%;
    padding: 15px 20px;
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1.1em;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: 'Georgia', serif;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

button:hover {
    background: linear-gradient(135deg, #2980b9, #1f618d);
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

button:active {
    transform: translateY(0);
}

/* Style spécifique pour le bouton de redémarrage */
.choices form:last-child button {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
}

.choices form:last-child button:hover {
    background: linear-gradient(135deg, #c0392b, #a93226);
}


## Résumé :

* Le projet contient beaucoup de copier-coller de ma page initial qui m'a pris le plus de temps.
* J'ai tenté de compléter mon idée avec le plus de notion vue dans le cours possible.
* Toute les fautes d'orthographes ont été corrigé à l'IA pour rendre la lecture plus agréable ;).