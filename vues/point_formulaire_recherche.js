<?php
// Script du formulaire de recherche : les curseurs remplissent les champs cachés envoyés avec le formulaire
include(fichier_vue('_double_curseur.js'));
?>
document.addEventListener('DOMContentLoaded', () => {
  const doubles_curseurs = [...document.querySelectorAll('.double-curseur')],
    mettre_a_jour = (double_curseur) => {
      const limites = bornes_double_curseur(double_curseur),
        champ_minimum = double_curseur.querySelector('input[data-borne="minimum"]'),
        champ_maximum = double_curseur.querySelector('input[data-borne="maximum"]');

      afficher_double_curseur(double_curseur);
      // Poignée en butée : champ vide, donc pas de condition
      champ_minimum.value = limites.sans_minimum ? '' : limites.minimum;
      if (champ_maximum)
        champ_maximum.value = limites.sans_maximum ? '' : limites.maximum;
    };

  for (const double_curseur of doubles_curseurs) {
    empecher_croisement_double_curseur(double_curseur);
    double_curseur.addEventListener('input', () => mettre_a_jour(double_curseur));
  }
  // pageshow : au retour arrière, le navigateur restaure les poignées
  window.addEventListener('pageshow', () => doubles_curseurs.forEach(mettre_a_jour));
});
