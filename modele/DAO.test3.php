<?php
// Projet TraceGPS
// fichier : modele/DAO.test3.php
// Rôle : test de la classe DAO.php
// Dernière mise à jour : 2026-12-08 par veillardc

// Le code des tests restant à développer va être réparti entre les membres de l'équipe de développement.
// Afin de limiter les conflits avec GitHub, il est décidé d'attribuer un fichier de test à chaque développeur.
// Développeur 1 : fichier DAO.test1.php
// Développeur 2 : fichier DAO.test2.php
// Développeur 3 : fichier DAO.test3.php
// Développeur 4 : fichier DAO.test4.php

// Développeur 4 : getToutesLesTraces, getLesTraces, getLesTracesAutorisees, creerUneTrace, supprimerUneTrace, terminerUneTrace, creerUnPointDeTrace

// D. Gestion des traces
	// getToutesLesTraces
	// getLesTraces
	// getLesTracesAutorisees
	// creerUneTrace
	// supprimerUneTrace
	// terminerUneTrace
	// creerUnPointDeTrace

// Quelques conseils pour le travail collaboratif :
// avant d'attaquer un cycle de développement (début de séance, nouvelle méthode, ...), faites un Pull pour récupérer
// la dernière version du fichier.
// Après avoir testé et validé une méthode, faites un commit et un push pour transmettre cette version aux autres développeurs.
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Test de la classe DAO</title>
	<style type="text/css">body {font-family: Arial, Helvetica, sans-serif; font-size: small;}</style>
</head>
<body>

<?php
// connexion du serveur web à la base MySQL
include_once ('DAO.php');
$dao = new DAO();





/**
 * J)
 * @method: getToutesLesTraces()
 * Rôle : fournit la collection de toutes les traces de la base de données
 * @param: aucun
 * @return: une collection d’instances de la classe « Trace »
 * @author: veillardc
 * @version: 2026-12-08
 */
echo "<h3>Test de getToutesLesTraces : </h3>";
$lesTraces = $dao->getToutesLesTraces();
$nbReponses = sizeof($lesTraces);
echo "<p>Nombre de traces : " . $nbReponses . "</p>";
// affichage des traces
foreach ($lesTraces as $uneTrace)
{
 echo ($uneTrace->toString());
 echo ('<br>');
}
 


/**
 * K)
 * @method: getLesTraces($idUtilisateur)
 * Rôle : fournit la collection des traces de l'utilisateur identifié par « $idUtilisateur »
 * @param: « $idUtilisateur » : identifiant de l'utilisateur dont on veut obtenir les traces
 * @return: une collection d’instances de la classe « Trace »
 * @author: veillardc
 * @version: 2026-12-08
 */
echo "<h3>Test de getLesTraces(idUtilisateur) : </h3>";
$lesTraces = $dao->getLesTraces(2);
$nbReponses = sizeof($lesTraces);
echo "<p>Nombre de traces de l'utilisateur 2 : " . $nbReponses . "</p>";
// affichage des traces
foreach ($lesTraces as $uneTrace)
{
 echo ($uneTrace->toString());
 echo ('<br>');
}



/**
 * L)
 * @method: getLesTracesAutorisees($idUtilisateur)
 * Rôle : fournit la collection des traces que 
 * l'utilisateur identifié avec « $idUtilisateur » a le droit de consulter
 * @param:  « $idUtilisateur » : identifiant de l'utilisateur dont on veut 
 * obtenir les traces qu'il peut consulter
 * @return: une collection d’instances de la classe « Trace »
 * @author: veillardc
 * @version: 2026-12-08
 */
echo "<h3>Test de getLesTracesAutorisees(idUtilisateur) : </h3>";
$lesTraces = $dao->getLesTracesAutorisees(2);
$nbReponses = sizeof($lesTraces);
echo "<p>Nombre de traces autorisées à l'utilisateur 2 : " . $nbReponses . "</p>";
// affichage des traces
foreach ($lesTraces as $uneTrace)
{
 echo ($uneTrace->toString());
 echo ('<br>');
}
$lesTraces = $dao->getLesTracesAutorisees(3);
$nbReponses = sizeof($lesTraces);
echo "<p>Nombre de traces autorisées à l'utilisateur 3 : " . $nbReponses . "</p>";
// affichage des traces
foreach ($lesTraces as $uneTrace)
{
 echo ($uneTrace->toString());
 echo ('<br>');
}





/**
 * M)
 * @method: creerUneTrace($uneTrace)
 * Rôle : enregistre la trace « $uneTrace » dans la table « tracegps_traces » et met à jour 
 * l'objet « $uneTrace » avec l'identifiant (auto_increment) qui a été attribué automatiquement 
 * par le SGBD
 * @param: « $uneTrace » : la trace à enregistrer
 * @return: un booléen
 * - « true » si l'enregistrement s'est bien passé
 * - « false » sinon
 * @author: veillardc
 * @version: 2026-12-08
 */
