<?php 
include 'auth.php';
include 'db.php'; 
include 'header.php'; 

// --- 1. Gestion de la suppression ---
if(isset($_GET['delete_user'])){
    $id = intval($_GET['delete_user']);
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    header("Location: users.php");
    exit();
}

// --- 2. Gestion de la mise à jour (Edit) ---
if(isset($_POST['update_user'])){
    $id = intval($_POST['edit_id']);
    $nom = mysqli_real_escape_string($conn, $_POST['edit_nom']);
    $pre = mysqli_real_escape_string($conn, $_POST['edit_prenom']);
    $dir = mysqli_real_escape_string($conn, $_POST['edit_direction']);
    $ser = mysqli_real_escape_string($conn, $_POST['edit_service']);
    $grd = mysqli_real_escape_string($conn, $_POST['edit_grade']);
    $tel = mysqli_real_escape_string($conn, $_POST['edit_tel']);

    mysqli_query($conn, "UPDATE users SET nom='$nom', prenom='$pre', direction='$dir', service='$ser', grade='$grd', telephone='$tel' WHERE id=$id");
    header("Location: users.php?updated=1");
    exit();
}

// --- 3. Gestion de l'enregistrement (Nouvel utilisateur) ---
if(isset($_POST['save_all'])){
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $pre = mysqli_real_escape_string($conn, $_POST['prenom']);
    $tel = mysqli_real_escape_string($conn, $_POST['tel']);
    $dir = mysqli_real_escape_string($conn, $_POST['direction']);
    $ser = mysqli_real_escape_string($conn, $_POST['service']);
    $grd = mysqli_real_escape_string($conn, $_POST['grade']);
    $acc_id = intval($_POST['account_id']);

    // Insertion de l'utilisateur
    $sql_user = "INSERT INTO users (nom, prenom, telephone, direction, service, grade) VALUES ('$nom', '$pre', '$tel', '$dir', '$ser', '$grd')";
    if(mysqli_query($conn, $sql_user)){
        $user_id = mysqli_insert_id($conn);
        // Liaison de l'utilisateur au compte dans la table intermédiaire
        mysqli_query($conn, "INSERT INTO user_accounts (user_id, account_id) VALUES ('$user_id', '$acc_id')");
        header("Location: users.php?success=1");
        exit();
    }
}
?>
<div class="row mb-3">
    <div class="col-md-4">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" id="userSearchInput" class="form-control" placeholder="Rechercher un utilisateur, service ou application..." onkeyup="filterUsers()">
        </div>
    </div>
</div>
<div class="card shadow-sm p-4 mb-4 border-0 border-top border-primary border-4">
    <h5 class="text-primary mb-4"><i class="bi bi-person-plus-fill"></i> Ajouter un nouvel utilisateur et détails du compte</h5>
    <form action="" method="POST" class="row g-3">
        <div class="col-md-3">
            <label class="form-label fw-bold">1. Application</label>
            <select id="app_select" class="form-select" required onchange="fetchAccounts(this.value)">
                <option value="">-- Choisir l'application --</option>
                <?php 
                $apps = mysqli_query($conn, "SELECT id, app_name FROM apps");
                while($a = mysqli_fetch_assoc($apps)) echo "<option value='{$a['id']}'>{$a['app_name']}</option>";
                ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-bold">2. Compte</label>
            <select id="account_select" name="account_id" class="form-select" required disabled>
                <option value="">-- Choisir d'abord l'application --</option>
            </select>
        </div>
        <div class="col-md-3"><label class="form-label fw-bold">Nom</label><input type="text" name="nom" class="form-control" required></div>
        <div class="col-md-3"><label class="form-label fw-bold">Prénom</label><input type="text" name="prenom" class="form-control" required></div>
        <div class="col-md-3"><label class="form-label fw-bold">Téléphone</label><input type="text" name="tel" class="form-control"></div>
        <div class="col-md-3"><label class="form-label fw-bold">Direction</label><input type="text" name="direction" class="form-control"></div>
        <div class="col-md-3"><label class="form-label fw-bold">Service</label><input type="text" name="service" class="form-control"></div>
        <div class="col-md-3"><label class="form-label fw-bold">Grade</label><input type="text" name="grade" class="form-control"></div>
        <div class="col-12 text-end mt-3"><button type="submit" name="save_all" class="btn btn-primary px-5">Enregistrer les données</button></div>
    </form>
</div>

