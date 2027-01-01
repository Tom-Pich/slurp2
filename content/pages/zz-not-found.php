<?php if (!empty($_SESSION["session-expired"])): ?>
<h2 class="ta-center mt-3-5">Ta session a expiré, reconnecte-toi.</h2>
<?php elseif ($payload instanceof \App\Entity\Character): // personnage mort, vu par son joueur ?>
<h2 class="ta-center mt-3-5">💀 <?= $payload->name ?> n’est plus.</h2>
<?php else: ?>
<h2 class="ta-center mt-3-5">La page demandée n’existe pas.</h2>
<p>Si cela se produit alors que vous êtes connecté et que vous tentez d’accéder à votre fiche de perso, déconnectez-vous et reconnectez-vous.</p>
<?php endif ?>