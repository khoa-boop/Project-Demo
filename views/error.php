<div class="container">
    <h2>Error</h2>
    <div class="alert alert-danger text-center">
        <?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?>
    </div>
    <a href="index.php" class="btn btn-custom">Back to Home</a>
</div>