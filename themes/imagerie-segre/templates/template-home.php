<?php
/*
Template Name: Accueil
*/
?>
<?php get_header(); ?>

<?php $hero = get_field('hero'); ?>
<?php if($hero['image'] || $hero['titre'] || $hero['introduction']) : if($hero['titre']) $titre = $hero['titre']; ?>
    <section class="hero position-relative">
        <?php if($hero['image']): ?>
            <?= wp_get_attachment_image( $hero['image'], 'original', false, ['class' => 'z-n1 position-absolute top-0 start-0 h-100 w-100 object-fit-cover'] ); ?>
        <?php endif; ?>
        <div class="container h-100">
            <div class="row h-100 d-flex align-items-center">
                <div class="col-12 col-lg-6 color-white mb-5">
                    <?php if(isset($titre)) : ?>
                        <h1 class="heading heading--n1 mb-5">
                            <?= $titre; ?>
                        </h1>
                    <?php endif; ?>
                    <?= $hero['introduction']; ?>
                </div>
            </div>
        </div>
        <?php $quicknav = get_field('acces_rapides'); ?>
        <?php if($quicknav || $quicknav['doctolib']['url'] || $quicknav['dossier_patient']['url'] || $quicknav['pro_sante']['url']) : ?>
            <section class="quick-nav position-relative z-2 pt-md-5">
                <div class="container">
                    <div class="row bg-gradient-secondary rounded rounded-5 py-4 py-md-5 quick-nav__items gx-5">
                        <?php if($quicknav['doctolib']): ?>
                            <a href="<?= $quicknav['doctolib']['url']; ?>" target="_blank" class="col-12 col-md-4 py-3 py-md-0 px-4 px-md-5 quick-nav__item d-flex flex-row flex-md-column gap-4 color-primary">
                                <!-- <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-rdv.svg" alt="" aria-hidden="true"> -->
                                <h2 class="heading heading--n4"><?= $quicknav['doctolib']['texte']; ?></h2>
                            </a>
                        <?php endif; ?>
                        <?php if($quicknav['dossier_patient']): ?>
                        <a href="<?= $quicknav['dossier_patient']['url']; ?>" target="_blank" class="col-12 col-md-4 py-3 py-md-0 px-4 px-md-5 quick-nav__item d-flex flex-row flex-md-column gap-4 color-primary">
                            <!-- <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-dossier.svg" alt="" aria-hidden="true"> -->
                            <h2 class="heading heading--n4"><?= $quicknav['dossier_patient']['texte']; ?></h2>
                        </a>
                        <?php endif; ?>
                        <?php if($quicknav['pro_sante']): ?>
                            <a href="<?= $quicknav['pro_sante']['url']; ?>" target="_blank" class="col-12 col-md-4 py-3 py-md-0 px-4 px-md-5 quick-nav__item d-flex flex-row flex-md-column gap-4 color-primary">
                                <!-- <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-pro.svg" alt="" aria-hidden="true"> -->
                                <h2 class="heading heading--n4"><?= $quicknav['pro_sante']['texte']; ?></h2>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php $examens = get_field('examens'); ?>
<?php if($examens && !empty($examens['liste_examens'])): ?>
    <section class="examens mb-5" id="examens">
        <div class="container position-relative px-md-0">
            <div class="row">
                <div class="col-md-5 examens__list position-relative">
                    <?php foreach($examens['liste_examens'] as $index => $examen): ?>
                        <div>
                            <?php if($index == 0 && $examens['titre']): ?>
                                <?php if($examens['sur-titre']): ?>
                                    <p class="text-uppercase mb-0"><?= $examens['sur-titre']; ?></p>
                                <?php endif; ?>
                                <h2 class="heading heading--n2 color-primary mb-4"><?= $examens['titre']; ?></h2>
                            <?php endif; ?>
                            <div class="examens__item" data-examen="examen-<?php echo $index + 1; ?>">
                                <div class="d-flex flex-row gap-2 mb-3">
                                    <!-- <img src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-radiodiagnostic.svg" alt="" aria-hidden="true" loading="lazy"> -->
                                    <h3 class="color-primary"><?= $examen['titre']; ?></h3>
                                </div>
                                <?= $examen['description']; ?>
                            </div>
                            <div class="examens__image d-md-none mb-5 <?= ($index == 0) ? 'active' : ''; ?>" id="examen-<?php echo $index + 1; ?>">
                                <?= wp_get_attachment_image( $examen['image'], 'original', false, ['class' => 'rounded rounded-4'] ); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="col-md-6 offset-md-1 d-none d-md-block">
                    <div class="examens__content position-sticky top-0">
                        <div class="examens__images position-relative">
                            <?php foreach($examens['liste_examens'] as $index => $examen): ?>
                                <div class="examens__image d-none d-md-block mb-5 <?= ($index == 0) ? 'active' : ''; ?>" id="examen-<?php echo $index + 1; ?>">
                                    <?= wp_get_attachment_image( $examen['image'], 'original', false, ['class' => 'rounded rounded-4'] ); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php $infos = get_field('informations'); ?>
