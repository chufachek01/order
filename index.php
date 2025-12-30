<?
//define('NEED_AUTH', true);
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Оформление заказа");


use Bitrix\Main\Loader;
use Bitrix\Sale;
use Bitrix\Main\Context;

Loader::includeModule("sale");
Loader::includeModule("catalog");
Loader::includeModule("iblock");

$basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), Context::getCurrent()->getSite());

if ($basket->isEmpty()) {
    LocalRedirect('/basket/');
    exit;
}

$arResult = [];

$arResult['BASKET_ITEMS'] = [];
foreach ($basket as $basketItem) {
    $productInfo = [];
    $productInfo['ID'] = $basketItem->getId();
    $productInfo['PRODUCT_ID'] = $basketItem->getProductId();
    $productInfo['NAME'] = $basketItem->getField('NAME');
    $productInfo['QUANTITY'] = $basketItem->getQuantity();
    $productInfo['PRICE'] = $basketItem->getPrice();
    $productInfo['FINAL_PRICE'] = $basketItem->getFinalPrice();
    $productInfo['BASE_PRICE'] = $basketItem->getBasePrice(); // Цена без скидок
    $productInfo['DISCOUNT_PRICE'] = $basketItem->getDiscountPrice();

    $dbProduct = CIBlockElement::GetList([], ['ID' => $productInfo['PRODUCT_ID']], false, false, ['PREVIEW_PICTURE', 'DETAIL_PICTURE', 'DETAIL_PAGE_URL', 'IBLOCK_ID']);
    if ($arProduct = $dbProduct->GetNext()) {
        $pictureId = $arProduct['PREVIEW_PICTURE'] ?: $arProduct['DETAIL_PICTURE'];
        if ($pictureId) {
            $productInfo['PICTURE'] = prePhoto($pictureId, 138, 138); //CFile::GetPath($pictureId); // Используем стандартный метод, либо вашу функцию prePhoto если она определена глобально
        } else {
            $productInfo['PICTURE'] = '/local/restore/img/backet-img.png'; // Заглушка из новой верстки
        }
        $productInfo['DETAIL_PAGE_URL'] = $arProduct['DETAIL_PAGE_URL'];
    }

    $arResult['BASKET_ITEMS'][] = $productInfo;
}

$arResult['ORDER_PRICE'] = $basket->getPrice(); // Сумма со скидками
$arResult['ORDER_BASE_PRICE'] = $basket->getBasePrice(); // Сумма без скидок
$arResult['ORDER_DISCOUNT_PRICE'] = $arResult['ORDER_BASE_PRICE'] - $arResult['ORDER_PRICE'];
$arResult['ORDER_WEIGHT'] = $basket->getWeight();

$order = Sale\Order::create(Context::getCurrent()->getSite(), Sale\Fuser::getId());
$order->setPersonTypeId(1); // ID вашего типа плательщика
$order->setBasket($basket);

$arResult['DELIVERY_SERVICES'] = [];
$shipmentCollection = $order->getShipmentCollection();
$shipment = $shipmentCollection->createItem();
$shipment->setField('CURRENCY', $order->getCurrency());

$deliveryServices = Sale\Delivery\Services\Manager::getRestrictedObjectsList($shipment);

foreach ($deliveryServices as $deliveryObject) {
    $deliveryPrice = 0; // Default price

    $calculationResult = $deliveryObject->calculate($shipment);

    if ($calculationResult->isSuccess()) {
        $deliveryPrice = $calculationResult->getDeliveryPrice();
    }

    $arResult['DELIVERY_SERVICES'][] = [
        'ID' => $deliveryObject->getId(),
        'NAME' => $deliveryObject->getName(),
        'PRICE' => $deliveryPrice, // Use the calculated price
        'LOGOTIP' => $deliveryObject->getLogotip(),
        'DESCRIPTION' => $deliveryObject->getDescription(),
    ];
}


$arResult['PAY_SYSTEMS'] = [];
$paymentCollection = $order->getPaymentCollection();
$payment = $paymentCollection->createItem();
$payment->setField("SUM", $order->getPrice());
$payment->setField("CURRENCY", $order->getCurrency());

$paySystems = Sale\PaySystem\Manager::getListWithRestrictions($payment);

foreach ($paySystems as $paySystem) {
    $arResult['PAY_SYSTEMS'][] = [
        'ID' => $paySystem['ID'],
        'NAME' => $paySystem['NAME'],
        'LOGOTIP' => $paySystem['LOGOTIP'],
        'DESCRIPTION' => $paySystem['DESCRIPTION'],
    ];
}



include 'template.php';


require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>
