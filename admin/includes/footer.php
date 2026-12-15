<?php
/**
 * ============================================================
 *  Shared Footer + Scripts
 *  Optional extra page scripts: $extraScripts (string)
 * ============================================================
 */
?>
        </div><!-- /.container-fluid -->
    </main><!-- /.layout-content -->

    <footer class="app-footer">
        <div>
            <i class="fa-solid fa-car-side text-teal me-1"></i>
            <i class="fa-solid fa-utensils text-teal me-1"></i>
            <strong><?= e(get_setting('company_name', 'Shri Kamachi Catering & Call Taxi')) ?></strong>
        </div>
        <div>Admin Panel · © <?= date('Y') ?> · All rights reserved</div>
    </footer>

</div><!-- /.layout-wrapper -->

<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<!-- Panel scripts -->
<script src="<?= admin_base() ?>js/script.js"></script>
<?php if (!empty($extraScripts)): ?>
    <?= $extraScripts ?>
<?php endif; ?>

</body>
</html>
