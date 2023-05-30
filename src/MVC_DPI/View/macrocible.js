var form = document.getElementsByTagName("form")[0];

var nom = document.getElementById("nom");
var prenom = document.getElementById("prenom");
var age = document.getElementById("age");
var poids = document.getElementById("poids");
var taille = document.getElementById("taille");
var ipp = document.getElementById("ipp");
var iep = document.getElementById("iep");
var lieuHP = document.getElementById("lieuHP");
var dde = document.getElementById("dde");
var dds = document.getElementById("dds");
var ddn = document.getElementById("ddn");

var adresse = document.getElementById("adresse");
var tel_perso = document.getElementById("tel_perso");
var tel_pro = document.getElementById("tel_pro");
var pap = document.getElementById("pap");
var pap_tel = document.getElementById("pap_tel");
var pc = document.getElementById("pc");
var lien_p = document.getElementById("lien_p");
var formulaire_signe = document.getElementById("formulaire_signe");

var syntheseentree = document.getElementById("syntheseentree");
var hygienecorpo = document.getElementById("hygienecorpo");
var habillage = document.getElementById("habillage");
var toilette = document.getElementById("toilette");
var locomotion = document.getElementById("locomotion");
var continence = document.getElementById("continence");
var repas = document.getElementById("repas");

var allergies = document.getElementById("allergies");
var antecedents = document.getElementById("antecedents");
var obstericaux = document.getElementById("obstericaux");
var medicaux = document.getElementById("medicaux");
var chirurgicaux = document.getElementById("chirurgicaux");

var medecintraitent = document.getElementById("medecintraitent");
var medecinSpe = document.getElementById("medecinSpe");
var medecinReferent = document.getElementById("medecinReferent");
var adresse2 = document.getElementById("adresse2");

var mesure_protection = document.getElementById("mesure_protection");
var suivi_assistant_sociale = document.getElementById(
  "suivi_assistant_sociale"
);

var infos = document.getElementById("infos");
var traitement = document.getElementById("traitement");
var mode_view = document.getElementById("mode_vie");

var donnee = [
  nom,
  prenom,
  age,
  poids,
  taille,
  ipp,
  iep,
  lieuHP,
  dde,
  dds,
  ddn,
  adresse,
  tel_perso,
  tel_pro,
  pap,
  pap_tel,
  pc,
  lien_p,
  formulaire_signe,
  syntheseentree,
  hygienecorpo,
  habillage,
  toilette,
  locomotion,
  continence,
  repas,
  medecintraitent,
  medecinSpe,
  medecinReferent,
  mesure_protection,
  suivi_assistant_sociale,
  infos,
  traitement,
  allergies,
  antecedents,
  obstericaux,
  medicaux,
  chirurgicaux,
  adresse2,
  mode_vie,
];

donnee.forEach(function (item) {
  if (item.value.length == 0) {
    item.style.border = "3px solid #ff4f4f";
    item.style.color = "#ff4f4f";
  } else {
    item.style.border = "3px solid #4adb6e";
    item.style.color = "#4adb6e";
  }

  form.addEventListener("input", function (event) {
    if (item.value.length == 0) {
      item.style.border = "3px solid #ff4f4f";
      item.style.color = "#ff4f4f";
    } else {
      item.style.border = "3px solid #4adb6e";
      item.style.color = "#4adb6e";
    }
  });
});
