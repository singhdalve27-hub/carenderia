</div> <!-- Isinasara ang .container wrapper ng header -->
</main>

<footer class="bg-dark text-white-50 py-4 mt-auto border-top border-secondary">
    <div class="container text-center text-md-between d-md-flex align-items-center justify-content-between">
        <p class="mb-2 mb-md-0 small">
            &copy; <?php echo date('Y'); ?> <span class="text-white fw-bold"><?php echo htmlspecialchars($store_name ?? 'Carenderia'); ?></span>. All Rights Reserved.
        </p>
        <p class="mb-0 small">
            Lutong Bahay, Swak sa Bulsa! | 
            <!-- Ginamit ang /carenderia/ para laging tama kahit nasa loob ng admin folder -->
            <a href="/carenderia/admin/login.php" class="text-secondary text-decoration-none small hover-white">Admin Portal</a>
        </p>
    </div>
</footer>

<!-- Bootstrap 5.3.3 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- INAYOS NA LINYA: Nilagyan ng absolute sub-folder path para laging mahanap ng browser -->
<script src="/carenderia/assets/js/main.js"></script>
</body>
</html>