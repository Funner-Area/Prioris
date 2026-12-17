<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Prioris';
?>
<div class="site-index">

    <!-- Carousel Start (só o 1.º slide do template, fixo: o carrossel precisava de JS) -->
    <div class="header-carousel">
        <div class="header-carousel-item bg-primary" style="position: relative;">
            <div class="carousel-caption">
                <div class="container">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-7 animated fadeInLeft">
                            <div class="text-sm-center text-md-start">
                                <h4 class="text-white text-uppercase fw-bold mb-4">Bem-vindo ao Prioris</h4>
                                <h1 class="display-1 text-white mb-4">Prioridade a quem mais precisa</h1>
                                <p class="mb-5 fs-5">Faça a pré-triagem online, acompanhe a sua prioridade e seja avisado quando estiver a chegar a sua vez de ser atendido.</p>
                                <div class="d-flex justify-content-center justify-content-md-start flex-shrink-0 mb-4">
                                    <a class="btn btn-light rounded-pill py-3 px-4 px-md-5 me-2"
                                       href="<?= \yii\helpers\Url::to(Yii::$app->user->isGuest
                                           ? ['site/login']
                                           : ['pre-triagem/index']) ?>">
                                        <i class="fas fa-clipboard-list me-2"></i> Pré-triagem
                                    </a>
                                    <?= Html::a('Saber mais', ['/site/about'], ['class' => 'btn btn-dark rounded-pill py-3 px-4 px-md-5 ms-2']) ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 animated fadeInRight">
                            <div class="calrousel-img" style="object-fit: cover;">
                                <?= Html::img('@web/img/carousel-2.png', ['class' => 'img-fluid w-100', 'alt' => '']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- About Start -->
    <div class="container-fluid bg-light about py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="about-item-content bg-white rounded p-5 h-100">
                        <h4 class="text-primary">Sobre o Prioris</h4>
                        <h1 class="display-4 mb-4">Triagem mais rápida e organizada</h1>
                        <p>O Prioris é um sistema de gestão de triagem e filas de espera. Antes de chegar, o utente responde a uma pré-triagem; o sistema sugere uma prioridade e o médico confirma-a, para que os casos mais urgentes sejam atendidos primeiro.</p>
                        <p>Menos tempo na sala de espera e mais informação para quem o vai atender.</p>
                        <p class="text-dark"><i class="fa fa-check text-primary me-3"></i>Pré-triagem online, a partir de casa</p>
                        <p class="text-dark"><i class="fa fa-check text-primary me-3"></i>Prioridade sugerida pelo sistema e atribuída pelo médico</p>
                        <p class="text-dark mb-4"><i class="fa fa-check text-primary me-3"></i>Notificação quando estiver perto da sua vez</p>
                        <?= Html::a('Mais informação', ['/site/about'], ['class' => 'btn btn-primary rounded-pill py-3 px-5']) ?>
                    </div>
                </div>
                <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
                    <div class="bg-white rounded p-5 h-100">
                        <div class="row g-4 justify-content-center">
                            <div class="col-12">
                                <div class="rounded bg-light">
                                    <?= Html::img('@web/img/about-1.png', ['class' => 'img-fluid rounded w-100', 'alt' => '']) ?>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="counter-item bg-light rounded p-3 h-100">
                                    <div class="counter-counting">
                                        <span class="text-primary fs-2 fw-bold">24</span>
                                        <span class="h1 fw-bold text-primary">h</span>
                                    </div>
                                    <h4 class="mb-0 text-dark">Pré-triagem online</h4>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="counter-item bg-light rounded p-3 h-100">
                                    <div class="counter-counting">
                                        <span class="text-primary fs-2 fw-bold">5</span>
                                    </div>
                                    <h4 class="mb-0 text-dark">Níveis de prioridade</h4>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="counter-item bg-light rounded p-3 h-100">
                                    <div class="counter-counting">
                                        <span class="text-primary fs-2 fw-bold">3</span>
                                    </div>
                                    <h4 class="mb-0 text-dark">Tipos de utilizador</h4>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="counter-item bg-light rounded p-3 h-100">
                                    <div class="counter-counting">
                                        <span class="text-primary fs-2 fw-bold">2</span>
                                    </div>
                                    <h4 class="mb-0 text-dark">Plataformas: web e Android</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Service Start -->
    <div class="container-fluid service py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                <h4 class="text-primary">Os nossos serviços</h4>
                <h1 class="display-4 mb-4">Como funciona o Prioris</h1>
                <p class="mb-0">Do registo ao atendimento, em quatro passos simples, para que cada utente seja atendido pela ordem certa.</p>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="service-item">
                        <div class="service-img">
                            <?= Html::img('@web/img/blog-1.png', ['class' => 'img-fluid rounded-top w-100', 'alt' => '']) ?>
                            <div class="service-icon p-3">
                                <i class="fa fa-clipboard-list fa-2x"></i>
                            </div>
                        </div>
                        <div class="service-content p-4">
                            <div class="service-content-inner">
                                <a href="#" class="d-inline-block h4 mb-4">Pré-triagem</a>
                                <p class="mb-4">Responda a um questionário rápido sobre os seus sintomas antes de sair de casa.</p>
                                <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Saber mais</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="service-item">
                        <div class="service-img">
                            <?= Html::img('@web/img/blog-2.png', ['class' => 'img-fluid rounded-top w-100', 'alt' => '']) ?>
                            <div class="service-icon p-3">
                                <i class="fa fa-sort-amount-up fa-2x"></i>
                            </div>
                        </div>
                        <div class="service-content p-4">
                            <div class="service-content-inner">
                                <a href="#" class="d-inline-block h4 mb-4">Prioridade</a>
                                <p class="mb-4">O sistema sugere uma prioridade e o médico confirma-a ou ajusta-a.</p>
                                <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Saber mais</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="service-item">
                        <div class="service-img">
                            <?= Html::img('@web/img/blog-3.png', ['class' => 'img-fluid rounded-top w-100', 'alt' => '']) ?>
                            <div class="service-icon p-3">
                                <i class="fa fa-user-md fa-2x"></i>
                            </div>
                        </div>
                        <div class="service-content p-4">
                            <div class="service-content-inner">
                                <a href="#" class="d-inline-block h4 mb-4">Atendimento</a>
                                <p class="mb-4">Os utentes são chamados por ordem de prioridade e, depois, por ordem de chegada.</p>
                                <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Saber mais</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                    <div class="service-item">
                        <div class="service-img">
                            <?= Html::img('@web/img/blog-4.png', ['class' => 'img-fluid rounded-top w-100', 'alt' => '']) ?>
                            <div class="service-icon p-3">
                                <i class="fa fa-bell fa-2x"></i>
                            </div>
                        </div>
                        <div class="service-content p-4">
                            <div class="service-content-inner">
                                <a href="#" class="d-inline-block h4 mb-4">Notificações</a>
                                <p class="mb-4">Receba um aviso quando estiver perto da sua vez de ser atendido.</p>
                                <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Saber mais</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.2s">
                    <a class="btn btn-primary rounded-pill py-3 px-5" href="#">Mais serviços</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->

    <!-- Blog Start -->
    <div class="container-fluid blog bg-light py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                <h4 class="text-primary">Blog</h4>
                <h1 class="display-4 mb-4">Notícias e novidades</h1>
                <p class="mb-0">Informações úteis sobre a triagem, as prioridades e o funcionamento do Prioris.</p>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="blog-item">
                        <div class="blog-img">
                            <?= Html::img('@web/img/blog-1.png', ['class' => 'img-fluid rounded-top w-100', 'alt' => '']) ?>
                            <div class="blog-categiry py-2 px-4">
                                <span>Pré-triagem</span>
                            </div>
                        </div>
                        <div class="blog-content p-4">
                            <div class="blog-comment d-flex justify-content-between mb-3">
                                <div class="small"><span class="fa fa-user text-primary"></span> Equipa Prioris</div>
                                <div class="small"><span class="fa fa-calendar text-primary"></span> 10 Nov 2026</div>
                                <div class="small"><span class="fa fa-comment-alt text-primary"></span> 3 Comentários</div>
                            </div>
                            <a href="#" class="h4 d-inline-block mb-3">Como preparar a sua ida à urgência</a>
                            <p class="mb-3">Saiba que informação deve ter à mão antes de fazer a pré-triagem online.</p>
                            <a href="#" class="btn p-0">Ler mais <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="blog-item">
                        <div class="blog-img">
                            <?= Html::img('@web/img/blog-2.png', ['class' => 'img-fluid rounded-top w-100', 'alt' => '']) ?>
                            <div class="blog-categiry py-2 px-4">
                                <span>Prioridades</span>
                            </div>
                        </div>
                        <div class="blog-content p-4">
                            <div class="blog-comment d-flex justify-content-between mb-3">
                                <div class="small"><span class="fa fa-user text-primary"></span> Equipa Prioris</div>
                                <div class="small"><span class="fa fa-calendar text-primary"></span> 5 Nov 2026</div>
                                <div class="small"><span class="fa fa-comment-alt text-primary"></span> 5 Comentários</div>
                            </div>
                            <a href="#" class="h4 d-inline-block mb-3">O que significa cada nível de prioridade</a>
                            <p class="mb-3">Perceba porque é que alguns utentes são atendidos antes de outros.</p>
                            <a href="#" class="btn p-0">Ler mais <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="blog-item">
                        <div class="blog-img">
                            <?= Html::img('@web/img/blog-3.png', ['class' => 'img-fluid rounded-top w-100', 'alt' => '']) ?>
                            <div class="blog-categiry py-2 px-4">
                                <span>Notificações</span>
                            </div>
                        </div>
                        <div class="blog-content p-4">
                            <div class="blog-comment d-flex justify-content-between mb-3">
                                <div class="small"><span class="fa fa-user text-primary"></span> Equipa Prioris</div>
                                <div class="small"><span class="fa fa-calendar text-primary"></span> 1 Nov 2026</div>
                                <div class="small"><span class="fa fa-comment-alt text-primary"></span> 2 Comentários</div>
                            </div>
                            <a href="#" class="h4 d-inline-block mb-3">Saiba quando chega a sua vez</a>
                            <p class="mb-3">Com as notificações do Prioris não precisa de ficar na sala de espera.</p>
                            <a href="#" class="btn p-0">Ler mais <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Blog End -->


</div>
