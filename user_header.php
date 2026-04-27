<?php
// Nota: NON inserito session_start() qui perchè già inserito nel file principale
?>
<div class='user-div' id='user-div-account'>
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="acquisti.php" class="user-logged-text">
            👤 <?php echo htmlspecialchars($_SESSION['user_nome']); ?>
        </a>
        <a href="logout.php" style="color: #ff4d4d; margin-left: 15px; font-size: 13px;">Esci</a>
    <?php else: ?>
        <a href="login.php" class="user-logged-text">Accedi / Registrati</a>
    <?php endif; ?>
</div>