<?php 
include 'auth.php';
include 'db.php'; 
include 'header.php'; 

// --- 1. Gestion de la suppression de l'application ---
if(isset($_GET['delete_app'])){
    $id = intval($_GET['delete_app']);
    mysqli_query($conn, "DELETE FROM apps WHERE id = $id");
    header("Location: index.php");
    exit();
}

// --- 2. Gestion de l'ajout d'une nouvelle application ---
if(isset($_POST['save_app'])){
    $name = mysqli_real_escape_string($conn, $_POST['app_name']);
    $type = $_POST['app_type'];
    $net = $_POST['network'];
    $url = mysqli_real_escape_string($conn, $_POST['url']);
    $dns = mysqli_real_escape_string($conn, $_POST['dns']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    $img_name = $_FILES['image']['name'];
    if($img_name){
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$img_name);
    }

    $sql = "INSERT INTO apps (app_name, app_type, network, url, dns, description, app_image) 
            VALUES ('$name', '$type', '$net', '$url', '$dns', '$desc', '$img_name')";
    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit();
}

// --- 3. Gestion de la mise à jour (Modification) ---
if(isset($_POST['update_app'])){
    $id = intval($_POST['edit_id']);
    $name = mysqli_real_escape_string($conn, $_POST['edit_name']);
    $type = $_POST['edit_type'];
    $net = $_POST['edit_network'];
    $url = mysqli_real_escape_string($conn, $_POST['edit_url']);
    $dns = mysqli_real_escape_string($conn, $_POST['edit_dns']);
    $desc = mysqli_real_escape_string($conn, $_POST['edit_description']);

    $sql = "UPDATE apps SET app_name='$name', app_type='$type', network='$net', url='$url', dns='$dns', description='$desc' WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit();
}
?>
<div class="row mb-3">
    <div class="col-md-4">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" id="searchInput" class="form-control" placeholder="Rechercher une application..." onkeyup="searchApps()">
        </div>
    </div>
</div>
<div class="card shadow-sm p-4 mb-4 border-0 border-top border-primary border-4 text-start">
    <h5 class="text-primary mb-3"><i class="bi bi-plus-circle-fill"></i> Ajouter une nouvelle application</h5>
    <form action="" method="POST" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-3">
            <label class="small fw-bold">Nom de l'application</label>
            <input type="text" name="app_name" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="small fw-bold">Type (W/D)</label>
            <select name="app_type" class="form-select">
                <option value="Web">Web (W)</option>
                <option value="Desktop">Desktop (D)</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="small fw-bold">Réseau (L/H/I)</label>
            <select name="network" class="form-select">
                <option value="Local">Local (L)</option>
                <option value="Hybrid">Hybrid (H)</option>
                <option value="Internet">Internet (I)</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="small fw-bold">URL</label>
            <input type="text" name="url" class="form-control" placeholder="http://...">
        </div>
        <div class="col-md-4">
            <label class="small fw-bold">DNS</label>
            <input type="text" name="dns" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="small fw-bold">Icône</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="col-md-12">
            <label class="small fw-bold">Description</label>
            <textarea name="description" class="form-control" rows="2"></textarea>
        </div>
        <div class="col-12 text-end">
            <button type="submit" name="save_app" class="btn btn-primary px-5 shadow-sm">Enregistrer</button>
        </div>
    </form>
</div>

<div class="row" id="apps-container">
    <?php
    $res = mysqli_query($conn, "SELECT * FROM apps ORDER BY id DESC");
    while($row = mysqli_fetch_assoc($res)){
        $img = !empty($row['app_image']) ? "uploads/".$row['app_image'] : "https://via.placeholder.com/150";
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="<?php echo $img; ?>" class="card-img-top" style="height:140px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="fw-bold"><?php echo $row['app_name']; ?></h6>
                    <div class="mb-2">
                        <span class="badge bg-light text-dark border"><?php echo $row['app_type']; ?></span>
                        <span class="badge bg-secondary"><?php echo $row['network']; ?></span>
                    </div>
                    <p class="text-muted small"><?php echo mb_strimwidth($row['description'], 0, 80, "..."); ?></p>
                    
                    <div class="btn-group w-100 mt-2">
                        <button class="btn btn-info btn-sm text-white" onclick="showAppDetails(<?php echo $row['id']; ?>)">Ouvrir</button>
                        <button class="btn btn-warning btn-sm" onclick='openEditModal(<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, "UTF-8"); ?>)'>Modifier</button>
                        <a href="?delete_app=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette application ?')">Supprimer</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<div class="modal fade" id="appDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg text-start">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-eye"></i> Détails de l'application</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalContent">
                <div class="text-center"><div class="spinner-border text-primary"></div></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editAppModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog text-start">
        <form method="POST" class="modal-content border-0 shadow">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Modifier l'application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <input type="hidden" name="edit_id" id="edit_id">
                <div class="col-12"><label class="small fw-bold">Nom</label><input type="text" name="edit_name" id="edit_name" class="form-control" required></div>
                <div class="col-md-6"><label class="small fw-bold">Type</label><select name="edit_type" id="edit_type" class="form-select"><option value="Web">Web</option><option value="Desktop">Desktop</option></select></div>
                <div class="col-md-6"><label class="small fw-bold">Réseau</label><select name="edit_network" id="edit_network" class="form-select"><option value="Local">Local</option><option value="Hybrid">Hybrid</option><option value="Internet">Internet</option></select></div>
                <div class="col-12"><label class="small fw-bold">URL</label><input type="text" name="edit_url" id="edit_url" class="form-control"></div>
                <div class="col-12"><label class="small fw-bold">DNS</label><input type="text" name="edit_dns" id="edit_dns" class="form-control"></div>
                <div class="col-12"><label class="small fw-bold">Description</label><textarea name="edit_description" id="edit_description" class="form-control"></textarea></div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="update_app" class="btn btn-warning">Enregistrer</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAppDetails(appId) {
    const modal = new bootstrap.Modal(document.getElementById('appDetailsModal'));
    modal.show();
    fetch('get_full_details.php?app_id=' + appId)
        .then(res => res.text())
        .then(html => document.getElementById('modalContent').innerHTML = html);
}

function openEditModal(app) {
    // Veillez à remplir les champs avec les noms corrects utilisés en PHP.
    document.getElementById('edit_id').value = app.id;
    document.getElementById('edit_name').value = app.app_name;
    document.getElementById('edit_type').value = app.app_type;
    document.getElementById('edit_network').value = app.network;
    document.getElementById('edit_url').value = app.url;
    document.getElementById('edit_dns').value = app.dns;
    document.getElementById('edit_description').value = app.description;
    
    const modal = new bootstrap.Modal(document.getElementById('editAppModal'));
    modal.show();
}

function searchApps() {
    let input = document.getElementById('searchInput').value.toLowerCase();
    let cards = document.querySelectorAll('#apps-container .col-md-4');
    
    cards.forEach(card => {
        let title = card.querySelector('.fw-bold').innerText.toLowerCase();
        let desc = card.querySelector('.small').innerText.toLowerCase();
        if (title.includes(input) || desc.includes(input)) {
            card.style.display = "";
        } else {
            card.style.display = "none";
        }
    });
}
</script>

<?php include 'footer.php'; ?>