<?php if($infos['titre'] || $infos['sur-titre'] || $infos['contact']): ?>
    <section class="nous-trouver color-white py-md-5" id="nous-trouver">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-6 d-flex flex-column justify-content-center mb-5 mb-md-0">
                    <?php if($infos['sur-titre']): ?>
                        <p class="text-uppercase"><?= $infos['sur-titre']; ?></p>
                    <?php endif; ?>
                    <?php if($infos['titre']): ?>
                        <h2 class="heading heading--n3 mb-4"><?= $infos['titre']; ?></h2>
                    <?php endif; ?>
                    <?= $infos['contact']; ?>
                </div>
                <div class="col-lg-6">
                    <?= wp_get_attachment_image( $infos['image'], 'original', false, ['class' => 'rounded-4'] ); ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php $centre = get_field('centre'); $equipements = get_field('equipements'); ?>
<?php if($centre['titre'] || $centre['sur-titre'] || $centre['texte'] || $equipements['titre'] || $equipements['liste']): ?>
    <section class="notre-centre py-5 mt-4" id="notre-centre">
        <div class="container py-5">
            <div class="row">
                <div class="col-12 col-lg-8 offset-lg-2 text-md-center">
                    <?php if($centre['sur-titre']): ?>
                        <p class="text-uppercase"><?= $centre['sur-titre']; ?></p>
                    <?php endif; ?>
                    <?php if($centre['titre']): ?>
                        <h2 class="heading heading--n1 color-primary mb-4">
                            <?= $centre['titre']; ?>
                        </h2>
                    <?php endif; ?>
                </div>
            </div>
            <div class="row align-items-start justify-content-center py-5">
                <div class="col-12 col-md-6">
                    <?= $centre['texte']; ?>
                </div>
                <div class="col-12 col-md-4 notre-centre__image notre-centre__image--deco">
                    <?= wp_get_attachment_image( $centre['image'], 'original', false, ['class' => 'mt-5 mt-md-0 rounded-4'] ); ?>
                </div>
            </div>
            <div class="row align-items-start justify-content-center my-5">
                <div class="col-12 col-md-4 notre-centre__image order-2 order-md-1">
                    <?= wp_get_attachment_image( $centre['image_left'], 'original', false, ['class' => 'mt-5 mt-md-0 rounded-4'] ); ?>
                </div>
                <div class="col-12 col-md-6 order-1 order-md-2">
                    <?= $centre['texte_right']; ?>
                </div>
            </div>
            <?php if(isset($equipements['titre']) || $equipements['liste']):  ?>
                <div class="row equipements justify-content-center">
                    <div class="col-12">
                        <h3 class="heading heading--n3 mb-4 text-center mb-5"><?= $equipements['titre']; ?></h3>
                    </div>
                    <?php if($equipements['liste']) : ?>
                        <div class="col-12 col-md-8 col-lg-7 position-relative px-md-5">
                            <div class="swiper-button-prev"></div>
                            <div class="swiper px-2" id="slider-equipements">
                                <div class="swiper-wrapper">
                                    <?php foreach($equipements['liste'] as $equipement) : ?>
                                        <div class="swiper-slide">
                                            <div class="equipements__content d-flex flex-column align-items-center">
                                                <?= wp_get_attachment_image( $equipement['image'], 'original', false, ['class' => 'equipements__image rounded-4'] ); ?>
                                                <?php if($equipement['legende']) : ?>
                                                    <p class="heading heading--n4 my-4"><?= $equipement['legende']; ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="swiper-button-next"></div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<?php $services = get_field('nos-services'); 
if($services['titre'] || $services['sur-titre'] || $services['avantages']) : ?>
    <section class="nos-services py-md-5" id="tarifs">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-6">
                    <?php if($services['sur-titre']): ?>
                        <p class="text-uppercase"><?= $services['sur-titre']; ?></p>
                    <?php endif; ?>
                    <?php if($services['titre']): ?>
                        <h2 class="heading heading--n2 mb-4 color-primary"><?= $services['titre']; ?></h2>
                    <?php endif; ?>
                    <?= $services['tableau']; ?>
                </div>
                <?php if($services['avantages']): ?>
                    <div class="col-md-5 offset-md-1">
                        <?php foreach($services['avantages'] as $avantage): ?>
                            <h3 class="heading heading--n4 mb-3 mt-5 color-primary">
                                <img class="me-1" height="32" width="32" src="<?= get_template_directory_uri(  ); ?>/assets/images/icon-plus-accent.svg" alt="" aria-hidden="true" loading="lazy"/> 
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
