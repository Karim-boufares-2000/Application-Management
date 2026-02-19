<?php
include 'auth.php';
include 'db.php';
$app_id = intval($_GET['app_id']);

// 1. Récupération des informations de l'application
$app_res = mysqli_query($conn, "SELECT * FROM apps WHERE id = $app_id");
$app = mysqli_fetch_assoc($app_res);

if(!$app) { echo "Application non trouvée."; exit; }
?>

<div class="row mb-4 text-start">
    <div class="col-md-12">
        <h6 class="text-secondary border-bottom pb-2">Informations Techniques (Index)</h6>
        <p><strong>Lien / Chemin :</strong> <a href="<?php echo $app['url']; ?>" target="_blank"><?php echo $app['url']; ?></a></p>
        <p><strong>DNS :</strong> <?php echo $app['dns']; ?></p>
        <p><strong>Description :</strong> <?php echo $app['description']; ?></p>
    </div>
</div>

<div class="row mb-4 text-start">
    <div class="col-md-12">
        <h6 class="text-secondary border-bottom pb-2">Comptes et Utilisateurs Associés (Accounts & Users)</h6>
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Identifiant (Login)</th>
                        <th>Mot de passe</th>
                        <th>Rôle</th>
                        <th>Utilisateurs autorisés</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Récupération des comptes associés à l'application
                    $acc_res = mysqli_query($conn, "SELECT * FROM app_details WHERE app_id = $app_id");
                    if(mysqli_num_rows($acc_res) > 0) {
                        while($acc = mysqli_fetch_assoc($acc_res)) {
                            echo "<tr>
                                    <td><code>{$acc['compte']}</code></td>
                                    <td><code>{$acc['password']}</code></td>
                                    <td>{$acc['role']}</td>
                                    <td>";
                            
                            // Récupération des utilisateurs associés à ce compte spécifique
                            $aid = $acc['id'];
                            $user_res = mysqli_query($conn, "SELECT u.nom, u.prenom FROM users u 
                                                           JOIN user_accounts ua ON ua.user_id = u.id 
                                                           WHERE ua.account_id = $aid");
                            
                            if(mysqli_num_rows($user_res) > 0) {
                                while($u = mysqli_fetch_assoc($user_res)) {
                                    echo "<span class='badge bg-info m-1'>{$u['nom']} {$u['prenom']}</span>";
                                }
                            } else {
                                echo "<span class='text-muted small'>Aucun utilisateur</span>";
                            }
                            
                            echo "</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center'>Aucun compte enregistré pour cette application</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>