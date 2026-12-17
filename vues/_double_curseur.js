<?php
// Curseurs à deux poignées (ou à une seule : sans .curseur-maximum), communs aux filtres de la carte et à la recherche.
// À inclure dans un script, avec _double_curseur.css. Une poignée en butée = pas de limite de ce côté.
?>
const textes_double_curseur = <?=json_encode(array(
  'intervalle' => _('%1$s à %2$s'),
  'indifferent' => _("indifférent"),
  'et_plus' => _("%s et plus"),
  'jusqu_a' => _("jusqu'à %s"),
))?>;

function bornes_double_curseur(double_curseur) {
  const curseur_minimum = double_curseur.querySelector('.curseur-minimum'),
    curseur_maximum = double_curseur.querySelector('.curseur-maximum'),
    minimum = Number(curseur_minimum.value),
    maximum = curseur_maximum ? Number(curseur_maximum.value) : null;

  return {
    minimum,
    maximum,
    sans_minimum: minimum === Number(curseur_minimum.min),
    sans_maximum: !curseur_maximum || maximum === Number(curseur_maximum.max),
  };
}

function afficher_double_curseur(double_curseur) {
  const limites = bornes_double_curseur(double_curseur),
    unite = double_curseur.dataset.unite;
  let texte = textes_double_curseur.intervalle.replace('%1$s', limites.minimum + unite).replace('%2$s', limites.maximum + unite);

  if (limites.sans_minimum && limites.sans_maximum)
    texte = textes_double_curseur.indifferent;
  else if (limites.sans_maximum)
    texte = textes_double_curseur.et_plus.replace('%s', limites.minimum + unite);
  else if (limites.sans_minimum)
    texte = textes_double_curseur.jusqu_a.replace('%s', limites.maximum + unite);

  double_curseur.querySelector('output').textContent = texte;
}

// Les deux poignées d'un même curseur ne se croisent pas
function empecher_croisement_double_curseur(double_curseur) {
  const curseur_minimum = double_curseur.querySelector('.curseur-minimum'),
    curseur_maximum = double_curseur.querySelector('.curseur-maximum');

  if (!curseur_maximum)
    return;

  curseur_minimum.addEventListener('input', () => {
    if (Number(curseur_minimum.value) > Number(curseur_maximum.value))
      curseur_minimum.value = curseur_maximum.value;
    // Poignées confondues tout à droite : celle du minimum doit rester saisissable
    curseur_minimum.style.zIndex = Number(curseur_minimum.value) > Number(curseur_minimum.max) / 2 ? 1 : 0;
  });
  curseur_maximum.addEventListener('input', () => {
    if (Number(curseur_maximum.value) < Number(curseur_minimum.value))
      curseur_maximum.value = curseur_minimum.value;
    curseur_minimum.style.zIndex = 0;
  });
}
