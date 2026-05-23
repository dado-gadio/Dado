<?php
$colis = json_decode(file_get_contents("colis.json"), true) ?? [];

if (isset($_POST['btnAjout'])) {
    $c = ["numero" => $_POST['numero'], "client" => $_POST['client'], "telephone" => $_POST['tel'], "description" => $_POST['desc'], "statut" => $_POST['statut']];
    isset($_GET['m']) ? $colis[$_GET['m']] = $c : $colis[] = $c;
    file_put_contents("colis.json", json_encode($colis, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("location: index.php"); exit;
}

if (isset($_GET['s'])) {
    array_splice($colis, $_GET['s'], 1);
    file_put_contents("colis.json", json_encode($colis, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("location: index.php"); exit;
}

$mod = isset($_GET['m']) ? $colis[$_GET['m']] : [];
$r = $_GET['r'] ?? '';
$liste = $r ? array_filter($colis, fn($c) => str_contains($c['numero'], $r) || str_contains($c['telephone'], $r)) : $colis;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi de Colis</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
<h1 class="text-center text-primary">Suivi de Colis</h1>
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <form method="post">
                    <div class="card-header bg-primary text-white text-uppercase">Ajouter Colis</div>
                    <div class="card-body">
                        <label>Numéro</label>
                        <label>Client</label>
                        <label>Téléphone</label>
                        <label>Description</label>
                        <label>Statut</label>
                        <select class="form-control" name="statut">
                            <?php foreach (['En attente', 'En cours', 'Livré'] as $s): ?>
                                <option <?= ($mod['statut'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="mt-2">
                            <button class="btn btn-primary" name="btnAjout">Enregistrer</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white text-uppercase">Liste des Colis</div>
                <div class="card-body">
                    <form>
                    </form>
                    <table class="table table-bordered">
                        <tr><th>#</th><th>Numéro</th><th>Client</th><th>Téléphone</th><th>Description</th><th>Statut</th><th>Action</th></tr>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= $c['numero'] ?></td>
                            <td><?= $c['client'] ?></td>
                            <td><?= $c['telephone'] ?></td>
                            <td><?= $c['description'] ?></td>
                            <td><?= $c['statut'] ?></td>
                            <td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>