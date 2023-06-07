<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form name="formulaire" onInput="refreshJson()">
    <input name="input" type="text" value="idk">
    <input name="input" type="text" value="idk2">
    <input name="input" type="text" value="idk3">
    <input type="submit" value="Confirmer Form">
    </form>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
    function refreshJson(){
    let form=document.forms.formulaire;
    let jso=[];
    for(i=0 ;i<form.length-1;i++){
        jso.push(form[i].value);
    }
    jso=JSON.stringify({ ...jso });
    console.log(jso);
    $.ajax({
                type: "POST",
                url: "#",
                data: {
                    form: jso
                },
                success: function(data) {}
            });
    }

    </script>

    <?php
    echo ($_POST['form']);
    $file = fopen("../Fichiers/orig.json","w");
    fwrite($file,json_decode($_POST['form'],true));
    fclose($file);
    
    ?>
</body>
</html>