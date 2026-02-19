<?php 
include 'auth.php'; 
include 'db.php'; 
include 'header.php'; 

$admin_user = $_SESSION['username'];
$message = "";

// 1. Récupérez les identifiants de l'administrateur actuel pour vérifier le mot de passe.
$res = mysqli_query($conn, "SELECT * FROM admins WHERE username='$admin_user'");
$admin_data = mysqli_fetch_assoc($res);

if(isset($_POST['update_profile'])){
    $old_password = $_POST['old_password'];
    $new_username = mysqli_real_escape_string($conn, $_POST['new_username']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Tout d'abord, vérifiez l'ancien mot de passe.
    if($old_password === $admin_data['password']){
        
        if(!empty($new_password)){
            // S'il souhaite changer le mot de passe
            if($new_password === $confirm_password){
                $sql = "UPDATE admins SET username='$new_username', password='$new_password' WHERE username='$admin_user'";
                if(mysqli_query($conn, $sql)){
                    $_SESSION['username'] = $new_username;
                    $message = "<div class='alert alert-success'>Profil mis à jour avec succès !</div>";
                }
            } else {
                $message = "<div class='alert alert-danger'>Les nouveaux mots de passe ne correspondent pas !</div>";
            }
        } else {
            // Mise à jour du nom uniquement
            $sql = "UPDATE admins SET username='$new_username' WHERE username='$admin_user'";
            if(mysqli_query($conn, $sql)){
                $_SESSION['username'] = $new_username;
                $message = "<div class='alert alert-success'>Nom d'utilisateur mis à jour !</div>";
            }
        }
    } else {
        $message = "<div class='alert alert-danger'>L'ancien mot de passe est incorrect !</div>";
    }
}
?>

<div class="row justify-content-center text-start">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 border-top border-warning border-4">
            <div class="card-body p-4">
                <h4 class="card-title mb-4 text-primary"><i class="bi bi-person-gear"></i> Paramètres du Profil</h4>
                
                <?php echo $message; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-danger">Ancien mot de passe (Requis)</label>
                        <input type="password" name="old_password" class="form-control" placeholder="Entrez votre mot de passe actuel" required>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nouveau nom d'utilisateur</label>
                        <input type="text" name="new_username" class="form-control" value="<?php echo $_SESSION['username']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nouveau mot de passe</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Laissez vide pour ne pas changer">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Confirmer le nouveau mot de passe</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Confirmer le nouveau mot de passe">
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" name="update_profile" class="btn btn-warning w-100 fw-bold">
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>