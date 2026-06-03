<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = htmlspecialchars($_POST['nom'] ?? '');
    $prenom = htmlspecialchars($_POST['prenom'] ?? '');
    $titre_professionnel = htmlspecialchars($_POST['titre_professionnel'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $telephone = htmlspecialchars($_POST['telephone'] ?? '');
    $adresse = htmlspecialchars($_POST['adresse'] ?? '');
    $description = htmlspecialchars($_POST['description'] ?? '');
    $exp_intitules = $_POST['exp_intitule'] ?? [];
    $exp_entreprises = $_POST['exp_entreprise'] ?? [];
    $exp_debuts = $_POST['exp_debut'] ?? [];
    $exp_fins = $_POST['exp_fin'] ?? [];
    $exp_descriptions = $_POST['exp_description'] ?? [];
    $form_diplomes = $_POST['form_diplome'] ?? [];
    $form_etablissements = $_POST['form_etablissement'] ?? [];
    $form_debuts = $_POST['form_debut'] ?? [];
    $form_fins = $_POST['form_fin'] ?? [];
    $form_descriptions = $_POST['form_description'] ?? [];
    $comp_noms = $_POST['comp_nom'] ?? [];
    $comp_niveaux = $_POST['comp_niveau'] ?? [];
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - <?php echo $prenom . ' ' . $nom; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 30px 20px;
        }
        .conteneur-cv {
            background: #fafafa;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .entete-cv {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .titre {
            color: #666;
            font-size: 14px;
            margin-top: 8px;
        }
        .info-contact {
            font-size: 13px;
            color: #666;
            margin-top: 12px;
        }
        .info-contact .item-contact {
            margin-right: 20px;
            display: inline-block;
        }
        .section-cv h2 {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 8px;
            margin-top: 25px;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .section-description {
            background-color: #f9f9f9;
            border-left: 3px solid #0d6efd;
            margin-bottom: 20px;
            font-size: 14px;
            color: #555;
            line-height: 1.6;
        }
        .item-cv {
            margin-bottom: 15px;
        }
        .titre-item {
            font-weight: bold;
            font-size: 15px;
            color: #333;
            display: block;
            margin-bottom: 4px;
        }
        .meta-item {
            font-size: 12px;
            color: #888;
            margin-bottom: 3px;
        }
        .entreprise-item {
            font-size: 13px;
            color: #666;
            font-style: italic;
            margin-bottom: 5px;
        }
        .desc-item {
            font-size: 13px;
            color: #555;
            line-height: 1.5;
            margin-left: 10px;
            margin-top: 5px;
        }
        .badge-competence {
            background-color: #e7f3ff;
            color: #0056b3;
            border: 1px solid #b3d9ff;
            border-radius: 20px;
            padding: 8px 12px;
            font-size: 13px;
            display: inline-block;
            margin: 5px 5px 5px 0;
        }
        .badge-competence .niveau {
            margin-left: 5px;
            font-size: 11px;
            color: #666;
        }
        .liste-competences {
            margin-top: 15px;
        }
        @media (max-width: 600px) {
            h1 {
                font-size: 24px;
            }
            .conteneur-cv {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="conteneur-cv p-5">


                <div class="entete-cv">
            <h1 class="display-5 fw-bold mb-2"><?php echo $prenom . ' ' . $nom; ?></h1>
            <?php if ($titre_professionnel): ?>
                <div class="titre"><?php echo $titre_professionnel; ?></div>
            <?php endif; ?>
            <div class="info-contact">
                <?php if ($email): ?><span class="item-contact"><?php echo $email; ?></span><?php endif; ?>
                <?php if ($telephone): ?><span class="item-contact"><?php echo $telephone; ?></span><?php endif; ?>
                <?php if ($adresse): ?><span class="item-contact"><?php echo $adresse; ?></span><?php endif; ?>
            </div>
        </div>


        <?php if ($description): ?>
            <div class="section-description p-3">
                <?php echo nl2br($description); ?>
            </div>
        <?php endif; ?>


        <?php if (!empty($exp_intitules[0])): ?>
            <div class="section-cv">
                <h2 class="h5">Expériences professionnelles</h2>
                <?php foreach ($exp_intitules as $i => $intitule): 
                    if (empty($intitule)) continue;
                    $debut = formatDate($exp_debuts[$i] ?? '');
                    $fin = !empty($exp_fins[$i]) ? formatDate($exp_fins[$i]) : 'Actuellement';
                ?>
                    <div class="item-cv">
                        <span class="titre-item"><?php echo htmlspecialchars($intitule); ?></span>
                        <div class="meta-item"><?php echo $debut; ?> – <?php echo $fin; ?></div>
                        <div class="entreprise-item"><?php echo htmlspecialchars($exp_entreprises[$i] ?? ''); ?></div>
                        <?php if (!empty($exp_descriptions[$i])): ?>
                            <div class="desc-item"><?php echo nl2br(htmlspecialchars($exp_descriptions[$i])); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>



        <?php if (!empty($form_diplomes[0])): ?>
            <div class="section-cv">
                <h2 class="h5">Formations</h2>
                <?php foreach ($form_diplomes as $i => $diplome): 
                    if (empty($diplome)) continue;
                    $debut = formatDate($form_debuts[$i] ?? '');
                    $fin = !empty($form_fins[$i]) ? formatDate($form_fins[$i]) : 'En cours';
                ?>
                    <div class="item-cv">
                        <span class="titre-item"><?php echo htmlspecialchars($diplome); ?></span>
                        <div class="meta-item"><?php echo $debut; ?> – <?php echo $fin; ?></div>
                        <div class="entreprise-item"><?php echo htmlspecialchars($form_etablissements[$i] ?? ''); ?></div>
                        <?php if (!empty($form_descriptions[$i])): ?>
                            <div class="desc-item"><?php echo nl2br(htmlspecialchars($form_descriptions[$i])); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>


        <?php if (!empty($comp_noms[0])): ?>
            <div class="section-cv">
                <h2 class="h5">Compétences</h2>
                <div class="liste-competences">
                    <?php foreach ($comp_noms as $i => $nom_comp): 
                        if (empty($nom_comp)) continue;
                        $niveau = htmlspecialchars($comp_niveaux[$i] ?? '');
                    ?>
                        <span class="badge-competence">
                            <?php echo htmlspecialchars($nom_comp); ?>
                            <?php if ($niveau): ?><span class="niveau"><?php echo $niveau; ?></span><?php endif; ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php
} else {
    echo '<p>Erreur.</p>';
}
?>