echo "<h3>Test de creerUneTrace : </h3>";
$trace1 = new Trace(0, "2017-12-18 14:00:00", "2017-12-18 14:10:00", true, 3);
$ok = $dao->creerUneTrace($trace1);
if ($ok) {
 echo "<p>Trace bien enregistrée !</p>";
 echo $trace1->toString();
}
else {
 echo "<p>Echec lors de l'enregistrement de la trace !</p>";
}
$trace2 = new Trace(0, date('Y-m-d H:i:s', time()), null, false, 3);
$ok = $dao->creerUneTrace($trace2);
if ($ok) {
 echo "<p>Trace bien enregistrée !</p>";
 echo $trace2->toString();
}
else {
 echo "<p>Echec lors de l'enregistrement de la trace !</p>";
}






/**
 * N)
 * @method: supprimerUneTrace($idTrace)
 * Rôle : supprime la trace d'identifiant « $idTrace » dans la table « tracegps_traces », 
 * ainsi que tous ses points dans la table « tracegps_points »
 * @param: « $idTrace » : l'identifiant de la trace à supprimer
 * @return: un booléen
 * - « true » si la suppression s'est bien passée
 * - « false » sinon
 * @author: veillardc
 * @version: 2026-12-08
 */
echo "<h3>Test de supprimerUneTrace : </h3>";
$ok = $dao->supprimerUneTrace(22);
if ($ok) {
 echo "<p>Trace bien supprimée !</p>";
}
else {
 echo "<p>Echec lors de la suppression de la trace !</p>";
}





/**
 * O)
 * @method: terminerUneTrace($idTrace)
 * Rôle : enregistre la fin de la trace d'identifiant « $idTrace » dans la table « tracegps_traces » 
 * ainsi que la date de fin
 * @param: « $idTrace » : l'identifiant de la trace à terminer
 * @return: un booléen
 * - « true » si la modification s'est bien passée
 * - « false » sinon
 * @author: veillardc
 * @version: 2026-12-08
 */
echo "<h3>Test de terminerUneTrace : </h3>";
// on choisit une trace non terminée
$unIdTrace = 3;
// on l'affiche
$laTrace = $dao->getUneTrace($unIdTrace);
echo "<h4>l'objet laTrace avant l'appel de la méthode terminerUneTrace : </h4>";
echo ($laTrace->toString());
echo ('<br>');
// on la termine
$dao->terminerUneTrace($unIdTrace);
// et on l'affiche à nouveau
$laTrace = $dao->getUneTrace($unIdTrace);
echo "<h4>l'objet laTrace après l'appel de la méthode terminerUneTrace : </h4>";
echo ($laTrace->toString());
echo ('<br>');





/**
 * H)
 * @method: creerUnPointDeTrace($unPointDeTrace)
 * Rôle : enregistre le point « $unPointDeTrace » dans la base de données
 * @param: « $unPointDeTrace » : le point de trace à enregistrer
 * @return: un booléen
 * - « true » si l'enregistrement s'est bien passé
 * - « false » sinon
 * @author: veillardc
 * @version: 2026-12-08
 */
echo "<h3>Test de creerUnPointDeTrace : </h3>";
// on affiche d'abord le nombre de points (5) de la trace 1
$lesPoints = $dao->getLesPointsDeTrace(1);
$nbPoints = sizeof($lesPoints);
echo "<p>Nombre de points de la trace 1 : " . $nbPoints . "</p>";
// on crée un sixième point et on l'ajoute à la trace 1
$unIdTrace = 1;
$unID = 6;
$uneLatitude = 48.20;
$uneLongitude = -1.55;
$uneAltitude = 50;
$uneDateHeure = date('Y-m-d H:i:s', time());
$unRythmeCardio = 80;
$unTempsCumule = 0;
$uneDistanceCumulee = 0;
$uneVitesse = 15;
$unPoint = new PointDeTrace($unIdTrace, $unID, $uneLatitude, $uneLongitude, $uneAltitude, $uneDateHeure,
$unRythmeCardio, $unTempsCumule, $uneDistanceCumulee, $uneVitesse);
$ok = $dao->creerUnPointDeTrace($unPoint);
// on affiche à nouveau le nombre de points (6) de la trace 1
$lesPoints = $dao->getLesPointsDeTrace(1);
$nbPoints = sizeof($lesPoints);
echo "<p>Nombre de points de la trace 1 : " . $nbPoints . "</p>";
echo ('<br>');





// ferme la connexion à MySQL :
unset($dao);
?>

</body>
</html>
