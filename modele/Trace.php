<?php
// Projet TraceGPS
// Fichier : modele/Trace.php
// Rôle : la classe Trace représente une trace ou un parcours
// Dernière mise à jour : 9/7/2021 par dP
include_once ('PointDeTrace.php');
class Trace
{
    // -------------------------------------
    // --- Attributs privés de la classe ---
    // -------------------------------------
    private $id; // identifiant de la trace
    private $dateHeureDebut; // date et heure de début
    private $dateHeureFin; // date et heure de fin
    private $terminee; // true si la trace est terminée, false sinon
    private $idUtilisateur; // identifiant de l'utilisateur ayant créé la trace
    private $lesPointsDeTrace; // la collection (array) des objets PointDeTrace formant la trace



    // --------------------
    // --- Constructeur ---
    // --------------------
    public function __construct($unId, $uneDateHeureDebut, $uneDateHeureFin, $terminee, $unIdUtilisateur)
    {
        // A VOUS DE TROUVER LE CODE MANQUANT
        // ne pas oublier de créer la collection
        $this->lesPointsDeTrace = array();

        $this->id = $unId;
        $this->dateHeureDebut = $uneDateHeureDebut;
        $this->dateHeureFin = $uneDateHeureFin;
        $this->terminee = $terminee;
        $this->idUtilisateur = $unIdUtilisateur;

    }




    // --------------------------
    // --- Getters et Setters ---
    // --------------------------
    public function getId() {return $this->id;}
    public function setId($unId) {$this->id = $unId;}
    public function getDateHeureDebut() {return $this->dateHeureDebut;}
    public function setDateHeureDebut($uneDateHeureDebut) {$this->dateHeureDebut = $uneDateHeureDebut;}
    public function getDateHeureFin() {return $this->dateHeureFin;}
    public function setDateHeureFin($uneDateHeureFin) {$this->dateHeureFin= $uneDateHeureFin;}
    public function getTerminee() {return $this->terminee;}
    public function setTerminee($terminee) {$this->terminee = $terminee;}
    public function getIdUtilisateur() {return $this->idUtilisateur;}
    public function setIdUtilisateur($unIdUtilisateur) {$this->idUtilisateur = $unIdUtilisateur;}
    public function getLesPointsDeTrace() {return $this->lesPointsDeTrace;}
    public function setLesPointsDeTrace($lesPointsDeTrace) {$this->lesPointsDeTrace = $lesPointsDeTrace;}




    // Fournit une chaine contenant toutes les données de l'objet
    public function toString() {
        $msg = "Id : " . $this->getId() . "<br>";
        $msg .= "Utilisateur : " . $this->getIdUtilisateur() . "<br>";
        if ($this->getDateHeureDebut() != null) {
            $msg .= "Heure de début : " . $this->getDateHeureDebut() . "<br>";
        }
        if ($this->getTerminee()) {
            $msg .= "Terminée : Oui <br>";
        }
        else {
            $msg .= "Terminée : Non <br>";
        }
        $msg .= "Nombre de points : " . $this->getNombrePoints() . "<br>";
        if ($this->getNombrePoints() > 0) {
            if ($this->getDateHeureFin() != null) {
                $msg .= "Heure de fin : " . $this->getDateHeureFin() . "<br>";
            }
            $msg .= "Durée en secondes : " . $this->getDureeEnSecondes() . "<br>";
            $msg .= "Durée totale : " . $this->getDureeTotale() . "<br>";
            $msg .= "Distance totale en Km : " . $this->getDistanceTotale() . "<br>";
            $msg .= "Dénivelé en m : " . $this->getDenivele() . "<br>";
            $msg .= "Dénivelé positif en m : " . $this->getDenivelePositif() . "<br>";
            $msg .= "Dénivelé négatif en m : " . $this->getDeniveleNegatif() . "<br>";
            $msg .= "Vitesse moyenne en Km/h : " . $this->getVitesseMoyenne() . "<br>";
            $msg .= "Centre du parcours : " . "<br>";
            $msg .= " - Latitude : " . $this->getCentre()->getLatitude() . "<br>";
            $msg .= " - Longitude : " . $this->getCentre()->getLongitude() . "<br>";
            $msg .= " - Altitude : " . $this->getCentre()->getAltitude() . "<br>";
        }
        return $msg;
    }


