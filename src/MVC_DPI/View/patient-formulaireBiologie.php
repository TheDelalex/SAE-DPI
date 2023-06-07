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
        session_start();
        require_once("../Model/connexion_DB.php");
        require_once("../Model/fonction.php");
    ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Selection du type de document et son nom -->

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
                let t = 1;
                loadHema();
            }

            if(document.getElementById('biochi').checked){
                let t = 2;
                loadBiochi();
            }

            if(document.getElementById('hemos').checked){
                let t = 3;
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
                        "<div>"+
                            "<label>Nom du Fichier : </label>"+
                            "<input type='text' name='filename'>"+
                        "</div>"+
                        "<h2>Hémogramme</h2>"+
                        "<h3>Numération Globulaire</h3>"+
                        "<div>"+
                            "<label>Leucocytes : </label>"+
                            "<input type='text' name='l0c0'>"+
                            "<input type='text' name='l0c1'>"+
                            "<input type='text' name='l0c2'>"+
                            "<input type='text' name='l0c3'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Hématies : </label>"+
                            "<input type='text' name='l1c0'>"+
                            "<input type='text' name='l1c1'>"+
                            "<input type='text' name='l1c2'>"+
                            "<input type='text' name='l1c3'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Hémoglobine : </label>"+
                            "<input type='text' name='l2c0'>"+
                            "<input type='text' name='l2c1'>"+
                            "<input type='text' name='l2c2'>"+
                            "<input type='text' name='l2c3'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Hématocrite : </label>"+
                            "<input type='text' name='l3c0'>"+
                            "<input type='text' name='l3c1'>"+
                            "<input type='text' name='l3c2'>"+
                            "<input type='text' name='l3c3'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Volume Globulaire Moyen (VGM) : </label>"+
                            "<input type='text' name='l4c0'>"+
                            "<input type='text' name='l4c1'>"+
                            "<input type='text' name='l4c2'>"+
                            "<input type='text' name='l4c3'>"+
                        "</div>"+
                        "<div>"+
                            "<label>TCMH : </label>"+
                            "<input type='text' name='l5c0'>"+
                            "<input type='text' name='l5c1'>"+
                            "<input type='text' name='l5c2'>"+
                            "<input type='text' name='l5c3'>"+
                        "</div>"+
                        "<div>"+
                            "<label>CCMH : </label>"+
                            "<input type='text' name='l6c0'>"+
                            "<input type='text' name='l6c1'>"+
                            "<input type='text' name='l6c2'>"+
                            "<input type='text' name='l6c3'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Erythroblastes (Nombre pour 100 Leucocytes) : </label>"+
                            "<input type='text' name='l7c0'>"+
                            "<input type='text' name='l7c1'>"+
                            "<input type='text' name='l7c2'>"+
                        "</div>"+

                        "<h3>Numération Plaquettaire</h3>"+
                        "<div>"+
                            "<label>Plaquettes : </label>"+
                            "<input type='text' name='l8c0'>"+
                            "<input type='text' name='l8c1'>"+
                            "<input type='text' name='l8c2'>"+
                            "<input type='text' name='l8c3'>"+
                        "</div>"+
                        "<div>"+
                            "<label>VPM : </label>"+
                            "<input type='text' name='l9c0'>"+
                            "<input type='text' name='l9c1'>"+
                            "<input type='text' name='l9c2'>"+
                            "<input type='text' name='l9c3'>"+
                        "</div>"+

                        "<h3>Formule leucocytaire</h3>"+
                        "<div>"+
                            "<label>Polynucléaire neutrophiles : </label>"+
                            "<input type='text' name='l10'>"+
                        "</div>"+
                        "<div>"+
                            "<label>soit : </label>"+
                            "<input type='text' name='l11c0'>"+
                            "<input type='text' name='l11c1'>"+
                            "<input type='text' name='l11c2'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Polynucléaire éosinopiriles : </label>"+
                            "<input type='text' name='l12'>"+
                        "</div>"+
                        "<div>"+
                            "<label>soit : </label>"+
                            "<input type='text' name='l13c0'>"+
                            "<input type='text' name='l13c1'>"+
                            "<input type='text' name='l13c2'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Lymphocytes : </label>"+
                            "<input type='text' name='l14'>"+
                        "</div>"+
                        "<div>"+
                            "<label>soit : </label>"+
                            "<input type='text' name='l15c0'>"+
                            "<input type='text' name='l15c1'>"+
                            "<input type='text' name='l15c2'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Monocytes : </label>"+
                            "<input type='text' name='l16'>"+
                        "</div>"+
                        "<div>"+
                            "<label>soit : </label>"+
                            "<input type='text' name='l17c0'>"+
                            "<input type='text' name='l17c1'>"+
                            "<input type='text' name='l17c2'>"+
                        "</div>"+
                        "<input type='submit' name='insert' value='Confirmer Formulaire' onclick='createDoc()'>"+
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
                            "<input type='text' name='l0c0'>"+
                            "<input type='text' name='l0c1'>"+
                            "<input type='text' name='l0c2'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Potassium : </label>"+
                            "<input type='text' name='l1c0'>"+
                            "<input type='text' name='l1c1'>"+
                            "<input type='text' name='l1c2'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Chlore : </label>"+
                            "<input type='text' name='l2c0'>"+
                            "<input type='text' name='l2c1'>"+
                            "<input type='text' name='l2c2'>"+
                        "</div>"+
                        "<h3>Urée Créatinine</h3>"+
                        "<div>"+
                            "<label>Urée : </label>"+
                            "<input type='text' name='l3c0'>"+
                            "<input type='text' name='l3c1'>"+
                            "<input type='text' name='l3c2'>"+
                        "</div>"+
                        "<div>"+
                            "<input type='text' name='l4c0'>"+
                            "<input type='text' name='l4c1'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Créatinine plasmatique : </label>"+
                            "<input type='text' name='l5c0'>"+
                            "<input type='text' name='l5c1'>"+
                            "<input type='text' name='l5c2'>"+
                        "</div>"+
                        "<div>"+
                            "<input type='text' name='l6c0'>"+
                            "<input type='text' name='l6c1'>"+
                        "</div>"+
                        "<div>"+
                            "<label>Proteïne C réactive : </label>"+
                            "<input type='text' name='l7c0'>"+
                            "<input type='text' name='l7c1'>"+
                            "<input type='text' name='l7c2'>"+
                            "<input type='text' name='l7c3'>"+
                        "</div>"+
                        "<input type='submit' name='insert' value='Confirmer Formulaire' onclick='createDoc()'>"+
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
                            "<input type='text' name='l0'>sec"+
                        "</div>"+
                        "<div>"+
                            "<label>Temps de Quick Temoin : </label>"+
                            "<input type='text' name='l1'>sec"+
                        "</div>"+
                        "<div>"+
                            "<label>Taux de Prothrombine : </label>"+
                            "<input type='text' name='l2c0'>%"+
                            "<input type='text' name='l2c1'>"+
                        "</div>"+
                        "<div>"+
                            "<h3>INR : </h3>"+
                            "<input type='text' name='l3'>"+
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
                            "<input type='text' name='l4'> sec"+
                        "<div>"+
                        "<div>"+
                            "<label>TCA du Témoin (T) : </label>"+
                            "<input type='text' name='l5'> sec"+
                        "<div>"+
                        "<div>"+
                            "<label>TCA (rapport M/T) : </label>"+
                            "<input type='text' name='l6c0'>"+
                            "<input type='text' name='l6c1'>"+
                        "<div>"+
                        "<input type='submit' name='insert' value='Confirmer Formulaire' onclick='createDoc()'>"+
                    "</form>"+
                "</fieldset>");
        }
    </script>

    <!-- Création d'une fonction js permettant d'appeler la fonction correspondante au type de fichier -->

    <script>
        function createDoc(){
            if (t==1){
                <?php txtHema() ?>;
            }
            else if (t==2){
                <?php txtBio() ?>;
            }
            else if (t==3){
                <?php txtHemo() ?>
            }
            else {
                alert("Oupsss cela n'a pas fonctionné !");
            }
        }
    </script>
    <?php
    function txtHema(){
        $path="../Fichiers/".$_SESSION['ipp']."/"."Biologie/".$_POST['filename']."-Hématologie.txt";
        $file=fopen($path,"w");
        fwrite($file,"1\n");
        for($i=0;$i<18;$i++){
            if ($i==7 || $i==11 || $i==13 || $i==15 || $i==17){
                for($j=0; $j<3;$j++){
                    fwrite($file,$_POST['l'.$i.'c'.$j]."|");
                }
            }
            elseif($i==100 || $i==12 || $i==14 || $i==16){
                    fwrite($file,$_POST['l'.$i]."|");
    }
            else {
                for($j=0; $j<4;$j++){
                    fwrite($file,$_POST['l'.$i.'c'.$j]."|");
                }
}
            fwrite($file,"*\n");
        }
        fclose($path);
        $_SESSION['path']=$path;
    }
    ?>    

    <?php
    function txtBio(){
            $path="../Fichiers/".$_SESSION['ipp']."/"."Biologie/".$_POST['filename']."-Biochimie.txt";
            $file=fopen($path,"w"); 
            fwrite($file,"2\n");
            for($i=0;$i<8;$i++){
                if($i==4 || $i==6){
                    for ($j=0;$j<2;$j++){
                        fwrite($file,$_POST['l'.$i.'c'.$j]."|");
                    }
                }
                elseif ($i==7) {
                    for($j=0; $j<4;$j++){
                        fwrite($file,$_POST['l'.$i.'c'.$j]."|");
                    }
                }
                else {
                    for($j=0; $j<3;$j++){
                        fwrite($file,$_POST['l'.$i.'c'.$j]."|");
                    }
                }
                fwrite($file,"*\n");
            }
            fclose($path);
            $_SESSION['path']=$path;
        }
    ?>

    <?php
        function txtHemo(){
            $path="../Fichiers/".$_SESSION['ipp']."/"."Biologie/".$_POST['filename']."-Hémostase.txt";
            $file=fopen($path,"w");
            fwrite($file,"1\n");
            for($i=0;$i<18;$i++){
                if ($i==2 || $i==6){
                    for($j=0; $j<2;$j++){
                        fwrite($file,$_POST['l'.$i.'c'.$j]."|");
                    }
                }
                else {
                    fwrite($file,$_POST['l'.$i]."|");     
                }
                fwrite($file,"*\n");
            }
            fclose($path);
            $_SESSION['path']=$path;
        }  
    ?>



    
</body>
</html>