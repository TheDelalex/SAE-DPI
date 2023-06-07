//regex pour le mot de passe
var reg_mdp = /^.*(?=.{8,})(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).*$/;
//regex pour l'email
var reg_email = /^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/;

var form = document.getElementsByTagName("form")[0];
var p_erreur = document.getElementById("p_erreur");

var mdp1 = document.getElementById("mdp");
var mdp2 = document.getElementById("mdp2");
var email = document.getElementById("email");
var nom = document.getElementById("nom");
var prenom = document.getElementById("prenom");

mdp1.addEventListener("input", function (event) {
  if (mdp1.value.length < 8 || !reg_mdp.test(mdp1.value)) {
    mdp1.style.border = "thick solid #ff4f4f";
    mdp1.style.color = "#ff4f4f";
    p_erreur.textContent =
      "Votre mot de passe doit contenir au minimum 8 caractères dont une lettre minuscule et majuscule et un chiffre";
  } else {
    // si tout est validé
    mdp1.style.border = "thick solid #4adb6e";
    mdp1.style.color = "#4adb6e";
    p_erreur.textContent = "";
  }
});

//vérification du second mot de passe
mdp2.addEventListener("input", function (event) {
  if (mdp2.value != mdp1.value) {
    // si les 2 mots de passe sont différents
    mdp2.style.border = "thick solid #ff4f4f";
    mdp2.style.color = "#ff4f4f";
    p_erreur.textContent = "Vos deux mot de passe sont différents";
  } else {
    // si ils sont identiques
    mdp2.style.border = "thick solid #4adb6e";
    mdp2.style.color = "#4adb6e";
    p_erreur.textContent = "";
  }
});

email.addEventListener("input", function (event) {
  if (!reg_email.test(email.value)) {
    email.style.border = "thick solid #ff4f4f";
    email.style.color = "#ff4f4f";
    p_erreur.textContent = "Le format de votre email est incorrect";
  } else {
    // si tout est validé
    email.style.border = "thick solid #4adb6e";
    email.style.color = "#4adb6e";
    p_erreur.textContent = "";
  }
});

nom.addEventListener("input", function (event) {
  if (nom.value.length < 1) {
    nom.style.border = "thick solid #ff4f4f";
    nom.style.color = "#ff4f4f";
  } else {
    // si tout est validé
    nom.style.border = "thick solid #4adb6e";
    nom.style.color = "#4adb6e";
  }
});

prenom.addEventListener("input", function (event) {
  if (prenom.value.length < 1) {
    prenom.style.border = "thick solid #ff4f4f";
    prenom.style.color = "#ff4f4f";
  } else {
    // si tout est validé
    prenom.style.border = "thick solid #4adb6e";
    prenom.style.color = "#4adb6e";
  }
});
