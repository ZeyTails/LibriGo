<?php

namespace App\Enums;

enum SpecializationEnum: string
{
    // ITER (L1)
    case ALGEBRE_ET_TRIGONOMETRIE = "Algebre et Trigonometrie";
    case FONDAMENTAUX_D_ANALYSE = "Fondamentaux d'Analyse";
    case PHYSIQUE = "Physique";
    case ALGORITHMIQUE_ET_PROGRAMMATION = "Algorithmique et Programmation";
    case NUMERATION_ET_CODAGE = "Numeration et Codage";
    case FONCTIONS_ET_COMPOSANTS_DE_L_ELECTRONIQUE = "Fonctions et Composants de l'Electronique";
    case HISTOIRE_DES_SCIENCES = "Histoire des Sciences";
    case STRUCTURE_DE_LA_MATIERE = "Structure de la Matiere";
    case TEFEO = "TEFEO";
    case ECONOMIE_ET_GESTION_DES_ORGANISATIONS = "Economie et Gestion des Organisations";
    case PROJET_PERSONNEL_ET_PROFESSIONNEL = "Projet Personnel et Professionnel";
    case TECHNIQUES_ET_OUTILS_DU_TRAVAIL_UNIVERSITAIRE = "Techniques et Outils du Travail Universitaire";

    // ITER (L2)
    case INITIATION_AU_LANGAGE_MACHINE = "Initiation au Langage Machine";
    case THEORIE_DES_LANGAGES = "Theorie des Langages";
    case SYSTEMES_D_EXPLOITATION = "Systemes d'Exploitation";
    case ELECTRONIQUE_DES_COMMUNICATIONS = "Electronique des Communications";
    case CONCEPTS_GENERAUX_DES_RESEAUX = "Concepts generaux des reseaux";
    case PROGRAMMATION_IMPERATIVE_DEV_LOG = "Programmation imperative et dev. Log";
    case INTRODUCTION_A_LA_PROGRAMMATION_WEB = "Introduction a la programmation web";
    case ANALYSE_DE_GESTION = "Analyse de gestion";
    case MODELISATION_DES_SI = "Modelisation des S.I.";
    case TRAITEMENT_NUMERIQUE_DU_SIGNAL = "Traitement numerique du signal";
    case ELECTRONIQUE_NUMERIQUE = "Electronique numerique";
    case ELECTRONIQUE_DE_PUISSANCE = "Electronique de puissance";
    case AUTOMATISMES_PROGRAMMABLES = "Automatismes programmables";
    case S_EXPRIMER_POUR_COMMUNIQUER = "S'exprimer pour communiquer";
    case PROGRAMMATION_OO_JAVA = "Programmation Oriente Objet (Java)";
    case SGBD_SYSTEME_DE_GESTION_DE_BD = "Systeme de gestion de base de Donnees";
    case FONCTIONS_POUR_LES_TRANSMISSIONS = "Fonctions pour les transmissions";
    case FONCTIONS_AMPLIFICATION = "Fonctions amplification";
    case RESEAUX_LOCAUX = "Reseaux locaux";
    case ARCHITECTURE_TCP_IP = "Architecture TCP/IP";
    case INTEGRATION_DES_SGBD_EN_ENVIRONNEMENTS = "Integration des SGBD dans les environnements";
    case TECHNOLOGIE_DE_L_INTERNET = "Technologie de l'internet";
    case SYSTEMES_BOUCLES_APPLIQUEES_AUX_TELECOM = "Systemes boucles appliques aux telecom";
    case PROGRAMMATION_EVENEMENTIELLE_ET_RESEAUX = "Programmation evenementielle et reseaux";
    case ASSERVISSEMENT_REGULATION = "Asservissement, regulation";
    case INTRODUCTION_AUX_PROCESSEURS_DSP = "Introduction aux processeurs DSP";
    case DEVELOPPEMENT_DE_L_ANGLAIS_TECHNIQUE = "Developpement de l'anglais technique";

    // SEG (L1)
    case ECONOMIE_GENERALE = "Economie Generale";
    case MATHEMATIQUES_FINANCIERES = "Mathematiques Financieres";
    case MICROECONOMIE = "Microeconomie";
    case STATISTIQUES = "Statistiques";
    case COMPTABILITE_GENERALE_ET_ANALYTIQUE = "Comptabilite Generale et Analytique";
    case INTRODUCTION_AU_DROIT = "Introduction au Droit";
    case INFORMATIQUE_OUTIL_INFORMATIQUE = "Informatique / Outil Informatique";
    case HISTOIRE_DE_LA_PENSEE_ECONOMIQUE = "Histoire de la Pensee Economique";
    case ANGLAIS = "Anglais";
    case FRANCAIS = "Francais";