    // 1)
    // La méthode d'instance publique « getNombrePoints () » qui fournit le nombre de points 
    // de la collection (ce nombre est fourni par la fonction « sizeof() » ).
    public function getNombrePoints() {
        return sizeof($this->lesPointsDeTrace);
    }


    // 2)
    // La méthode d'instance publique « getCentre () » qui fournit un objet Point correspondant 
    // au centre du parcours; le calcul nécessite de parcourir tous les points pour déterminer 
    // les latitudes mini et maxi, ainsi que les longitudes mini et maxi :
    //      - la latitude du centre sera la moyenne de la latitude mini et la latitude maxi ;
    //      - la longitude du centre sera la moyenne de la longitude mini et la longitude maxi .
    public function getCentre() {
        //trouve début du parcours
        $point1 = $this->lesPointsDeTrace[0];

        $latMini = $point1->getLatitude();
        $latMaxi = $point1->getLatitude();
        $lonMini = $point1->getLongitude();
        $lonMaxi = $point1->getLongitude();

        foreach ($this->lesPointsDeTrace as $unPoint) {
            if ($unPoint->getLatitude() < $latMini) {
                $latMini = $unPoint->getLatitude();
            }
            if ($unPoint->getLatitude() > $latMaxi) {
                $latMaxi = $unPoint->getLatitude();
            }
            if ($unPoint->getLongitude() < $lonMini) {
                $lonMini = $unPoint->getLongitude();
            }
            if ($unPoint->getLongitude() > $lonMaxi) 
            {
                $lonMaxi = $unPoint->getLongitude();
            }
        }

        $latCentre = ($latMini + $latMaxi) / 2;
        $lonCentre = ($lonMini + $lonMaxi) / 2;
        return new Point($latCentre, $lonCentre, 0);		//0 car altitude n'est pas demandée
    }

    // 3)
    // La méthode d'instance publique « getDenivele () » qui fournit l'écart d'altitude entre 
    // le point le plus bas et le point le plus haut du parcours ; 
    // le calcul nécessite de parcourir tous les points pour déterminer les altitudes mini et maxi
    public function getDenivele() {
        $point1 = $this->lesPointsDeTrace[0];
        $altMini = $point1->getAltitude();
        $altMaxi = $point1->getAltitude();

        foreach ($this->lesPointsDeTrace as $unPoint) {
            if ($unPoint->getAltitude() < $altMini) {
                $altMini = $unPoint->getAltitude();
            }
            if ($unPoint->getAltitude() > $altMaxi) {
                $altMaxi = $unPoint->getAltitude();
            }
        }
        return $altMaxi - $altMini;
    }


    // 4)
    // La méthode d'instance publique « getDureeEnSecondes () » qui fournit le temps 
    // cumulé au dernier point (ou la valeur 0 si la collection est vide)
    public function getDureeEnSecondes() {
        if ($this->getNombrePoints() == 0) {
        return 0;
        }
        $dernierPoint = $this->lesPointsDeTrace[count($this->lesPointsDeTrace) - 1];
        return $dernierPoint->getTempsCumule();
    }


    // 5)
    // La méthode d'instance publique « getDureeTotale () » qui fournit l'écart de temps 
    // (sous forme d'une chaîne au format "hh:mm:ss") entre le passage au premier point 
    // et le passage au dernier point. Cette chaine est calculée en décomposant le 
    // résultat fourni par « getDureeEnSecondes () ».
    public function getDureeTotale() {
        $totalSecondes = $this->getDureeEnSecondes();
        $heures = intdiv($totalSecondes, 3600);
        $minutes = intdiv($totalSecondes % 3600, 60);
        $secondes = $totalSecondes % 60;
        return sprintf("%02d:%02d:%02d", $heures, $minutes, $secondes);
    }


    // 6)
    // La méthode d'instance publique « getDistanceTotale () » qui fournit la distance cumulée 
    // (en km) au dernier point (ou la valeur 0 si la collection est vide).
    public function getDistanceTotale() {
        $dernierPoint = $this->lesPointsDeTrace[count($this->lesPointsDeTrace) - 1];
        return $dernierPoint->getDistanceCumulee();
    }


