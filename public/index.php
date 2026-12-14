<?php

declare(strict_types=1);

use app\models\UserModel;

require dirname(__DIR__) . '/vendor/autoload.php';

$app = Flight::app();
$app->path(dirname(__DIR__));
$app->set('flight.handle_errors', true);
$app->set('flight.log_errors', true);
$app->set('flight.views.path', dirname(__DIR__) . '/app/views');

require dirname(__DIR__) . '/app/config/services.php';

$getModel = static fn (): UserModel => new UserModel($app->db());

$renderForm = static function (
    UserModel $model,
    array $formData = [],
    ?string $error = null
) use ($app): void {
    $app->render('form', [
        'motos' => $model->getMotos(),
        'livreurs' => $model->getLivreurs(),
        'depots' => $model->getDepots(),
        'zones' => $model->getZones(),
        'formData' => $formData,
        'error' => $error,
    ]);
};

$app->route('GET /', static function () use ($app): void {
    $app->redirect('/tournees/nouvelle');
});

$app->route('GET /tournees/nouvelle', static function () use ($getModel, $renderForm): void {
    $renderForm($getModel());
});

$app->route('POST /tournees', static function () use ($app, $getModel, $renderForm): void {
    $model = $getModel();
    $formData = $app->request()->data->getData();

    try {
        $model->createTournee($formData);
        $app->redirect('/resultats?ajout=ok');
    } catch (InvalidArgumentException | RuntimeException $exception) {
        $renderForm($model, $formData, $exception->getMessage());
    }
});

$app->route('GET /resultats', static function () use ($app, $getModel): void {
    $model = $getModel();
    $app->render('liste', [
        'activites' => $model->getActivitesJournalieres(),
        'beneficesMotos' => $model->getBeneficesParMoto(),
        'beneficesJours' => $model->getBeneficesParJour(),
        'tourneesRentables' => $model->getTourneesRentablesParJour(),
        'ajoutReussi' => $app->request()->query->ajout === 'ok',
    ]);
});

$app->start();
