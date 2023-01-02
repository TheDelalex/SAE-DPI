<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FormulaireBiologie</title>
</head>
<body>

    <!-- import de tout les fichiers nécessaire -->
    
    <?php
        require('../fonctions/functions.php');
        require('../fonctions/connexion_DB.php');
    ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Selection du type de document -->

    <form method="POST">
        <fieldset>
            <legend>Quel type de document voulez vous ajouter ?</legend>
                <div>
                    <input type="radio" id="hemato" name="type" value="hematologie">
                    <label for="hemato">hematologie</label>
                </div>

                <div>
                    <input type="radio" id="biochi" name="type" value="biochimie">
                    <label for="biochi">biochimie</label>
                </div>

                <div>
                    <input type="radio" id="hemos" name="type" value="hemostase">
                    <label for="hemos">hemostase</label>
                </div>

                <div>
                    <input type="button" onclick="documentType()" value="Valider">
                </div>
        </fieldset>
    </form>

    <!-- Zone dans laquelle on va faire apparaître le formulaire -->

    <div id="doc"></div>

    <!-- Vérification du type de document -->
    
    <script>
        function documentType(){
            if(document.getElementById('hemato').checked){
                loadHema();
            }

            if(document.getElementById('biochi').checked){
                loadBiochi();
            }

            if(document.getElementById('hemos').checked){
                loadHemo();
            }
        }
    </script>
    
    <!-- Génération du Formulaire de type hematologie -->

    <script>
        function loadHema(){
            let hema=document.getElementById('doc');
            hema.innerHTML=(
                "<?php $type='Hemo'?>"+
                "<fieldset>"+
                    "<legend>Hématologie</legend>"+
                    "<form method='POST'>"+
                        "<h2>Hémogramme</h2>"+
                        "<h3>Numération Globulaire</h3>"+
                        "<div>"+
                            "<label>Leucocytes : </label>"+
                            "<input type='text' name='2'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Hématies : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Hémoglobine : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Hématocrite : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Volume Globulaire Moyen (VGM) : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>TCMH : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>CCMH : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Erythroblastes (Nombre pour 100 Leucocytes) : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+

                        "<h3>Numération Plaquettaire</h3>"+
                        "<div>"+
                            "<label>Plaquettes : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>VPM : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+

                        "<h3>Formule leucocytaire</h3>"+
                        "<div>"+
                            "<label>Polynucléaire neutrophiles : </label>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>soit : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Polynucléaire éosinopiriles : </label>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>soit : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Lymphocytes : </label>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>soit : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Monocytes : </label>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>soit : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<input type='submit' value='Confirmer Formulaire' onclick='window.print()'>"+
                    "</form>"+
                "</fieldset>");
        }
        
    </script>

    <!-- Génération du Formulaire de type biochimie -->

    <script>
        function loadBiochi(){
            let biochi=document.getElementById('doc');
            biochi.innerHTML=(
                "<fieldset>"+
                    "<legend>Biochimie</legend>"+
                    "<form method='POST'>"+
                        "<h2>Biochimie</h2>"+
                        "<h3>Ionogramme</h3>"+
                        "<div>"+
                            "<label>Sodium : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Potassium : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Chlore : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<h3>Urée Créatinine</h3>"+
                        "<div>"+
                            "<label>Urée : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Créatinine plasmatique : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Proteïne C réactive : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<input type='submit' value='Confirmer Formulaire' onclick='window.print()'>"+
                    "</form>"+
                "</fieldset>");
        }
    </script>

    <!-- Génération du Formulaire de type hemostase -->

    <script>
        function loadHemo(){
            let hemo=document.getElementById('doc');
            hemo.innerHTML=(
                "<fieldset>"+
                    "<legend>Hemostase</legend>"+
                    "<form method='POST'>"+
                        "<h2>Hemostase</h2>"+
                        "<h3>Temps de Quick</h3>"+
                        "<div>"+
                            "<label>Temps de Quick Malade : </label>"+
                            "<input type='text'>sec"+
                        "</div>"+
                        "<div>"+
                            "<label>Temps de Quick Temoin : </label>"+
                            "<input type='text'>sec"+
                        "</div>"+
                        "<div>"+
                            "<label>Taux de Prothrombine : </label>"+
                            "<input type='text'>%"+
                            "<input type='text'>"+
                        "</div>"+
                        "<div>"+
                            "<h3>INR : </h3>"+
                            "<input type='text'>"+
                        "</div>"+
                        "<h4>Zones thérapeutiques selon l'indication du traitement AVK </h4>"+
                        "<label>Indication..................................................................................INR...</label><br>"+
                        "<label>-Prévention et/ou Traitement des Thromboses </label><br>"+
                        "<label>Vaineuses Profondes et des Embolies Pulmonaires.............2-3.... </label><br>"+
                        "<label>-Prévention et/ou Traitement des Embolies Pulmonaires</label><br>"+
                        "<label>Récidivantes, Maladies Artérielles, Prothèses Cardiaques....3-3,5. </label><br>"+
                        "<h3>Temps de Céphaline</h3>"+
                        "<div>"+
                            "<label>TCA du Malade (M) : </label>"+
                            "<input type='text'> sec"+
                        "<div>"+
                        "<div>"+
                            "<label>TCA du Témoin (T) : </label>"+
                            "<input type='text'> sec"+
                        "<div>"+
                        "<div>"+
                            "<label>TCA (rapport M/T) : </label>"+
                            "<input type='text'>"+
                            "<input type='text'>"+
                        "<div>"+
                        "<input type='submit' value='Confirmer Formulaire' onclick='window.print()'>"+
                    "</form>"+
                "</fieldset>");
        }
    </script>
</body>
</html>