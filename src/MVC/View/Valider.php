<?php
/**
 * Permet à l'administrateur de vérifier les inscriptions et de les valider
 * 
 * PHP version 8
 * 
 * @version 1.0.1
 * @author Thomas Sandra <thomas.sandra@uphf.fr>
 * @author Anthony Williame <anthony.williame@uphf.fr>
 */
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Valider les inscriptions</title>
        <link rel="stylesheet" href="../View/Valider.css">
    </head>
    <body>
        <?php include 'BanniereAdmin.html'; ?>
        <div class="container">
            <table>
                <tr>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Rôle</th>
                    <th>Mail</th>
                </tr>
                <?php foreach($utilisateurs as $utilisateur): ?>
                    <tr>
                        <td><?php echo $utilisateur['prenom']; ?></td>
                        <td><?php echo $utilisateur['nom']; ?></td>
                        <td><?php if($utilisateur['role'] == 1) {
                            echo "Étudiant";
                        } else {
                            echo "Professeur";
                        } ?></td>
                        <td><?php echo $utilisateur['mail']; ?></td>
                        <div class="containter_button">
                            <td><form method="POST">
                                <input type="hidden" name="id" value=<?php echo $utilisateur['id'] ?> />
                                <input type="submit" name="submit" value="Valider l'utilisateur" class="button" />
                                <input type="submit" name="submitE" value="Refuser l'utilisateur" class="button" />
                            </form>
                        </div>
                    </tr>
                <?php endforeach; ?>
                <form method="POST">
                    <input type="submit" name="reset" value="Réinitialiser les étudiants" class="button" />
                </form>
            </table>
        </div>
        <?php
        if(isset($_POST['submit'])) {
            validerUtilisateur($_POST['id'], $db);
        }
        if(isset($_POST['submitE'])) {
            effacerUtilisateur($_POST['id'], $db);
        }
        if(isset($_POST['reset'])) {
            resetIns($db);
        }
        ?>
    </body>
</html>