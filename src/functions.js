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
  
var i=0;
function addQuestion(){

    var doc = document.getElementById('newQ');
    const input = document.createElement('input');
          input.type="text";
          input.placeholder="Question";
          input.name="question" +i.toString(); 
          input.classList.add('input_question');
          i+=1;
    doc.appendChild(input); 
}

function valueI(){
  return i;
}