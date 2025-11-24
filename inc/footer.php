</main> <!-- /container -->
 
<footer class="bg-light border-top">
    <div class="container text-center my-4">
        <p>&copy;2025 - Senac PR - Prof. Djonatan Piehowiak</p>
    </div>
   
</footer>
 
<?php
// Inclui todos os modais
foreach (glob(COMPONENTS_PATH . 'modal/*.php') as $modalFile) {
    include $modalFile;
}
?>
 
<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo JS_URL; ?>main.js"></script>
<script src="<?php echo JS_URL; ?>mascaras.js"></script>
<script src="<?php echo JS_URL; ?>buscaCEP.js"></script>
<script src="<?php echo JS_URL; ?>modal.js"></script>
<script src="<?php echo JS_URL; ?>deleteModal.js"></script>
 
<script>
    const FORGOT_PASSWORD_URL = "<?php echo MODULES_URL; ?>users/forgot_password.php";
</script>
<script src="<?php echo JS_URL; ?>forgotPassword.js"></script>
 
</body>
</html>
 