<?php
    $title = "Washing Machine Heart";
    $author = "Mitski";
    $year_prod = "2018";

    $verseCount = 2;
    $chorusCount = 1;

    $nouns = ["dirty shoes", "washing machine heart", "baby", "lipstick", "eyes"];
    $verbs = ["toss", "bang", "wearing", "thought", "kiss","closed", "know", "pretend"];

    $capNouns = "Baby";
    $capVerb = "Toss";
    $verse = "I " .$verbs[6]. " who you " .$verbs[7]. " I am";

    $outro1 = "Do-mi-ti";
    $outro2 = "Why not me?";
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Song Activity</title>
    </head>
    <body>
        <h1><?php echo $title ;?></h1>
        <h2><?php echo $author, ", ", $year_prod ;?></h2>

        <p><?php echo $capVerb. " your " .$nouns[0]. " in my " .$nouns[1] ;?><br>
        <?php echo $capNouns. ", " .$verbs[1]. " it up inside" ;?><br>
        <?php echo "I'm not " .$verbs[2]. " my usual " .$nouns[3] ;?><br>
        <?php echo "I " .$verbs[3]. " maybe we would " .$verbs[4]. " tonight" ;?></p>

        <p><?php echo $capNouns. ", will you " .$verbs[4]. " me already?" ;?><br>
        <?php echo "And " .$verbs[0]. " your " .$nouns[0]. " in my " .$nouns[1] ;?><br>
        <?php echo $capNouns. ", " .$verbs[1]. " it up inside" ;?></p>

        <p><?php echo $capNouns. ", though I've " .$verbs[5]. " my eyes" ;?><br>
        <?php echo $verse ;?>
        <?php echo $verse ;?></p>

        <?php echo $outro1 ;?><br>
        <?php echo $outro2, " ", $outro2 ;?><br>
        <?php echo $outro1 ;?><br>
        <?php echo $outro2, " ", $outro2 ;?><br>
    </body>
</html>