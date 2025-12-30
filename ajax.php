<?php
define("NO_KEEP_STATISTIC", true);
define("NO_AGENT_STATISTIC", true);
define("NO_AGENT_CHECK", true);
define("NOT_CHECK_PERMISSIONS", true);
define("SITE_ID", $_REQUEST['SITE_ID'] ?? 's1');

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Main\Loader;
use Bitrix\Main\Context;
use Bitrix\Sale;
use Bitrix\Main\Application;
use Bitrix\Main\Web\Json;
// !!! ДОБАВЛЕНО: Класс для работы с местоположениями
use Bitrix\Sale\Location\LocationTable;

header('Content-Type: application/json');

$response = ['success' => false];

try {
    if (!check_bitrix_sessid()) {
        throw new \Exception('Сессия истекла.');
    }

    Loader::includeModule('sale');
    Loader::includeModule('catalog');
    Loader::includeModule('currency');

    $request = Application::getInstance()->getContext()->getRequest();
    $action = $request->get('action');

    $basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), Context::getCurrent()->getSite());

    // Для корректной работы резерва (store control) нужно, чтобы корзина была привязана к объекту заказа.
    // Иначе при удалении/изменении позиции может прилететь TypeError в Catalog\Provider::prepareContext().
    global $USER;
    $currentUserId = (is_object($USER) && $USER->IsAuthorized()) ? (int)$USER->GetID() : 0;
    $siteId = Context::getCurrent()->getSite();
    $currencyCode = \Bitrix\Currency\CurrencyManager::getBaseCurrency();

    $bindOrderContext = static function (Sale\BasketBase $basket) use ($siteId, $currentUserId, $currencyCode): Sale\OrderBase {
        $order = Sale\Order::create($siteId, $currentUserId, $currencyCode);
        $order->setPersonTypeId(1);
        $order->setBasket($basket);
        return $order;
    };

    switch ($action) {
        case 'updateQuantity':
            $basketId = (int)$request->get('basketId');
            $quantity = (float)$request->get('quantity');

            if ($basketId > 0 && $quantity > 0) {
                $item = $basket->getItemById($basketId);
                if ($item) {
                    $bindOrderContext($basket);

                    $item->setField('QUANTITY', $quantity);
                    $result = $basket->save();
                    if ($result->isSuccess()) {
                        $response['success'] = true;
                    } else {
                        $response['error'] = implode("\n", $result->getErrorMessages());
                    }
                } else {
                    $response['error'] = 'Товар не найден в корзине.';
                }
            } else {
                $response['error'] = 'Некорректные данные.';
            }
            break;

        case 'deleteItem':
            $basketId = (int)$request->get('basketId');
            if ($basketId > 0) {
                $item = $basket->getItemById($basketId);
                if ($item) {
                    $bindOrderContext($basket);

                    $deleteResult = $item->delete();
                    if (!$deleteResult->isSuccess()) {
                        $response['error'] = implode("\n", $deleteResult->getErrorMessages());
                        break;
                    }

                    $result = $basket->save();
                    if ($result->isSuccess()) {
                        $response['success'] = true;
                    } else {
                        $response['error'] = implode("\n", $result->getErrorMessages());
                    }
                }
            }
            break;

        case 'applyCoupon':
            $coupon = trim($request->get('coupon'));
            if (empty($coupon)) {
                $response['error'] = 'Промокод не может быть пустым.';
                break;
            }

            \Bitrix\Sale\DiscountCouponsManager::init();

            $addResult = \Bitrix\Sale\DiscountCouponsManager::add($coupon);
            if ($addResult) {
                $response['success'] = true;
                $response['message'] = 'Промокод применён.';
            } else {
                $response['error'] = 'Не удалось применить промокод. Проверьте правильность.';
            }
            break;

        case 'recalculateOrder':
            $deliveryId = (int)$request->get('DELIVERY_ID');

            $order = Sale\Order::create($siteId, $currentUserId, $currencyCode);
            $order->setPersonTypeId(1);
            $order->setBasket($basket);

            $shipmentCollection = $order->getShipmentCollection();
            $shipment = $shipmentCollection->createItem();

            $deliveryPrice = 0;
            if ($deliveryId > 0) {
                $deliveryService = Sale\Delivery\Services\Manager::getObjectById($deliveryId);
                if ($deliveryService) {
                    $shipment->setFields([
                        'DELIVERY_ID' => $deliveryId,
                        'DELIVERY_NAME' => $deliveryService->getName(),
                    ]);
                    $shipment->setField('CURRENCY', $order->getCurrency());
                    $calculationResult = $deliveryService->calculate($shipment);
                    if ($calculationResult->isSuccess()) {
                        $deliveryPrice = $calculationResult->getDeliveryPrice();
                    }
                }
            }

            $response['success'] = true;
            $response['deliveryPrice'] = $deliveryPrice;
            $response['deliveryPriceFormatted'] = number_format($deliveryPrice, 0, '.', ' ') . ' руб.';

            $response['basePrice'] = (float)$basket->getBasePrice();
            $response['totalPrice'] = (float)$basket->getPrice() + $deliveryPrice;
            $response['discountPrice'] = (float)$basket->getBasePrice() - (float)$basket->getPrice();

            $response['basePriceFormatted'] = number_format($response['basePrice'], 0, '.', ' ') . ' руб.';
            $response['totalPriceFormatted'] = number_format($response['totalPrice'], 0, '.', ' ') . ' р.';
            $response['discountPriceFormatted'] = number_format($response['discountPrice'], 0, '.', ' ') . ' руб.';

            break;

        case 'createOrder':
            global $USER;
            $siteId = Context::getCurrent()->getSite();
            $currencyCode = \Bitrix\Currency\CurrencyManager::getBaseCurrency();

            $userId = $USER->GetID();

            $prop_name = trim($request->getPost('ORDER_PROP_1'));
            $prop_email = trim($request->getPost('ORDER_PROP_3'));
            $prop_phone = trim($request->getPost('ORDER_PROP_2'));

            if (!$userId) {
                $rsUser = CUser::GetList(
                    $by = "id",
                    $order = "asc",
                    ["=EMAIL" => $prop_email]
                );
                if ($arUser = $rsUser->Fetch()) {
                    $userId = $arUser["ID"];
                } else {
                    $password = randString(10);
                    $user = new CUser();
                    $fields = [
                        "NAME" => $prop_name,
                        "LOGIN" => $prop_email,
                        "EMAIL" => $prop_email,
                        "ACTIVE" => "Y",
                        "LID" => $siteId,
                        "PASSWORD" => $password,
                        "CONFIRM_PASSWORD" => $password,
                        "PERSONAL_PHONE" => $prop_phone
                    ];
                    $userId = $user->Add($fields);
                    if (intval($userId) <= 0) {
                        throw new \Exception('Не удалось создать пользователя: ' . $user->LAST_ERROR);
                    }
                    $USER->Authorize($userId);
                }
            }

            $order = Sale\Order::create($siteId, $userId);
            $order->setPersonTypeId(1);
            $order->setField('CURRENCY', $currencyCode);

            $order->setBasket($basket);

            $shipmentCollection = $order->getShipmentCollection();
            // Получаем объект доставки только если передан ID
            $deliveryId = (int)$request->get('DELIVERY_ID');
            if ($deliveryId > 0) {
                $deliveryService = Sale\Delivery\Services\Manager::getObjectById($deliveryId);
                if ($deliveryService) {
                    $shipment = $shipmentCollection->createItem($deliveryService);
                } else {
                    // Fallback или пустая отгрузка
                    $shipment = $shipmentCollection->createItem();
                }
            } else {
                $shipment = $shipmentCollection->createItem();
            }

            $shipmentItemCollection = $shipment->getShipmentItemCollection();
            foreach ($basket as $basketItem) {
                $shipmentItem = $shipmentItemCollection->createItem($basketItem);
                $shipmentItem->setQuantity($basketItem->getQuantity());
            }

            $paymentCollection = $order->getPaymentCollection();
            $payment = $paymentCollection->createItem();
            $payment->setFields([
                'PAY_SYSTEM_ID' => 1,
                'PAY_SYSTEM_NAME' => 'Оплата при получении',
                'SUM' => $order->getPrice(),
                'CURRENCY' => $order->getCurrency(),
            ]);

            $propertyCollection = $order->getPropertyCollection();

            // ORDER_PROP_1 - ФИО
            if ($prop_name !== '') {
                if ($prop = $propertyCollection->getItemByOrderPropertyId(1)) {
                    $prop->setValue($prop_name);
                }
            }

            // ORDER_PROP_2 - Телефон
            if ($prop_phone !== '') {
                if ($prop = $propertyCollection->getItemByOrderPropertyId(2)) {
                    $prop->setValue($prop_phone);
                }
            }

            // ORDER_PROP_3 - Email
            if ($prop_email !== '') {
                if ($prop = $propertyCollection->getItemByOrderPropertyId(3)) {
                    $prop->setValue($prop_email);
                }
            }

            // Адрес / местоположение (если у вас есть такие свойства)
            if ($request->getPost('ORDER_PROP_4')) {
                $addr = trim((string)$request->getPost('ORDER_PROP_4'));
                if ($addr !== '') {
                    if ($prop = $propertyCollection->getItemByOrderPropertyId(4)) {
                        $prop->setValue($addr);
                    }
                }
            }

            if ($request->get('USER_DESCRIPTION')) {
                $order->setField('USER_DESCRIPTION', htmlspecialcharsbx($request->get('USER_DESCRIPTION')));
            }

            $result = $order->save();
            if ($result->isSuccess()) {
                $response['success'] = true;
                $response['orderId'] = $order->getId();
            } else {
                $response['error'] = implode("\n", $result->getErrorMessages());
            }

            break;

        default:
            $response['error'] = 'Неизвестное действие.';
            break;
    }

} catch (\Exception $e) {
    $response['error'] = $e->getMessage();
}

echo Json::encode($response);

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_after.php");
?>
