<?php
/*
Template Name: Accueil
*/
?>
<?php get_header(); ?>

<?php $hero = get_field('hero'); ?>
<?php if($hero['image'] || $hero['titre'] || $hero['introduction']) : if($hero['titre']) $titre = $hero['titre']; ?>
    <section class="hero position-relative">
        <img class="z-n1 position-absolute top-0 start-0 h-100 w-100 object-fit-cover" src="<?= get_template_directory_uri(  ); ?>/assets/images/hero.jpg" alt="">
        <div class="container h-100">
            <div class="row h-100 d-flex align-items-center">
                <div class="col-12 col-lg-6 color-white">
                    <?php if(isset($titre)) : ?>
                        <h1 class="heading heading--n1">
                            <?= $titre; ?>
                        </h1>
                    <?php endif; ?>
                    <?= $hero['introduction']; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php $quicknav = get_field('acces_rapides'); ?>
<?php if($quicknav || $quicknav['doctolib']['url'] || $quicknav['dossier_patient']['url'] || $quicknav['pro_sante']['url']) : ?>
    <section class="quick-nav position-relative z-2 py-5">
        <div class="container">
            <div class="row bg-gradient-secondary rounded rounded-5 py-5 px-4 quick-nav__items gx-5">
                <?php if($quicknav['doctolib']): ?>
                    <a href="<?= $quicknav['doctolib']['url']; ?>" class="col-4 quick-nav__item d-flex flex-column gap-4 color-primary">
                        <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-rdv.svg" alt="" aria-hidden="true">
                        <h2 class="heading heading--n4"><?= $quicknav['doctolib']['texte']; ?></h2>
                    </a>
                <?php endif; ?>
                <?php if($quicknav['dossier_patient']): ?>
                <a href="<?= $quicknav['dossier_patient']['url']; ?>" class="col-4 quick-nav__item d-flex flex-column gap-4 color-primary">
                    <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-dossier.svg" alt="" aria-hidden="true">
                    <h2 class="heading heading--n4"><?= $quicknav['dossier_patient']['texte']; ?></h2>
                </a>
                <?php endif; ?>
                <?php if($quicknav['pro_sante']): ?>
                    <a href="<?= $quicknav['pro_sante']['url']; ?>" class="col-4 quick-nav__item d-flex flex-column gap-4 color-primary">
                        <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-pro.svg" alt="" aria-hidden="true">
                        <h2 class="heading heading--n4"><?= $quicknav['pro_sante']['texte']; ?></h2>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php $examens = get_field('examens'); ?>
<?php if($examens && !empty($examens['liste_examens'])): ?>
    <section class="examens" id="examens">
        <div class="container">
            <div class="row mb-5">
                <?php if($examens['sur-titre']): ?>
                    <div class="col-12">
                        <p class="text-uppercase"><?= $examens['sur-titre']; ?></p>
                    </div>
                <?php endif; ?>
                <div class="col-md-6">
                    <?php foreach($examens['liste_examens'] as $index => $examen): ?>
                        <?php if($index == 0 && $examens['titre']): ?>
                            <h2 class="heading heading--n1 color-primary mb-4"><?= $examens['titre']; ?></h2>
                        <?php endif; ?>
                        <div class="mb-5">
                            <div class="d-flex flex-row gap-2 mb-3">
                                <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-radiodiagnostic.svg" alt="" aria-hidden="true">
                                <h3 class="color-primary"><?= $examen['titre']; ?></h3>
                            </div>
                            <?= $examen['description']; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="col-md-5 offset-md-1">
                    <?php foreach($examens['liste_examens'] as $index => $examen): ?>
                        <div class="examens__image mb-5">
                            <img class="rounded rounded-3" src="<?= get_template_directory_uri(  ); ?>/assets/images/hero.jpg" alt="" aria-hidden="true">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php $infos = get_field('informations'); ?>
<?php if($infos['titre'] || $infos['sur-titre'] || $infos['contact']): ?>
    <section class="nous-trouver color-white py-5" id="nous-trouver">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-6">
                    <?php if($infos['sur-titre']): ?>
                        <p class="text-uppercase"><?= $infos['sur-titre']; ?></p>
                    <?php endif; ?>
                    <?php if($infos['titre']): ?>
                        <h2 class="heading heading--n2 mb-4"><?= $infos['titre']; ?></h2>
                    <?php endif; ?>
                    <?= $infos['contact']; ?>
                </div>
                <div class="col-lg-6">
                    <img class="rounded" src="<?= get_template_directory_uri(  ); ?>/assets/images/hero.jpg" alt="" aria-hidden="true">
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php $centre = get_field('centre'); ?>
<?php if($centre['titre'] || $centre['sur-titre'] || $centre['texte'] || $centre['equipements']): ?>
    <section class="notre-centre py-5" id="notre-centre">
        <div class="container py-5">
            <div class="row">
                <div class="col-12 col-lg-6 offset-lg-3 text-center">
                    <?php if($centre['sur-titre']): ?>
                        <p class="text-uppercase"><?= $centre['sur-titre']; ?></p>
                    <?php endif; ?>
                    <?php if($centre['titre']): ?>
                        <h2 class="heading heading--n2">
                            <?= $centre['titre']; ?>
                        </h2>
                    <?php endif; ?>
                    <?= $centre['texte']; ?>
                </div>
                <div class="col-12 my-4">
                    <img class="rounded" src="<?= get_template_directory_uri(  ); ?>/assets/images/hero.jpg" alt="" aria-hidden="true">
                </div>
                <div class="col-md-6">
                    <img class="rounded" src="<?= get_template_directory_uri(  ); ?>/assets/images/hero.jpg" alt="" aria-hidden="true">
                </div>
                <?php $equipements = $centre['equipements']; if($equipements): ?>
                    <div class="col-md-6 position-relative d-flex align-items-center">
                        <div class="mb-5 pb-5">
                            <h3 class="heading heading--n2"><?= $equipements['titre']; ?></h3>
                            <?= $equipements['texte']; ?>
                        </div>
                        <div class="rounded rounded-4 position-absolute start-0 bottom-0 translate-middle-x mb-5 bg-primary color-white d-flex flex-row gap-4">
                            <?php foreach($equipements['chiffre_cles'] as $chiffre_cle): ?>
                                <div class="d-flex flex-column justify-items-center gap-2 p-3">
                                    <p class="mb-0"><?= $chiffre_cle['chiffre']; ?></p>
                                    <p class="mb-0"><?= $chiffre_cle['texte']; ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php $services = get_field('nos-services'); 
if($services['titre'] || $services['sur-titre'] || $services['avantages']) : ?>
    <section class="nos-services py-5" id="nos-services">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-6">
                    <?php if($services['sur-titre']): ?>
                        <p class="text-uppercase"><?= $services['sur-titre']; ?></p>
                    <?php endif; ?>
                    <?php if($services['titre']): ?>
                        <h2 class="heading heading--n2 mb-4"><?= $services['titre']; ?></h2>
                    <?php endif; ?>
                    <?= $services['tableau']; ?>
                </div>
                <?php if($services['avantages']): ?>
                    <div class="col-md-6">
                        <?php foreach($services['avantages'] as $avantage): ?>
                            <h3 class="heading heading--n4 mb-3 mt-5 color-primary">
                                <img class="me-1" height="32" width="32" src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-plus-accent.svg" alt="" aria-hidden="true" /> 
                                <?= $avantage['titre']; ?>
                            </h3>
                            <?= $avantage['texte']; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php get_footer(); ?>
