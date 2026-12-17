// Utilitaire de saisie des boutons du formulaire
function afficheEtSet(el, affiche, valeur) {
  document.getElementById(el).style.visibility = affiche;
  document.getElementById(el).value = valeur;
  return false;
}

// TEMPORAIRE — compatibilité anciens navigateurs : Firefox < 121 (ESR 115, Windows 7/8) ne gère pas :has(),
// d'où ce repli qui marque la pilule cochée (voir label.coche dans style_formulaire.css).
// À supprimer avec la règle CSS quand ces navigateurs auront disparu (~2031).
function marquePilulesCochees() {
  document.querySelectorAll('form#form_point .booleen input[type=radio]').forEach((radio) => {
    if (radio.closest('label'))
      radio.closest('label').classList.toggle('coche', radio.checked);
  });
}
marquePilulesCochees();
document.querySelectorAll('form#form_point .booleen input[type=radio]').forEach((radio) => {
  radio.addEventListener('change', marquePilulesCochees);
});

/***********************
 * GESTION DE LA CARTE *
 ***********************/
const map = L.map('carte-saisie');
 
// Couches tuilées
const tileLayers = couchesDeFond(<?=json_encode($config_wri["mapKeys"])?>);
// Chargement du fond de carte actif
(tileLayers[decodeURI(positionStorageArray[3])] || Object.values(tileLayers)[0]).addTo(map);

// Contrôles
controlesComuns(map).forEach((control) => control.addTo(map));
L.control.layers(tileLayers).addTo(map);

// Initialisation de la position de la carte
<?php
  // Création avec position choisie sur la carte (bouton « Ajout sur carte par clic »)
  $position_choisie = isset($_GET['lon'], $_GET['lat']) && is_numeric($_GET['lon']) && is_numeric($_GET['lat'])
    && abs((float)$_GET['lat']) <= 90 && abs((float)$_GET['lon']) <= 180;
if(empty($vue->point->id_point) && $position_choisie) { ?>
  map.setView([<?=(float)$_GET['lat']?>, <?=(float)$_GET['lon']?>], 14);
<?php } elseif(empty($vue->point->id_point)) { ?>
  map.setView(
    [positionStorageArray[1], positionStorageArray[2]],
    positionStorageArray[0]
  );
<?php } else { ?>
  map.setView([<?=$vue->point->latitude?>,<?=$vue->point->longitude?>], 12);
<?php } ?>

// Mémorisation des glissements de la carte
positionStorageControl(map);

/*********************
 * COUCHE DES POINTS *
 *********************/
 
// Cluster des points de tous les types
const clusterPoints = new ClusterPointsWri(
  'https://<?=$_SERVER["SERVER_NAME"]?>', {
    typePoints: 'all',
   }
).addTo(map);
 
/***********************
 * GESTION DU MARQUEUR *
 ***********************/
const champsPositionEls = document.querySelectorAll('#champs-position input'),
  marqueur = L.marker(
    map.getCenter(), {
      icon: L.icon({
        iconUrl: '/images/viseur.svg',
        iconSize: [32, 32],
        iconAnchor: [16, 16],
      }),
      zIndexOffset: 1000,
      draggable: true,
    }
  ).addTo(map);

// Changement de curseur au survol du marqueur
marqueur.on('mouseover', (evt) => {
  evt.target.getElement().style.cursor = 'move';
});

function deplacerMarqueur(ll) {
  marqueur.setLatLng(ll);

  champsPositionEls[1].value =  ll.lng .toFixed(5);
  champsPositionEls[2].value =  ll.lat .toFixed(5);

  champsPositionEls[0].value =
    '{"type":"Point","coordinates":[' +
      champsPositionEls[1].value + ',' + 
      champsPositionEls[2].value +
    ']}';
}

// Réponse aux changement de champs input
function champPositionChange() {
  deplacerMarqueur(L.latLng(champsPositionEls[2].value, champsPositionEls[1].value));
  map.panTo(marqueur.getLatLng());
}

// Initialisation des champs position
deplacerMarqueur(marqueur.getLatLng());

// Réponse aux changement de champs input
marqueur.on('drag', () => deplacerMarqueur(marqueur.getLatLng()));

// Repositionne le marqueur sur un double clic
map.doubleClickZoom.disable();
map.on('dblclick', (evt) => deplacerMarqueur(evt.latlng));