    // SEG (L2)
    case GESTION_DE_STOCKS = "Gestion de Stocks";
    case RECHERCHE_OPERATIONNELLE = "Recherche Operationnelle";
    case TECHNIQUES_DE_COMMERCE_INTERNATIONAL = "Techniques de Commerce International";
    case COMPTA_STRESS = "Compta Stress";
    case DROIT_COMMUN = "Droit Commun";
    case COMPTABILITE_ANALYTIQUE = "Comptabilite Analytique";

    // GCV (L1)
    case TERMINOLOGIE_DU_BATIMENT = "Terminologie du Batiment";
    case TECHNOLOGIE_DU_BATIMENT = "Technologie du Batiment";
    case COURS_MATHEMATIQUES = "Cours Mathematiques";
    case MATERIAUX_DE_CONSTRUCTION = "Materiaux de Construction";
    case OGC_ORGANISATION_ET_GESTION_DES_CHANTIERS = "OGC Organisation et Gestion des Chantiers";
    case VRD_VOIRIE_ET_RESEAUX_DIVERS = "VRD Voirie et Reseaux Divers";
    case CHIMIE = "Chimie";
    case GEOMETRIQUE_ROUTIERE = "Geometrique Routiere";
    case METRE_DU_BATIMENT = "Metre du Batiment";
    case DESSIN_TECHNIQUE_ET_LECTURE_DE_PLAN = "Dessin Technique et Lecture de Plan";
    case DESSIN_D_ARCHITECTURES = "Dessin d'Architectures";
    case MECANIQUE_DES_SOLS = "Mecanique des Sols";
    case HYDRAULIQUE_GENERAL = "Hydraulique General";
    case COURS_FRANCAIS = "Cours Francais";
    case METHODOLOGIE_DE_LA_RECHERCHE_DOCUMENTAIRE = "Methodologie de la Recherche Documentaire";
    case URBANISME = "Urbanisme";

    // GCV (L3)
    case MATHEMATIQUES_DE_L_INGENIEUR = "Mathematiques de l'Ingenieur";
    case GEOLOGIE_DE_L_INGENIEUR = "Geologie de l'Ingenieur";
    case HYDROLOGIE_ET_HYDROGEOLOGIE = "Hydrologie et Hydrogeologie";
    case MS_PROJET = "MS Projet";
    case ROBOT_STRUCTURAL = "Robot Structural";
    case ETUDE_D_IMPACT_ENVIRONNEMENTAL_EIE = "Etude d'Impact Environnemental (EIE)";
    case DOSSIER_D_APPEL_D_OFFRES_DAO = "Dossier d'Appel d'Offres (DAO)";
    case QUALITE_HYGIENE_SECURITE_ET_ENVIRONNEMENT_QHSE = "Qualite, Hygiene, Securite et Environnement (QHSE)";
    case BET_TECHNIQUE_MAQUETTE_ET_GRAPHIQUE = "BET Technique Maquette et Graphique";
    case BET_CONCEPTION_ARCHITECTURALE_ET_URBANISME_OPERATIONNEL = "BET Conception Architecturale et Urbanisme Operationnel";
    case BET_CONCEPTION_STRUCTURELLE_DU_BATIMENT = "BET Conception Structurelle du Batiment";
    case BET_BETON_ARME_ET_FONDATIONS = "BET Beton Arme et Fondations";
    case BET_CONSTRUCTION_BOIS = "BET Construction Bois";
    case BET_CONSTRUCTION_METALLIQUE = "BET Construction Metallique";
    case ANGLAIS_DE_SPECIALITE_2 = "Anglais de Specialite 2";
    case TEFEO_4 = "TEFEO 4";
    case DROIT_DU_TRAVAIL = "Droit du Travail";
    case COMPTABILITE_GENERALE = "Comptabilite Generale";

    // Modules transverses
    case REDACTION_SCIENTIFIQUE = "Redaction Scientifique";
    case PRESENTATION_ORALE = "Presentation Orale";
    case ETHIQUE_ET_DEONTOLOGIE = "Ethique et Deontologie";
    case CREATION_D_ENTREPRISES = "Creation d'Entreprises";
    
}