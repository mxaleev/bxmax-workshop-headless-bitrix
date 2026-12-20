<?php declare(strict_types=1);

use Bitrix\Main\Engine\Response\Json;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Routing\RoutingConfigurator;
use Bxmax\Shop\Infrastructure\Controller\Category;
use Bxmax\Shop\Infrastructure\Controller\Health;
use Bxmax\Shop\Infrastructure\Controller\Product;

return static function (RoutingConfigurator $routes): void {
    $routes->prefix('api/v1')->group(static function (RoutingConfigurator $routes): void {

        // Проверка установлен и подключен ли модуль
        if (!ModuleManager::isModuleInstalled('bxmax.shop')) {
            $routes->any('{any}', static function (): Json {
                $response = new Json([
                    'status' => 'error',
                    'message' => 'Модуль bxmax.shop не установлен',
                ]);
                $response->setStatus(503);
                return $response;
            })->where('any', '.*');

            return; // Прерываем регистрацию основных маршрутов
        }

        $routes->get('health', [Health::class, 'check']);
        $routes->get('categories', [Category::class, 'list']);
        $routes->get('categories/{id}', [Category::class, 'get'])->where('id', '[0-9]+');
        $routes->get('products', [Product::class, 'list']);
        $routes->get('products/{id}', [Product::class, 'get'])->where('id', '[0-9]+');

        $routes->any('{any}', function () {
            $response = new Json([
                'status' => 'error',
                'message' => 'Not Found'
            ]);
            $response->setStatus(404);
            return $response;
        })->where('any', '.*');
    });
};
