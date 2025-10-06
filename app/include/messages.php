<?php if (isset($_SESSION['message'])): ?>

<div class="msg <?php echo $_SESSION['type']; ?>">
    <i class="fas fa-envelope"></i> <?php echo $_SESSION['message']; ?>
</div>
<?php 
unset($_SESSION['message']); 
unset($_SESSION['type']); 
?>
<?php endif; ?>