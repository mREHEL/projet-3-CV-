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
            color: #333;
        }
    </style>
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 col-xl-8 mx-auto">
                <div class="bg-white p-5 rounded" style="border: 1px solid #ddd; background-color: #fafafa;">


                <div style="margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #007bff;">
            <h1 style="font-size: 28px; margin-bottom: 5px; color: #333; font-weight: bold;"><?php echo $prenom . ' ' . $nom; ?></h1>
            <?php if ($titre_professionnel): ?>
                <div style="font-size: 14px; color: #666; margin-bottom: 10px;"><?php echo $titre_professionnel; ?></div>
            <?php endif; ?>
            <div style="font-size: 13px; color: #666;">
                <?php if ($email): ?><span><?php echo $email; ?></span><?php endif; ?>
                <?php if ($telephone): ?><span> • <?php echo $telephone; ?></span><?php endif; ?>
                <?php if ($adresse): ?><span> • <?php echo $adresse; ?></span><?php endif; ?>
            </div>
        </div>


        <?php if ($description): ?>
            <div style="display: block; margin-bottom: 20px; padding: 15px; background-color: #f9f9f9; border-left: 3px solid #007bff; font-size: 14px; line-height: 1.6; color: #555;">
                <?php echo nl2br($description); ?>
            </div>
        <?php endif; ?>


        <?php if (!empty($exp_intitules[0])): ?>
            <div style="display: block; margin-bottom: 20px;">
                <h2 style="font-size: 18px; margin-top: 25px; margin-bottom: 15px; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 8px;">Expériences professionnelles</h2>
                <?php foreach ($exp_intitules as $i => $intitule): 
                    if (empty($intitule)) continue;
                    $debut = formatDate($exp_debuts[$i] ?? '');
                    $fin = !empty($exp_fins[$i]) ? formatDate($exp_fins[$i]) : 'Actuellement';
                ?>
                    <div style="margin-bottom: 15px;">
                        <div style="margin-bottom: 5px;">
                            <span style="font-weight: bold; font-size: 15px; color: #333;"><?php echo htmlspecialchars($intitule); ?></span>
                        </div>
                        <div style="font-size: 12px; color: #888; margin-bottom: 3px;">
                            <?php echo $debut; ?> – <?php echo $fin; ?>
                        </div>
                        <div style="font-size: 13px; color: #666; font-style: italic; margin-bottom: 5px;"><?php echo htmlspecialchars($exp_entreprises[$i] ?? ''); ?></div>
                        <?php if (!empty($exp_descriptions[$i])): ?>
                            <div style="font-size: 13px; color: #555; line-height: 1.5; margin-left: 10px; margin-top: 5px;"><?php echo nl2br(htmlspecialchars($exp_descriptions[$i])); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>



        <?php if (!empty($form_diplomes[0])): ?>
            <div style="display: block; margin-bottom: 20px;">
                <h2 style="font-size: 18px; margin-top: 25px; margin-bottom: 15px; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 8px;">Formations</h2>
                <?php foreach ($form_diplomes as $i => $diplome): 
                    if (empty($diplome)) continue;
                    $debut = formatDate($form_debuts[$i] ?? '');
                    $fin = !empty($form_fins[$i]) ? formatDate($form_fins[$i]) : 'En cours';
                ?>
                    <div style="margin-bottom: 15px;">
                        <div style="margin-bottom: 5px;">
                            <span style="font-weight: bold; font-size: 15px; color: #333;"><?php echo htmlspecialchars($diplome); ?></span>
                        </div>
                        <div style="font-size: 12px; color: #888; margin-bottom: 3px;">
                            <?php echo $debut; ?> – <?php echo $fin; ?>
                        </div>
                        <div style="font-size: 13px; color: #666; font-style: italic; margin-bottom: 5px;"><?php echo htmlspecialchars($form_etablissements[$i] ?? ''); ?></div>
                        <?php if (!empty($form_descriptions[$i])): ?>
                            <div style="font-size: 13px; color: #555; line-height: 1.5; margin-left: 10px; margin-top: 5px;"><?php echo nl2br(htmlspecialchars($form_descriptions[$i])); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>



        <?php if (!empty($comp_noms[0])): ?>
            <div style="display: block; margin-bottom: 20px;">
                <h2 style="font-size: 18px; margin-top: 25px; margin-bottom: 15px; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 8px;">Compétences</h2>
                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                    <?php foreach ($comp_noms as $i => $nom_comp): 
                        if (empty($nom_comp)) continue;
                        $niveau = htmlspecialchars($comp_niveaux[$i] ?? '');
                    ?>
                        <div style="display: inline-block; background-color: #e7f3ff; color: #0056b3; padding: 8px 12px; border-radius: 20px; font-size: 13px; border: 1px solid #b3d9ff;">
                            <?php echo htmlspecialchars($nom_comp); ?>
                            <?php if ($niveau): ?><span style="margin-left: 5px; font-size: 11px; color: #666;"><?php echo $niveau; ?></span><?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
} else {
    echo '<p>Erreur: Aucune donnée reçue du formulaire.</p>';
}
?>