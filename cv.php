<?php
// Vérifier que les données du formulaire sont présentes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Infos générales
    $nom = htmlspecialchars($_POST['nom'] ?? '');
    $prenom = htmlspecialchars($_POST['prenom'] ?? '');
    $titre_professionnel = htmlspecialchars($_POST['titre_professionnel'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $telephone = htmlspecialchars($_POST['telephone'] ?? '');
    $adresse = htmlspecialchars($_POST['adresse'] ?? '');
    $description = htmlspecialchars($_POST['description'] ?? '');
    // Expériences
    $exp_intitules = $_POST['exp_intitule'] ?? [];
    $exp_entreprises = $_POST['exp_entreprise'] ?? [];
    $exp_debuts = $_POST['exp_debut'] ?? [];
    $exp_fins = $_POST['exp_fin'] ?? [];
    $exp_descriptions = $_POST['exp_description'] ?? [];
    // Formations
    $form_diplomes = $_POST['form_diplome'] ?? [];
    $form_etablissements = $_POST['form_etablissement'] ?? [];
    $form_debuts = $_POST['form_debut'] ?? [];
    $form_fins = $_POST['form_fin'] ?? [];
    $form_descriptions = $_POST['form_description'] ?? [];
    // Compétences
    $comp_noms = $_POST['comp_nom'] ?? [];
    $comp_niveaux = $_POST['comp_niveau'] ?? [];
    // Helper pour formater les dates
    function formatDate($dateStr) {
        if (empty($dateStr)) return '';
        $parts = explode('-', $dateStr);
        if (count($parts) === 2) {
            $months = ['01' => 'janvier', '02' => 'février', '03' => 'mars', '04' => 'avril', '05' => 'mai', '06' => 'juin',
                       '07' => 'juillet', '08' => 'août', '09' => 'septembre', '10' => 'octobre', '11' => 'novembre', '12' => 'décembre'];
            return $months[$parts[1]] . ' ' . $parts[0];
        }
        return $dateStr;
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CV - <?php echo $prenom . ' ' . $nom; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .conteneur-cv {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 8px;
            border: 1px solid #ddd;
            background-color: #fafafa;
        }
        h1 {
            font-size: 28px;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        h2 {
            font-size: 18px;
            margin-top: 25px;
            margin-bottom: 15px;
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 8px;
        }
        .entete-cv {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #007bff;
        }
        .titre {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }
        .info-contact {
            font-size: 13px;
            color: #666;
        }
        .item-info-contact {
            display: inline;
            margin-right: 15px;
        }
        .section-description {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 3px solid #007bff;
            font-size: 14px;
            line-height: 1.6;
            color: #555;
        }
        .item-cv {
            margin-bottom: 15px;
        }
        .entete-item-cv {
            margin-bottom: 5px;
        }
        .titre-item-cv {
            font-weight: bold;
            font-size: 15px;
            color: #333;
        }
        .meta-item-cv {
            font-size: 12px;
            color: #888;
            margin-bottom: 3px;
        }
        .entreprise-item-cv {
            font-size: 13px;
            color: #666;
            font-style: italic;
            margin-bottom: 5px;
        }
        .desc-item-cv {
            font-size: 13px;
            color: #555;
            line-height: 1.5;
            margin-left: 10px;
            margin-top: 5px;
        }
        .section-cv {
            margin-bottom: 20px;
        }
        .liste-competences {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .badge-competence {
            display: inline-block;
            background-color: #e7f3ff;
            color: #0056b3;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 13px;
            border: 1px solid #b3d9ff;
        }
        .niveau {
            margin-left: 5px;
            font-size: 11px;
            color: #666;
        }
        @media (max-width: 600px) {
            .conteneur-cv {
                padding: 20px;
            }

            h1 {
                font-size: 24px;
            }

            h2 {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="conteneur-cv">
        <!-- EN-TÊTE -->
        <div class="entete-cv">
            <h1><?php echo $prenom . ' ' . $nom; ?></h1>
            <?php if ($titre_professionnel): ?>
                <div class="titre"><?php echo $titre_professionnel; ?></div>
            <?php endif; ?>
            <div class="info-contact">
                <?php if ($email): ?><span class="item-info-contact"><?php echo $email; ?></span><?php endif; ?>
                <?php if ($telephone): ?><span class="item-info-contact"><?php echo $telephone; ?></span><?php endif; ?>
                <?php if ($adresse): ?><span class="item-info-contact"><?php echo $adresse; ?></span><?php endif; ?>
            </div>
        </div>
        <!-- DESCRIPTION PROFESSIONNELLE -->
        <?php if ($description): ?>
            <div class="section-description">
                <?php echo nl2br($description); ?>
            </div>
        <?php endif; ?>
        <!-- EXPÉRIENCES PROFESSIONNELLES -->
        <?php if (!empty($exp_intitules[0])): ?>
            <div class="section-cv">
                <h2>Expériences professionnelles</h2>
                <?php foreach ($exp_intitules as $i => $intitule): 
                    if (empty($intitule)) continue;
                    $debut = formatDate($exp_debuts[$i] ?? '');
                    $fin = !empty($exp_fins[$i]) ? formatDate($exp_fins[$i]) : 'Actuellement';
                ?>
                    <div class="item-cv">
                        <div class="entete-item-cv">
                            <span class="titre-item-cv"><?php echo htmlspecialchars($intitule); ?></span>
                        </div>
                        <div class="meta-item-cv"><?php echo $debut; ?> – <?php echo $fin; ?></div>
                        <div class="entreprise-item-cv"><?php echo htmlspecialchars($exp_entreprises[$i] ?? ''); ?></div>
                        <?php if (!empty($exp_descriptions[$i])): ?>
                            <div class="desc-item-cv"><?php echo nl2br(htmlspecialchars($exp_descriptions[$i])); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <!-- FORMATIONS -->
        <?php if (!empty($form_diplomes[0])): ?>
            <div class="section-cv">
                <h2>Formations</h2>
                <?php foreach ($form_diplomes as $i => $diplome): 
                    if (empty($diplome)) continue;
                    $debut = formatDate($form_debuts[$i] ?? '');
                    $fin = !empty($form_fins[$i]) ? formatDate($form_fins[$i]) : 'En cours';
                ?>
                    <div class="item-cv">
                        <div class="entete-item-cv">
                            <span class="titre-item-cv"><?php echo htmlspecialchars($diplome); ?></span>
                        </div>
                        <div class="meta-item-cv"><?php echo $debut; ?> – <?php echo $fin; ?></div>
                        <div class="entreprise-item-cv"><?php echo htmlspecialchars($form_etablissements[$i] ?? ''); ?></div>
                        <?php if (!empty($form_descriptions[$i])): ?>
                            <div class="desc-item-cv"><?php echo nl2br(htmlspecialchars($form_descriptions[$i])); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <!-- COMPÉTENCES -->
        <?php if (!empty($comp_noms[0])): ?>
            <div class="section-cv">
                <h2>Compétences</h2>
                <div class="liste-competences">
                    <?php foreach ($comp_noms as $i => $nom_comp): 
                        if (empty($nom_comp)) continue;
                        $niveau = htmlspecialchars($comp_niveaux[$i] ?? '');
                    ?>
                        <div class="badge-competence">
                            <?php echo htmlspecialchars($nom_comp); ?>
                            <?php if ($niveau): ?><span class="niveau"><?php echo $niveau; ?></span><?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
} else {
    echo '<p>Erreur: Aucune donnée reçue du formulaire.</p>';
}
?>