<div class="table-responsive bg-white p-3 shadow-sm rounded border text-start">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th>Nom et Prénom</th>
                <th>Téléphone</th>
                <th>Administration (Dir/Serv/Grade)</th>
                <th>Compte (App/Login/Pass)</th>
                <th class="no-print">Opérations</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT u.*, a.app_name, ad.compte, ad.password 
                      FROM users u
                      JOIN user_accounts ua ON u.id = ua.user_id
                      JOIN app_details ad ON ua.account_id = ad.id
                      JOIN apps a ON ad.app_id = a.id
                      ORDER BY u.id DESC";
            $res = mysqli_query($conn, $query);
            while($row = mysqli_fetch_assoc($res)){
                ?>
                <tr id="user-row-<?php echo $row['id']; ?>">
                    <td class="fw-bold"><?php echo $row['nom'] . " " . $row['prenom']; ?></td>
                    <td><?php echo $row['telephone']; ?></td>
                    <td>
                        <small><b>Direction:</b> <?php echo $row['direction']; ?></small><br>
                        <small><b>Service:</b> <?php echo $row['service']; ?></small><br>
                        <small><b>Grade:</b> <?php echo $row['grade']; ?></small>
                    </td>
                    <td>
                        <span class="badge bg-primary mb-1"><?php echo $row['app_name']; ?></span><br>
                        <small><b>Login:</b> <code><?php echo $row['compte']; ?></code></small><br>
                        <small><b>Pass:</b> <code><?php echo $row['password']; ?></code></small>
                    </td>
                    <td class="no-print text-center">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-danger" title="Imprimer" onclick="printUserReport(<?php echo $row['id']; ?>)"><i class="bi bi-printer"></i></button>
                            <button class="btn btn-sm btn-warning" title="Modifier" onclick='openEditUserModal(<?php echo json_encode($row); ?>)'><i class="bi bi-pencil"></i></button>
                            <a href="?delete_user=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Confirmer la suppression ?')"><i class="bi bi-trash"></i></a>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content text-start">
            <div class="modal-header bg-warning text-dark d-flex justify-content-between">
                <h5 class="modal-title">Modifier les informations de l'employé</h5>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <input type="hidden" name="edit_id" id="edit_id">
                <div class="col-md-6"><label>Nom</label><input type="text" name="edit_nom" id="edit_nom" class="form-control"></div>
                <div class="col-md-6"><label>Prénom</label><input type="text" name="edit_prenom" id="edit_prenom" class="form-control"></div>
                <div class="col-md-12"><label>Direction</label><input type="text" name="edit_direction" id="edit_direction" class="form-control"></div>
                <div class="col-md-6"><label>Service</label><input type="text" name="edit_service" id="edit_service" class="form-control"></div>
                <div class="col-md-6"><label>Grade</label><input type="text" name="edit_grade" id="edit_grade" class="form-control"></div>
                <div class="col-md-12"><label>Téléphone</label><input type="text" name="edit_tel" id="edit_tel" class="form-control"></div>
            </div>
            <div class="modal-footer"><button type="submit" name="update_user" class="btn btn-warning">Mettre à jour</button></div>
        </form>
    </div>
</div>

<script>
function fetchAccounts(appId) {
    const accSelect = document.getElementById('account_select');
    if (!appId) { accSelect.disabled = true; accSelect.innerHTML = '<option value="">-- Choisir d\'abord l\'application --</option>'; return; }
    
    fetch('get_accounts.php?app_id=' + appId)
        .then(res => res.json())
        .then(data => {
            accSelect.disabled = false;
            let opt = '<option value="">-- Choisir le compte --</option>';
            data.forEach(acc => { opt += `<option value="${acc.id}">${acc.compte}</option>`; });
            accSelect.innerHTML = opt;
        });
}

function openEditUserModal(user) {
    const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
    document.getElementById('edit_id').value = user.id;
    document.getElementById('edit_nom').value = user.nom;
    document.getElementById('edit_prenom').value = user.prenom;
    document.getElementById('edit_direction').value = user.direction;
    document.getElementById('edit_service').value = user.service;
    document.getElementById('edit_grade').value = user.grade;
    document.getElementById('edit_tel').value = user.telephone;
    modal.show();
}

function printUserReport(userId) {
    var row = document.getElementById('user-row-' + userId);
    var nomPre = row.cells[0].innerText;
    var tel = row.cells[1].innerText;
    var adminData = row.cells[2].innerHTML;
    var accountData = row.cells[3].innerHTML;

    var printWindow = window.open('', '', 'height=800,width=900');
    printWindow.document.write('<html><head><title>Fiche d\'information</title>');
    printWindow.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">');
    printWindow.document.write('<style>body{padding:40px; font-family:Arial;} .card-report{border:2px solid #000; padding:20px;}</style></head><body>');
    printWindow.document.write('<div class="card-report">');
    printWindow.document.write('<h2 class="text-center border-bottom pb-2 mb-4">Fiche d\'accès de l\'employé</h2>');
    printWindow.document.write('<table class="table table-bordered">');
    printWindow.document.write('<tr><th class="table-light" width="30%">Nom et Prénom</th><td>' + nomPre + '</td></tr>');
    printWindow.document.write('<tr><th class="table-light">Téléphone</th><td>' + tel + '</td></tr>');
    printWindow.document.write('<tr><th class="table-light">Détails Administratifs</th><td>' + adminData + '</td></tr>');
    printWindow.document.write('<tr><th class="table-light">Données Système</th><td>' + accountData + '</td></tr>');
    printWindow.document.write('</table>');
    printWindow.document.write('<div class="mt-5 d-flex justify-content-between"><span>Signature de l\'employé</span><span>Cachet du service</span></div>');
    printWindow.document.write('</div></body></html>');
    printWindow.document.close();
    setTimeout(function() { printWindow.print(); printWindow.close(); }, 500);
}
function filterUsers() {
    let input = document.getElementById('userSearchInput').value.toLowerCase();
    // Nous sélectionnons toutes les lignes du tableau contenues dans le corps du tableau (tbody).
    let rows = document.querySelectorAll('table tbody tr');

    rows.forEach(row => {
        // Nous regroupons tout le texte des cellules sur une seule ligne afin de faciliter une recherche exhaustive.
        let rowText = row.innerText.toLowerCase();
        
        if (rowText.includes(input)) {
            row.style.display = ""; // montrer
        } else {
            row.style.display = "none"; // cacher
        }
    });
}
</script>

<?php include 'footer.php'; ?>