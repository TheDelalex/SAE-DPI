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
