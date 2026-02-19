<?php 
include 'auth.php';
include 'db.php'; 
include 'header.php'; 

// --- 1. Gestion de la suppression du compte ---
if(isset($_GET['delete_acc'])){
    $id = intval($_GET['delete_acc']);
    // Note: La suppression ici supprimera automatiquement les liaisons utilisateurs via ON DELETE CASCADE
    mysqli_query($conn, "DELETE FROM app_details WHERE id = $id");
    header("Location: accounts.php");
    exit();
}

// --- 2. Gestion de l'ajout d'un nouveau compte ---
if(isset($_POST['create_acc'])){
    $app_id = intval($_POST['app_id']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $compte = mysqli_real_escape_string($conn, $_POST['compte']);
    $pass = mysqli_real_escape_string($conn, $_POST['pass']);

    $sql = "INSERT INTO app_details (app_id, role, compte, password) VALUES ('$app_id', '$role', '$compte', '$pass')";
    mysqli_query($conn, $sql);
    header("Location: accounts.php?success=1");
    exit();
}

// --- 3. Gestion de la mise à jour des données du compte ---
if(isset($_POST['update_acc'])){
    $id = intval($_POST['edit_id']);
    $role = mysqli_real_escape_string($conn, $_POST['edit_role']);
    $compte = mysqli_real_escape_string($conn, $_POST['edit_compte']);
    $pass = mysqli_real_escape_string($conn, $_POST['edit_pass']);

    $sql = "UPDATE app_details SET role='$role', compte='$compte', password='$pass' WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: accounts.php?updated=1");
    exit();
}
?>
<div class="row mb-3">
    <div class="col-md-4">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" id="accSearchInput" class="form-control" placeholder="Rechercher un compte ou application..." onkeyup="filterAccounts()">
        </div>
    </div>
</div>
<div class="card shadow-sm p-4 mb-4 border-0 border-top border-primary border-4 text-start">
    <h5 class="text-primary mb-3"><i class="bi bi-shield-lock-fill"></i> Créer un nouveau compte d'accès</h5>
    <form action="" method="POST" class="row g-3">
        <div class="col-md-3">
            <label class="small fw-bold">Choisir l'application</label>
            <select name="app_id" class="form-select" required>
                <option value="">-- Sélectionner --</option>
                <?php 
                $apps = mysqli_query($conn, "SELECT id, app_name FROM apps");
                while($a = mysqli_fetch_assoc($apps)) echo "<option value='{$a['id']}'>{$a['app_name']}</option>";
                ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="small fw-bold">Rôle (Role)</label>
            <input type="text" name="role" class="form-control" placeholder="Admin, User...">
        </div>
        <div class="col-md-3">
            <label class="small fw-bold">Identifiant (Login)</label>
            <input type="text" name="compte" class="form-control" required>
        </div>
        <div class="col-md-2">
            <label class="small fw-bold">Mot de passe</label>
            <input type="text" name="pass" class="form-control">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" name="create_acc" class="btn btn-primary w-100 shadow-sm">Créer le compte</button>
        </div>
    </form>
</div>

<div class="table-responsive bg-white p-3 shadow-sm rounded border text-start">
    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Application</th>
                <th>Rôle</th>
                <th>Identifiant (Login)</th>
                <th>Mot de passe</th>
                <th class="text-center">Opérations</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT ad.*, a.app_name FROM app_details ad JOIN apps a ON a.id = ad.app_id ORDER BY ad.id DESC");
            while($row = mysqli_fetch_assoc($res)){
                ?>
                <tr>
                    <td class="fw-bold text-primary"><?php echo $row['app_name']; ?></td>
                    <td><span class="badge bg-light text-dark border"><?php echo $row['role']; ?></span></td>
                    <td><code><?php echo $row['compte']; ?></code></td>
                    <td><code><?php echo $row['password']; ?></code></td>
                    <td class="text-center">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-warning" onclick='openEditAccModal(<?php echo json_encode($row); ?>)'>
                                <i class="bi bi-pencil-square"></i> Modifier
                            </button>
                            <a href="?delete_acc=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ? Tous les utilisateurs liés à ce compte seront détachés !')">
                                <i class="bi bi-trash"></i> Supprimer
                            </a>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="editAccModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content border-0 shadow text-start">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Modifier les paramètres techniques du compte</h5>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <input type="hidden" name="edit_id" id="edit_id">
                <div class="col-12">
                    <label class="small fw-bold">Application liée (Non modifiable ici)</label>
                    <input type="text" id="display_app_name" class="form-control bg-light" readonly>
                </div>
                <div class="col-md-6">
                    <label class="small fw-bold">Rôle (Role)</label>
                    <input type="text" name="edit_role" id="edit_role" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="small fw-bold">Identifiant (Login)</label>
                    <input type="text" name="edit_compte" id="edit_compte" class="form-control">
                </div>
                <div class="col-12">
                    <label class="small fw-bold">Mot de passe</label>
                    <input type="text" name="edit_pass" id="edit_pass" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="update_acc" class="btn btn-warning px-4">Enregistrer les modifications</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            </div>
        </form>
    </div>
</div>

<script>
// Fonction pour ouvrir la modal de modification et remplir les champs
function openEditAccModal(acc) {
    const modal = new bootstrap.Modal(document.getElementById('editAccModal'));
    document.getElementById('edit_id').value = acc.id;
    document.getElementById('display_app_name').value = acc.app_name;
    document.getElementById('edit_role').value = acc.role;
    document.getElementById('edit_compte').value = acc.compte;
    document.getElementById('edit_pass').value = acc.password;
    modal.show();
}
function filterAccounts() {
    let input = document.getElementById('accSearchInput').value.toLowerCase();
    let rows = document.querySelectorAll('table tbody tr');

    rows.forEach(row => {
        // Rechercher le texte de la ligne entière (Nom de l'application + Rôle + Identifiant)
        let rowData = row.innerText.toLowerCase();
        
        if (rowData.includes(input)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
}
</script>

<?php include 'footer.php'; ?>