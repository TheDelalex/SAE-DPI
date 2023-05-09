<?php
/**
 * Description
 * 
 * PHP version 8
 * 
 * @version 1.0.1
 * @author Théo Vesque
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 */
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../View/logs.css">
        <title>Logs</title>
    </head>
    <body>
        <?php
        include 'BanniereAdmin.html';
        ?>

        <form method="post" class="form">
            <select name="type_log">
                <option value="">-- Chosissez une catégorie --</option>
                <option value="connexion">Connexion</option>
                <option value="lancement">Lancement d'un scénario</option>
                <option value="modification_scenario">Modification d'un scénario</option>
                <option value="suppression_dpi">Suppression DPI</option>
                <option value="suppression_scenario">Suppression Scenario</option>
            </select>

            <input type="text" name="nom" placeholder="Entrez un nom">

            <input class="bouton" type="submit" name="valider" value="Valider">
        </form>

        <?php [$nom, $logs, $logs2, $logs_connexion, $logs_connexion2, $logs_lancement, $logs_lancement2, $logs_modification_s, $logs_modification_s2, $logs_suppression_dpi, $logs_suppression_dpi2, $logs_suppression_scenario, $logs_suppression_scenario2, $utilisateurs] = recupval($_POST['nom'], $db); ?>

        <div class="container">

            <?php
            if(isset($_POST['type_log'])):
                if($_POST['type_log'] == "" && ($_POST['nom'] == "")): //tous les logs
                    foreach($logs as $l): ?>
                        <p class="logs">
                            <?php
                            echo afficheUtilisateurs(array($l[2]), $db);
                            echo "&emsp;&emsp;&emsp;&emsp;&emsp;" . $l[1] . "&emsp;&emsp;&emsp;&emsp;&emsp;    " . $l[3];
                            echo "<br/>";
                    endforeach; ?>
                        </p>
                <?php endif;
                
                if(($_POST['type_log'] == "") && ($_POST['nom'] != "")): //tous les logs et seulement nom
                    foreach($logs2 as $l): ?>
                        <p class="logs">
                            <?php
                            echo afficheUtilisateurs(array($l[2]), $db);
                            echo "&emsp;&emsp;&emsp;&emsp;&emsp;" . $l[1] . "&emsp;&emsp;&emsp;&emsp;&emsp;    " . $l[3];
                            echo "<br/>";
                    endforeach; ?>
                        </p>
                <?php endif;

                if(($_POST['type_log'] == "connexion") && ($_POST['nom'] == "")): //connexion
                    foreach($logs_connexion as $l): ?>
                        <p class="logs">
                            <?php
                            echo afficheUtilisateurs(array($l[2]), $db);
                            echo "&emsp;&emsp;&emsp;&emsp;&emsp;" . $l[1] . "&emsp;&emsp;&emsp;&emsp;&emsp;    " . $l[3];
                            echo "<br/>";
                    endforeach; ?>
                        </p>
                <?php endif;

                if(($_POST['type_log'] == "connexion") && ($_POST['nom'] != "")): //connexion
                    foreach($logs_connexion2 as $l): ?>
                        <p class="logs">
                            <?php
                            echo afficheUtilisateurs(array($l[2]), $db);
                            echo "&emsp;&emsp;&emsp;&emsp;&emsp;" . $l[1] . "&emsp;&emsp;&emsp;&emsp;&emsp;    " . $l[3];
                            echo "<br/>";
                    endforeach; ?>
                        </p>
                <?php endif;

                if(($_POST['type_log'] == "lancement") && ($_POST['nom'] == "")): //connexion
                    foreach($logs_lancement as $l): ?>
                        <p class="logs">
                            <?php
                            echo afficheUtilisateurs(array($l[2]), $db);
                            echo "&emsp;&emsp;&emsp;&emsp;&emsp;" . $l[1] . "&emsp;&emsp;&emsp;&emsp;&emsp;    " . $l[3];
                            echo "<br/>";
                    endforeach; ?>
                        </p>
                <?php endif;

                if(($_POST['type_log'] == "lancement") && ($_POST['nom'] != "")): //connexion
                    foreach($logs_lancement2 as $l): ?>
                        <p class="logs">
                            <?php
                            echo afficheUtilisateurs(array($l[2]), $db);
                            echo "&emsp;&emsp;&emsp;&emsp;&emsp;" . $l[1] . "&emsp;&emsp;&emsp;&emsp;&emsp;    " . $l[3];
                            echo "<br/>";
                    endforeach; ?>
                        </p>
                <?php endif;

                if(($_POST['type_log'] == "modification_scenario") && ($_POST['nom'] == "")): //connexion
                    foreach($logs_modification_s as $l): ?>
                        <p class="logs">
                            <?php
                            echo afficheUtilisateurs(array($l[2]), $db);
                            echo "&emsp;&emsp;&emsp;&emsp;&emsp;" . $l[1] . "&emsp;&emsp;&emsp;&emsp;&emsp;    " . $l[3];
                            echo "<br/>";
                    endforeach; ?>
                        </p>
                <?php endif;

                if(($_POST['type_log'] == "modification_scenario") && ($_POST['nom'] != "")): //connexion
                    foreach($logs_modification_s2 as $l): ?>
                        <p class="logs">
                            <?php
                            echo afficheUtilisateurs(array($l[2]), $db);
                            echo "&emsp;&emsp;&emsp;&emsp;&emsp;" . $l[1] . "&emsp;&emsp;&emsp;&emsp;&emsp;    " . $l[3];
                            echo "<br/>";
                    endforeach; ?>
                        </p>
                <?php endif;

                if(($_POST['type_log'] == "suppression_dpi") && ($_POST['nom'] == "")): //connexion
                    foreach($logs_suppression_dpi as $l): ?>
                        <p class="logs">
                            <?php
                            echo afficheUtilisateurs(array($l[2]), $db);
                            echo "&emsp;&emsp;&emsp;&emsp;&emsp;" . $l[1] . "&emsp;&emsp;&emsp;&emsp;&emsp;    " . $l[3];
                            echo "<br/>";
                    endforeach; ?>
                        </p>
                <?php endif;
                    
                if(($_POST['type_log'] == "suppression_dpi") && ($_POST['nom'] != "")): //connexion
                    foreach($logs_suppression_dpi2 as $l): ?>
                        <p class="logs">
                            <?php
                            echo afficheUtilisateurs(array($l[2]), $db);
                            echo "&emsp;&emsp;&emsp;&emsp;&emsp;" . $l[1] . "&emsp;&emsp;&emsp;&emsp;&emsp;    " . $l[3];
                            echo "<br/>";
                    endforeach; ?>
                        </p>
                <?php endif;

                if(($_POST['type_log'] == "suppression_scenario") && ($_POST['nom'] == "")): //connexion
                    foreach($logs_suppression_scenario as $l): ?>
                        <p class="logs">
                            <?php
                            echo afficheUtilisateurs(array($l[2]), $db);
                            echo "&emsp;&emsp;&emsp;&emsp;&emsp;" . $l[1] . "&emsp;&emsp;&emsp;&emsp;&emsp;    " . $l[3];
                            echo "<br/>";
                    endforeach; ?>
                        </p>
                <?php endif;
                    
                if(($_POST['type_log'] == "suppression_scenario") && ($_POST['nom'] != "")): //connexion
                    foreach($logs_suppression_scenario2 as $l): ?>
                        <p class="logs">
                            <?php
                            echo afficheUtilisateurs(array($l[2]), $db);
                            echo "&emsp;&emsp;&emsp;&emsp;&emsp;" . $l[1] . "&emsp;&emsp;&emsp;&emsp;&emsp;    " . $l[3];
                            echo "<br/>";
                    endforeach; ?>
                        </p>
                <?php endif;
            endif; ?>
        </div>
    </body>
</html>