    // 7)
    // La méthode d'instance publique « getDenivelePositif () » qui fournit le cumul 
    // des écarts d'altitude (en m) de tous les couples de points successifs et montants.
    public function getDenivelePositif() {
        $cumul = 0;
        for ($i = 1; $i < count($this->lesPointsDeTrace); $i++)
        {
            $point1 = $this->lesPointsDeTrace[$i - 1];
            $point2 = $this->lesPointsDeTrace[$i];
            $ecart = $point2->getAltitude() - $point1->getAltitude();
            if ($ecart > 0)
            {
                $cumul += $ecart;
            }
        }
        return $cumul;
    }


    // 8)
    // La méthode d'instance publique « getDeniveleNegatif () » qui fournit le cumul des 
    // écarts d'altitude (en m) de tous les couples de points successifs et descendants.
    public function getDeniveleNegatif() {
        $cumul = 0;
		for ($i = 1; $i < count($this->lesPointsDeTrace); $i++)
		{
			$point1 = $this->lesPointsDeTrace[$i - 1];
			$point2 = $this->lesPointsDeTrace[$i];
			$ecart = $point2->getAltitude() - $point1->getAltitude();
			if ($ecart < 0)
			{
				$cumul += -$ecart;
			}
		}
		return $cumul;
    }



    // 9)
    //  La méthode d'instance publique « getVitesseMoyenne () » qui fournit la vitesse moyenne 
    // (en km/h) sur la totalité du parcours. Cette vitesse est calculée à partir des résultats 
    // fournis par « getDistanceTotale () » (en km) et « getDureeEnSecondes () » (en secondes). 
    // Attention à bien éviter une division par zéro ...
    public function getVitesseMoyenne() {
        //protection div 0
		$duree = $this->getDureeEnSecondes();
		if ($duree == 0)
		{
			return 0;
		}

		return $this->getDistanceTotale() / ($duree/3600.0);
    }



    // 10)
    // La méthode d'instance publique « ajouterPoint () » qui permet d'ajouter un objet 
    // « PointDeTrace » (passé en paramètre) à la collection. Avant d'ajouter le point, 
    // on calculera ses attributs « $distanceCumulee », « $tempsCumule » et « $vitesse » à partir 
    // du point précédent (qui est actuellement le dernier point de la collection). 
    // Si le point à ajouter est le premier du parcours, il n'y a pas de point précédent, 
    // et ces 3 attributs sont initialisés à 0.
    public function ajouterPoint(PointDeTrace $unPoint) {
        if (count($this->lesPointsDeTrace) == 0)
		{
			$unPoint->setDistanceCumulee(0);
			$unPoint->setTempsCumule(0);
			$unPoint->setVitesse(0);
		}

		else
		{
			//trouves la distance entre le point précédent et le "unPoint"
			$pointPrecedent = $this->lesPointsDeTrace[count($this->lesPointsDeTrace) - 1];
			$distance = Point::getDistance($pointPrecedent, $unPoint);
			

			//calcul la distance cumulée en prenant la distance précédente + distance cumulé du point précédent
			$distanceCumulee = $distance + $pointPrecedent->getDistanceCumulee();
			
			

			//setDistanceCumulee pour unPoint
			$unPoint->setDistanceCumulee($distanceCumulee);

			$temps = strtotime($unPoint->getDateHeure()) - strtotime($pointPrecedent->getDateHeure());

			$tempsCumule = $pointPrecedent->getTempsCumule() + $temps;

			$unPoint->setTempsCumule($tempsCumule);

			// vitesse

			$vitesse = $distance / $temps * 3600.0;
			$unPoint->setVitesse($vitesse);

		}
		$this->lesPointsDeTrace[] = $unPoint;
    }



    // 11)
    // La méthode d'instance publique « viderListePoints () » qui permet de vider la collection. 
    // Il suffit de créer une nouvelle collection.
    public function viderListePoints() {
        $this->lesPointsDeTrace = array();
    }




}
