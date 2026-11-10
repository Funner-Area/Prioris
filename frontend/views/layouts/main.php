<?php

/** @var \yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use frontend\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;

AppAsset::register($this);

// rota atual (ex: 'site/index'), para marcar o link ativo da navbar
$route = Yii::$app->controller->route;
?>
<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>" class="h-100">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>
    </head>
    <body class="d-flex flex-column h-100">
    <?php $this->beginBody() ?>

    <header>
        <!-- Topbar Start (template LifeSure) -->
        <div class="container-fluid topbar px-0 px-lg-4 bg-light py-2 d-none d-lg-block">
            <div class="container">
                <div class="row gx-0 align-items-center">
                    <div class="col-lg-8 text-center text-lg-start mb-lg-0">
                        <div class="d-flex flex-wrap">
                            <div class="border-end border-primary pe-3">
                                <a href="#" class="text-muted small"><i class="fas fa-map-marker-alt text-primary me-2"></i>Onde estamos</a>
                            </div>
                            <div class="ps-3">
                                <a href="mailto:<?= Html::encode(Yii::$app->params['supportEmail']) ?>" class="text-muted small"><i class="fas fa-envelope text-primary me-2"></i><?= Html::encode(Yii::$app->params['supportEmail']) ?></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 text-center text-lg-end">
                        <div class="d-flex justify-content-end">
                            <div class="d-flex border-end border-primary pe-3">
                                <a class="btn p-0 text-primary me-3" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn p-0 text-primary me-3" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn p-0 text-primary me-3" href="#"><i class="fab fa-instagram"></i></a>
                                <a class="btn p-0 text-primary me-0" href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                            <div class="dropdown ms-3">
                                <a href="#" class="dropdown-toggle text-dark" data-bs-toggle="dropdown"><small><i class="fas fa-globe-europe text-primary me-2"></i> Português</small></a>
                                <div class="dropdown-menu rounded">
                                    <a href="#" class="dropdown-item">Português</a>
                                    <a href="#" class="dropdown-item">English</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar Start (template LifeSure) -->
        <div class="container-fluid nav-bar px-0 px-lg-4 py-lg-0">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <a href="<?= Yii::$app->homeUrl ?>" class="navbar-brand p-0">
                        <h1 class="text-primary mb-0"><i class="fas fa-heartbeat me-2"></i> Prioris</h1>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav mx-0 mx-lg-auto">
                            <?= Html::a('Home', ['/site/index'], ['class' => 'nav-item nav-link' . ($route === 'site/index' ? ' active' : '')]) ?>
                            <?= Html::a('About', ['/site/about'], ['class' => 'nav-item nav-link' . ($route === 'site/about' ? ' active' : '')]) ?>
                            <?= Html::a('Contact', ['/site/contact'], ['class' => 'nav-item nav-link' . ($route === 'site/contact' ? ' active' : '')]) ?>
                            <?php if (Yii::$app->user->isGuest): ?>
                                <?= Html::a('Signup', ['/site/signup'], ['class' => 'nav-item nav-link' . ($route === 'site/signup' ? ' active' : '')]) ?>
                            <?php endif; ?>
                            <div class="nav-btn px-3">
                                <?php if (Yii::$app->user->isGuest): ?>
                                    <?= Html::a('Login', ['/site/login'], ['class' => 'btn btn-primary py-2 px-4 ms-3 flex-shrink-0']) ?>
                                <?php else: ?>
                                    <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'd-flex']) ?>
                                    <?= Html::submitButton(
                                            'Logout (' . Html::encode(Yii::$app->user->identity->username) . ')',
                                            ['class' => 'btn btn-primary py-2 px-4 ms-3 flex-shrink-0']
                                    ) ?>
                                    <?= Html::endForm() ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar End -->
    </header>

    <main role="main" class="flex-shrink-0">
        <?php if ($route === 'site/index'): ?>
            <!-- a página inicial ocupa a largura toda, como no template -->
            <div><div class="container"><?= Alert::widget() ?></div></div>
            <?= $content ?>
        <?php else: ?>
            <div class="container">
                <?= Breadcrumbs::widget([
                        'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                ]) ?>
                <?= Alert::widget() ?>
                <?= $content ?>
            </div>
        <?php endif; ?>
    </main>

    <footer class="mt-auto">
        <!-- Footer Start (template LifeSure) -->
        <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s" style="height: auto; background: var(--bs-dark);">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-xl-9">
                        <div class="mb-5">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-6 col-xl-5">
                                    <div class="footer-item">
                                        <a href="<?= Yii::$app->homeUrl ?>" class="p-0">
                                            <h3 class="text-white"><i class="fas fa-heartbeat me-3"></i> Prioris</h3>
                                        </a>
                                        <p class="text-white mb-4">Sistema de gestão de triagem e filas de espera. Faça a pré-triagem online e acompanhe a sua prioridade até ser atendido.</p>
                                        <div class="footer-btn d-flex">
                                            <a class="btn btn-md-square rounded-circle me-3" href="#"><i class="fab fa-facebook-f"></i></a>
                                            <a class="btn btn-md-square rounded-circle me-3" href="#"><i class="fab fa-twitter"></i></a>
                                            <a class="btn btn-md-square rounded-circle me-3" href="#"><i class="fab fa-instagram"></i></a>
                                            <a class="btn btn-md-square rounded-circle me-0" href="#"><i class="fab fa-linkedin-in"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6 col-xl-3">
                                    <div class="footer-item">
                                        <h4 class="text-white mb-4">Links úteis</h4>
                                        <?= Html::a('<i class="fas fa-angle-right me-2"></i> Home', ['/site/index']) ?>
                                        <?= Html::a('<i class="fas fa-angle-right me-2"></i> About', ['/site/about']) ?>
                                        <?= Html::a('<i class="fas fa-angle-right me-2"></i> Contact', ['/site/contact']) ?>
                                        <?php if (Yii::$app->user->isGuest): ?>
                                            <?= Html::a('<i class="fas fa-angle-right me-2"></i> Signup', ['/site/signup']) ?>
                                            <?= Html::a('<i class="fas fa-angle-right me-2"></i> Login', ['/site/login']) ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6 col-xl-4">
                                    <div class="footer-item">
                                        <h4 class="mb-4 text-white">Instagram</h4>
                                        <div class="row g-3">
                                            <div class="col-4">
                                                <div class="footer-instagram rounded">
                                                    <?= Html::img('@web/img/instagram-footer-1.jpg', ['class' => 'img-fluid w-100', 'alt' => '']) ?>
                                                    <div class="footer-search-icon">
                                                        <a href="#" class="my-auto"><i class="fas fa-link text-white"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="footer-instagram rounded">
                                                    <?= Html::img('@web/img/instagram-footer-2.jpg', ['class' => 'img-fluid w-100', 'alt' => '']) ?>
                                                    <div class="footer-search-icon">
                                                        <a href="#" class="my-auto"><i class="fas fa-link text-white"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="footer-instagram rounded">
                                                    <?= Html::img('@web/img/instagram-footer-3.jpg', ['class' => 'img-fluid w-100', 'alt' => '']) ?>
                                                    <div class="footer-search-icon">
                                                        <a href="#" class="my-auto"><i class="fas fa-link text-white"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="footer-instagram rounded">
                                                    <?= Html::img('@web/img/instagram-footer-4.jpg', ['class' => 'img-fluid w-100', 'alt' => '']) ?>
                                                    <div class="footer-search-icon">
                                                        <a href="#" class="my-auto"><i class="fas fa-link text-white"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="footer-instagram rounded">
                                                    <?= Html::img('@web/img/instagram-footer-5.jpg', ['class' => 'img-fluid w-100', 'alt' => '']) ?>
                                                    <div class="footer-search-icon">
                                                        <a href="#" class="my-auto"><i class="fas fa-link text-white"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="footer-instagram rounded">
                                                    <?= Html::img('@web/img/instagram-footer-6.jpg', ['class' => 'img-fluid w-100', 'alt' => '']) ?>
                                                    <div class="footer-search-icon">
                                                        <a href="#" class="my-auto"><i class="fas fa-link text-white"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pt-5" style="border-top: 1px solid rgba(255, 255, 255, 0.08);">
                            <div class="row g-0">
                                <div class="col-12">
                                    <div class="row g-4">
                                        <div class="col-lg-6 col-xl-4">
                                            <div class="d-flex">
                                                <div class="btn-xl-square bg-primary text-white rounded p-4 me-4">
                                                    <i class="fas fa-map-marker-alt fa-2x"></i>
                                                </div>
                                                <div>
                                                    <h4 class="text-white">Morada</h4>
                                                    <p class="mb-0">Portugal</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-xl-4">
                                            <div class="d-flex">
                                                <div class="btn-xl-square bg-primary text-white rounded p-4 me-4">
                                                    <i class="fas fa-envelope fa-2x"></i>
                                                </div>
                                                <div>
                                                    <h4 class="text-white">Email</h4>
                                                    <p class="mb-0"><?= Html::encode(Yii::$app->params['supportEmail']) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-xl-4">
                                            <div class="d-flex">
                                                <div class="btn-xl-square bg-primary text-white rounded p-4 me-4">
                                                    <i class="fa fa-phone-alt fa-2x"></i>
                                                </div>
                                                <div>
                                                    <h4 class="text-white">Emergência</h4>
                                                    <p class="mb-0">112</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3">
                        <div class="footer-item">
                            <h4 class="text-white mb-4">Newsletter</h4>
                            <p class="text-white mb-3">Receba novidades sobre o Prioris no seu email.</p>
                            <div class="position-relative rounded-pill mb-4">
                                <input class="form-control rounded-pill w-100 py-3 ps-4 pe-5" type="text" placeholder="O seu email">
                                <button type="button" class="btn btn-primary rounded-pill position-absolute top-0 end-0 py-2 mt-2 me-2">Subscrever</button>
                            </div>
                            <div class="d-flex flex-shrink-0">
                                <div class="footer-btn">
                                    <a href="tel:112" class="btn btn-lg-square rounded-circle position-relative wow tada" data-wow-delay=".9s">
                                        <i class="fa fa-phone-alt fa-2x"></i>
                                        <div class="position-absolute" style="top: 2px; right: 12px;">
                                            <span><i class="fa fa-comment-dots text-secondary"></i></span>
                                        </div>
                                    </a>
                                </div>
                                <div class="d-flex flex-column ms-3 flex-shrink-0">
                                    <span>Em caso de emergência</span>
                                    <a href="tel:112"><span class="text-white">Ligue 112</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->

        <!-- Copyright Start -->
        <div class="container-fluid copyright py-4">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-md-6 text-center text-md-end mb-md-0">
                        <span class="text-body"><a href="<?= Yii::$app->homeUrl ?>" class="border-bottom text-white"><i class="fas fa-copyright text-light me-2"></i>Prioris</a>, todos os direitos reservados.</span>
                    </div>
                    <div class="col-md-6 text-center text-md-start text-body">
                        <!--/*** The author’s attribution link must remain intact in the template. ***/-->
                        Designed By <a class="border-bottom text-white" href="https://htmlcodex.com">HTML Codex</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->
    </footer>

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>

    <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage();