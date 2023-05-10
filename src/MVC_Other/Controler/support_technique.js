// Sélectionne tous les boutons ayant la classe "accordion"
const items = document.querySelectorAll(".accordion button");

// Affiche les éléments sélectionnés dans la console
console.log(items);

// Définit la fonction qui permet de basculer l'état de l'élément
function toggleAccordion() {
    // Récupère la valeur de l'attribut 'aria-expanded') de l'élément courant
    const itemToggle = this.getAttribute('aria-expanded');

    // Parcourt tous les éléments de la liste 'items'
    for(i = 0; i < items.length; i++) {
        // Définit la valeur de l'attribut 'aria-expanded' à 'false' pour tous les éléments
        items[i].setAttribute('aria-expanded', 'false');
    }

    // Si la valeur de 'aria-expanded' est 'false' pour l'élément courant, on la met à 'true'
    if(itemToggle == 'false') {
        this.setAttribute('aria-expended', 'true');
    }
}

// Ajoute un événement "click" pour chaque élément de la liste 'items', qui déclenchera la fonction 'toggleAccordion'
items.forEach(item => item.addEventListener('click', toggleAccordion));