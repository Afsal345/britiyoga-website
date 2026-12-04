<?php
/* Shared layout for the simple legal pages. Set $legalH1, $legalBody (HTML) and the usual header variables first. */
include dirname(__DIR__) . '/header.php';
?>
    <?php include __DIR__ . '/inner-banner.php'; ?>
    <section class="content-top-margin page-title page-title-small border-bottom-light border-top-light">
        <div class="container">
            <h1><?= e($legalH1) ?></h1>
            <?= breadcrumb_html([[$legalH1, $canonical]]) ?>
        </div>
    </section>
    <section class="welcome-area">
        <div class="container legal-content">
            <p><em>Last updated: <?= e($legalUpdated) ?></em></p>
<?= $legalBody ?>
        </div>
    </section>
<?php include dirname(__DIR__) . '/footer.php'; ?>
</body>

</html>
