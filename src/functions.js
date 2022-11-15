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

j=0;
function addLigneObserv(){
  var doc = document.getElementById('idk');
  const input = document.createElement('input');
  const input1 = document.createElement('input');
  const input2 = document.createElement('input');
  const input3 = document.createElement('input');
  const input4 = document.createElement('input');
  const input5 = document.createElement('input');
        
        "<tr>"
        input.type="date";
        input.name="date" +j.toString();
        "</tr>"
        "<tr>"
        input1.type="text";
        input1.placeholder="initiales";
        input1.name="initiales" +j.toString();
        "</tr>"

        "<tr>"
        input2.type="text";
        input2.placeholder="cibles";
        input2.name="cibles" +j.toString();
        "</tr>"

        "<tr>"
        input3.type="text";
        input3.placeholder="donnees";
        input3.name="donnees" +j.toString();
        "</tr>"

        "<tr>"
        input4.type="text";
        input4.placeholder="action";
        input4.name="action" +j.toString();
        "</tr>"

        "<tr>"
        input5.type="text";
        input5.placeholder="resultat";
        input5.name="resultat" +j.toString();
        "</tr>"
        
        
  doc.appendChild(input);
  doc.appendChild(input1);
  doc.appendChild(input2);
  doc.appendChild(input3);
  doc.appendChild(input4);
  doc.appendChild(input5);
  j=j+1;
  }