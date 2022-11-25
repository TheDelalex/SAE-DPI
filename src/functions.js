function afficherCheckboxEnseignant(e) {
    if (e.checked) {
      document.getElementById("p_code").hidden = false;
      document.getElementById("input_code").hidden = false;
      console.log("Checkbox is checked");
    } else document.getElementById("p_code").hidden = true;
  }
  
  function afficherCheckboxEtudiant(e) {
    if (e.checked) {
      document.getElementById("p_code").hidden = true;
      document.getElementById("input_code").hidden = true;
      console.log("Checkbox is checked");
    } else document.getElementById("p_code").hidden = false;
  }

var i = 0;
function addQuestion(){
    var doc = document.getElementById('newQ');
    const input = document.createElement('input');
          input.type="text";
          input.placeholder="Question...";
          input.name="question" +i.toString(); 
          input.classList.add('input_question');
    doc.appendChild(input);
    i = i + 1;
}

j=-1;
function addLigneObserv(){
    j++;
    var table = document.getElementById("tableau");
    var row = table.insertRow(-1);
    var cell1 = row.insertCell(0);
    var cell2 = row.insertCell(1);
    var cell3= row.insertCell(2);
    var cell4= row.insertCell(3);
    var cell5= row.insertCell(4);
    var cell6= row.insertCell(5);

    cell1.innerHTML = '<input type="date" name="date'+j+'" placeholder="date">';
    cell2.innerHTML = '<input type="text" name="initiales'+j+'" " placeholder="Initiales">';
    cell3.innerHTML = '<input type="text" name="cibles'+j+'" " placeholder="Cibles">';
    cell4.innerHTML = '<input type="text" name="donnees'+j+'" " placeholder="Données">';
    cell5.innerHTML = '<input type="text" name="actions'+j+'" " placeholder="Actions">';
    cell6.innerHTML = '<input type="text" name="resultats'+j+'" " placeholder="Résultat">';
}

g=1;
function addLigneIntervants() {
    var table = document.getElementById("tableau");
    var row = table.insertRow(-1);
    var cell1 = row.insertCell(0);
    var cell2 = row.insertCell(1);
    var cell3 = row.insertCell(2);
    cell1.innerHTML = '<input type="date" name="date'+g+'" placeholder="Date">';
    cell2.innerHTML = '<input type="text" name="profession'+g+'" placeholder="Profession">';
    cell3.innerHTML = '<textarea rows="5" cols="80" type="text" name="compte-rendu'+g+'" placeholder="Compte-rendu" oninput="AgrandirTailleTextarea(this);"></textarea>';
    g++;
}

function AgrandirTailleTextarea(textarea) {
  /* On dit au textarea de se mettre à la taille de son contenu */
  textarea.style.height = 'auto'; 
  textarea.style.height = textarea.scrollHeight + "px"; 
}