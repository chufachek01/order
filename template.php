<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<section class="order">
    <div class="container">
        <form id="order-form" class="order_form_wrapper" novalidate>
            <h2 class="order_title">Оформить заказ</h2>
            <div class="block">
                <div class="left">
                    <div class="accordion accordion-flush" id="accordionFlushExample">

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="true" aria-controls="flush-collapseOne">
                                    <img src="/local/restore/img/order-boxIcon1.svg" alt="">
                                    Товары в заказе
                                </button>
                            </h2>
                            <div id="flush-collapseOne" class="accordion-collapse collapse show" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="order_products">
                                        <div class="backet_cards">
                                            <? foreach ($arResult['BASKET_ITEMS'] as $item):?>
                                                <div class="backet_card" data-basket-id="<?=$item['ID']?>">
                                                    <a href="<?=$item['DETAIL_PAGE_URL']?>" class="backet_img">
                                                        <img src="<?=$item['PICTURE']?>" alt="<?=$item['NAME']?>">
                                                    </a>
                                                    <div class="info">
                                                        <div class="texts">
                                                            <a href="<?=$item['DETAIL_PAGE_URL']?>" style="text-decoration: none;">
                                                                <b><?=$item['NAME']?></b>
                                                            </a>
                                                            <span class="spn1"><?=number_format($item['PRICE'], 0, '.', ' ')?> р., 1 шт</span>
                                                            <? if ($item['DISCOUNT_PRICE'] > 0): ?>
                                                                <span class="spn2"><?=number_format($item['BASE_PRICE'], 0, '.', ' ')?> р.</span>
                                                            <? endif; ?>
                                                        </div>
                                                        <div class="card_tabs">
                                                            <div class="calc_item">
                                                                <button type="button" class="minus-btn" data-action="quantity-minus"><img src="/local/restore/img/minus.svg" alt=""></button>
                                                                <span class="calc_total"><?=$item['QUANTITY']?></span>
                                                                <button type="button" class="plus-btn" data-action="quantity-plus"><img src="/local/restore/img/plus.svg" alt=""></button>
                                                            </div>
                                                            <div class="price">
                                                                <span class="spn1"><?=number_format($item['FINAL_PRICE'], 0, '.', ' ')?> р.</span>
                                                                <? if ($item['DISCOUNT_PRICE'] > 0): ?>
                                                                    <span class="spn2"><?=number_format($item['BASE_PRICE'] * $item['QUANTITY'], 0, '.', ' ')?> р.</span>
                                                                <? endif; ?>
                                                            </div>
                                                            <div class="backet_delete">
                                                                <button type="button" class="backet_delete-btn" data-action="delete-item"><img src="/local/restore/img/delete.svg" alt=""></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <? endforeach; ?>
                                        </div>

                                        <div class="order_bottom for_mmmob">
                                            <div class="backet_promo">
                                                <span>Введите промокод:</span>
                                                <div class="promo">
                                                    <input type="text" placeholder="Промокод" id="coupon-input-mob">
                                                    <button type="button" class="apply-coupon-btn-mob"><img src="/local/restore/img/arrow-right2.svg" alt=""></button>
                                                </div>
                                            </div>
                                            <button type="button" class="order_btn btn-next-step">Далее</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                    <img src="/local/restore/img/order-person.svg" alt="">
                                    Покупатель
                                </button>
                            </h2>
                            <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="order_form">
                                        <div class="inp_group">
                                            <label for="name">* Ф.И.О.</label>
                                            <input type="text" name="ORDER_PROP_1" id="name" placeholder="Иванов Иван Иванович" required value="<?=$USER->GetFullName()?>">
                                        </div>
                                        <div class="inp_group">
                                            <label for="email">* E-Mail</label>
                                            <input type="email" name="ORDER_PROP_3" id="email" placeholder="info@mail.ru" required value="<?=$USER->GetEmail()?>">
                                        </div>
                                        <div class="inp_group">
                                            <label for="phone">* Телефон</label>
                                            <input type="tel" name="ORDER_PROP_2" id="phonee" placeholder="+7 (905) 234-21-21" class="phone-inp" required value="<?//=$USER->GetPersonalPhone()?>">
                                        </div>
                                        <div class="inp_group">
                                            <label for="comment">Комментарии к заказу:</label>
                                            <textarea name="USER_DESCRIPTION" id="comment" placeholder="Комментарий"></textarea>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="order_bottom">
                                        <a href="javascript:void(0);" class="back_link btn-prev-step">
                                            <div class="arrow-icon">
                                                <img src="/local/restore/img/arrow-right2.svg" alt="" style="transform: rotate(180deg);">
                                            </div>
                                            Назад
                                        </a>
                                        <button type="button" class="order_btn btn-next-step">Далее</button>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                    <img src="/local/restore/img/order-boxIcon.svg" alt="">
                                    Доставка: регион
                                </button>
                            </h2>
                            <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="order_form">
                                        <div class="inp_group">
                                            <label for="city_input">* Город</label>
                                            <div class="inp_wrap">
                                                <img src="/local/restore/img/search.svg" alt="">
                                                <input type="text" name="ORDER_PROP_4" id="city_input" placeholder="Москва, Московская область" style="padding-left: 46px;" required autocomplete="off" >
                                            </div>
                                        </div>

                                        <div class="order_bottom" style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center;">
                                            <a href="javascript:void(0);" class="back_link btn-prev-step">
                                                <div class="arrow-icon">
                                                    <img src="/local/restore/img/arrow-right2.svg" alt="" style="transform: rotate(180deg);">
                                                </div>
                                                Назад
                                            </a>
                                            <button type="button" class="order_btn btn-next-step">Далее</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                                    <img src="/local/restore/img/order-delivery.svg" alt="">
                                    Способ доставки
                                </button>
                            </h2>
                            <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="order_form"> <div class="check_items">
                                            <?foreach($arResult['DELIVERY_SERVICES'] as $delivery): ?>
                                                <label for="del_<?=$delivery['ID']?>" class="check_item" style="cursor: pointer;">
                                                    <input type="radio" name="DELIVERY_ID" id="del_<?=$delivery['ID']?>"
                                                           value="<?=$delivery['ID']?>"
                                                           data-price="<?=floatval($delivery['PRICE'])?>"
                                                    >
                                                    <img src="<?=$delivery['LOGOTIP'] ? CFile::GetPath($delivery['LOGOTIP']) : '/local/restore/img/checkItem-icon1.svg'?>" alt="" width="46" height="46">
                                                    <p>
                                                        <?=$delivery['NAME']?>
                                                        <? if ($delivery['PRICE'] > 0): ?>
                                                            <br><span style="font-size: 0.9em; color: #666;">(Стоимость: <?=$delivery['PRICE']?> р.)</span>
                                                        <? endif; ?>
                                                    </p>
                                                </label>
                                            <? endforeach;?>
                                        </div>

                                        <div class="inp_group" id="address-block" style="display:none;margin-top: 20px;">
                                            <label for="address">* Адрес доставки</label>
                                            <div class="inp_wrap">
                                                <img src="/local/restore/img/search.svg" alt="">
                                                <input type="text" name="ORDER_PROP_5" id="address" placeholder="Город, улица, дом, квартира" style="padding-left: 46px;">
                                            </div>
                                        </div>

                                        <div class="order_bottom">
                                            <a href="javascript:void(0);" class="back_link btn-prev-step">
                                                <div class="arrow-icon">
                                                    <img src="/local/restore/img/arrow-right2.svg" alt="" style="transform: rotate(180deg);">
                                                </div>
                                                Назад
                                            </a>
                                            <button type="button" class="order_btn btn-next-step">Далее</button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
                                    <img src="/local/restore/img/payment2.svg" alt="">
                                    Оплата
                                </button>
                            </h2>
                            <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFive" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="order_form">
                                        <div class="check_items">
                                            <? foreach($arResult['PAY_SYSTEMS'] as $paySystem): ?>
                                                <label for="ps_<?=$paySystem['ID']?>" class="check_item" style="cursor: pointer;">
                                                    <input type="radio" name="PAY_SYSTEM_ID" id="ps_<?=$paySystem['ID']?>" value="<?=$paySystem['ID']?>">
                                                    <img src="<?=$paySystem['LOGOTIP'] ? CFile::GetPath($paySystem['LOGOTIP']) : '/local/restore/img/payment2.svg'?>" alt="" width="46" height="46">
                                                    <p><?=$paySystem['NAME']?></p>
                                                </label>
                                            <? endforeach; ?>
                                        </div>

                                        <div class="order_bottom">
                                            <a href="javascript:void(0);" class="back_link btn-prev-step">
                                                <div class="arrow-icon">
                                                    <img src="/local/restore/img/arrow-right2.svg" alt="" style="transform: rotate(180deg);">
                                                </div>
                                                Назад
                                            </a>
                                            <button type="submit" class="order_btn main-submit-btn">Оформить заказ</button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="check_bottom">
                        <input type="checkbox" id="check3" name="AGREEMENT" required checked>
                        <label for="check3">Я согласен на <a href="/privacy/">обработку персональных данных</a> и ознакомился с <a href="/terms/">правилами</a> * </label>
                    </div>
                </div>

                <div class="right" id="order-summary">
                    <div class="item">
                        <div class="boxs">
                            <div class="box">
                                <b>Товаров на сумму:</b>
                                <b id="summary-base-price"><?=number_format($arResult['ORDER_BASE_PRICE'], 0, '.', ' ')?> руб.</b>
                            </div>

                            <div class="box" <?if ($arResult['ORDER_DISCOUNT_PRICE'] <= 0):?>style="display:none;"<?endif;?>>
                                <span>Скидка:</span>
                                <span id="summary-discount-price" style="text-decoration: none;"><!-- line-through -->
                                    <?=number_format($arResult['ORDER_DISCOUNT_PRICE'], 0, '.', ' ')?> руб
                                </span>
                                <span id="summary-discount-percent" style="margin-left: 5px; font-weight: bold; color: #e53935; display:none;">
                                     <?
                                     if ($arResult['ORDER_BASE_PRICE'] > 0 && $arResult['ORDER_DISCOUNT_PRICE'] > 0) {
                                         $percent = round(($arResult['ORDER_DISCOUNT_PRICE'] / $arResult['ORDER_BASE_PRICE']) * 100, 0);
                                         if ($percent > 0) {
                                             echo '('.$percent.'%)';
                                         }
                                     }
                                     ?>
                                </span>
                            </div>

                            <div class="box">
                                <span>Доставка:</span>
                                <span id="summary-delivery-price">0 руб</span>
                            </div>

                            <div class="box">
                                <span>Общий вес:</span>
                                <span id="summary-weight"><?=round($arResult['ORDER_WEIGHT']/1000, 3)?> кг</span>
                            </div>
                        </div>

                        <div class="info">
                            <div class="promocode">
                                <input type="text" placeholder="Введите промокод" id="coupon-input">
                                <button type="button" class="apply-coupon-btn">Применить</button>
                            </div>
                            <p>Если у вас есть второй промокод, введите его в поле промокода после применения первого. Итоговые скидки отобразятся на странице оформления заказа</p>
                        </div>

                        <div class="total">
                            <h4>Итого:</h4>
                            <h3 id="summary-total-price"><?=number_format($arResult['ORDER_PRICE'], 0, '.', ' ')?> р.</h3>
                        </div>

                        <!--
                        <div style="margin-top: 20px;">
                            <button type="submit" class="order_btn main-submit-btn" style="width: 100%; justify-content: center;">Оформить заказ</button>
                        </div>
                        -->
                    </div>

                    <div class="order_btns">
                        <button type="button" class="order_btn"><img src="/local/restore/img/orderBtn-icon1.svg" alt=""> О доставке и оплате</button>
                        <button type="button" class="order_btn"><img src="/local/restore/img/orderBtn-icon2.svg" alt=""> Упаковка посылок</button>
                        <button type="button" class="order_btn"><img src="/local/restore/img/orderBtn-icon3.svg" alt=""> Добавить открытку</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/inputmask/dist/inputmask.min.js"></script>
<script>
    const phoneInput = document.getElementById('phonee');
    if(phoneInput) {
        Inputmask({
            mask: "+7 (999) 999-99-99",
            placeholder: "_",
            showMaskOnHover: false
        }).mask(phoneInput);
    }
</script>

<script>
    $(document).ready(function() {
        const ajaxUrl = '/order/ajax.php';
        const orderForm = $('#order-form');

        $('.btn-next-step').on('click', function() {
            var currentCollapse = $(this).closest('.accordion-collapse');
            var nextAccordionItem = currentCollapse.closest('.accordion-item').next('.accordion-item');

            if (nextAccordionItem.length) {
                var bsCollapseCurrent = new bootstrap.Collapse(currentCollapse[0], { toggle: false });
                bsCollapseCurrent.hide();

                var nextCollapse = nextAccordionItem.find('.accordion-collapse')[0];
                var bsCollapseNext = new bootstrap.Collapse(nextCollapse, { toggle: false });
                bsCollapseNext.show();
            }
        });

        $('.btn-prev-step').on('click', function() {
            var currentCollapse = $(this).closest('.accordion-collapse');
            var prevAccordionItem = currentCollapse.closest('.accordion-item').prev('.accordion-item');

            if (prevAccordionItem.length) {
                var bsCollapseCurrent = new bootstrap.Collapse(currentCollapse[0], { toggle: false });
                bsCollapseCurrent.hide();

                var prevCollapse = prevAccordionItem.find('.accordion-collapse')[0];
                var bsCollapsePrev = new bootstrap.Collapse(prevCollapse, { toggle: false });
                bsCollapsePrev.show();
            }
        });

        orderForm.on('click', '.apply-coupon-btn-mob', function() {
            let coupon = $('#coupon-input-mob').val();
            $('#coupon-input').val(coupon);
            $('.apply-coupon-btn').trigger('click');
        });


        // Изменение количества
        orderForm.on('click', '[data-action="quantity-plus"], [data-action="quantity-minus"]', function() {
            let btn = $(this);
            let card = btn.closest('.backet_card');
            let basketId = card.data('basket-id');
            let currentQuantity = parseInt(card.find('.calc_total').text());

            let isPlus = btn.data('action') === 'quantity-plus';
            let newQuantity = isPlus ? currentQuantity+1 : currentQuantity-1;

            if (newQuantity < 1) return;

            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                data: {
                    action: 'updateQuantity',
                    basketId: basketId,
                    quantity: newQuantity,
                    sessid: BX.bitrix_sessid()
                },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        location.reload();
                    } else {
                        alert(response.error || 'Произошла ошибка');
                    }
                }
            });
        });

        // Удаление товара
        orderForm.on('click', '[data-action="delete-item"]', function() {
            let card = $(this).closest('.backet_card');
            let basketId = card.data('basket-id');

            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                data: {
                    action: 'deleteItem',
                    basketId: basketId,
                    sessid: BX.bitrix_sessid()
                },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        location.reload();
                    } else {
                        alert(response.error || 'Произошла ошибка');
                    }
                }
            });
        });


        orderForm.on('click', '.apply-coupon-btn', function() {
            let coupon = $('#coupon-input').val();
            if (!coupon) {
                alert('Пожалуйста, введите промокод.');
                return;
            }

            $('#order-summary').css('opacity', '0.5');

            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                data: {
                    action: 'applyCoupon',
                    coupon: coupon,
                    sessid: BX.bitrix_sessid()
                },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        $('#summary-total-price').text(response.totalPriceFormatted);
                        $('#summary-base-price').text(response.basePriceFormatted);

                        var $discountBox = $('#summary-discount-price').closest('.box');

                        if (response.discountPrice > 0) {
                            $('#summary-discount-price').text(response.discountPriceFormatted);
                            if (response.discountPercent > 0) {
                                $('#summary-discount-percent').text('(' + response.discountPercent + '%)').show();
                            }
                            $discountBox.show();
                        } else {
                            $('#summary-discount-price').text('0 руб');
                            $('#summary-discount-percent').hide();
                            $discountBox.hide();
                        }
                        location.reload();
                    } else {
                        alert(response.error || 'Не удалось применить промокод.');
                    }
                },
                error: function() {
                    alert('Произошла ошибка на сервере.');
                },
                complete: function() {
                    $('#order-summary').css('opacity', '1');
                }
            });
        });



        orderForm.on('change', 'input[name="DELIVERY_ID"]', function() {
            let selectedDelivery = $(this);
            let deliveryId = selectedDelivery.val();

            // Показываем блок адреса, если выбрана доставка
            if(deliveryId=='4') {
                $('#address-block').show();
            }else{
                $('#address-block').hide();
            }

            $('#order-summary').css('opacity', '0.5');

            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                data: {
                    action: 'recalculateOrder',
                    DELIVERY_ID: deliveryId,
                    sessid: BX.bitrix_sessid()
                },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        $('#summary-delivery-price').text(response.deliveryPriceFormatted);
                        $('#summary-total-price').text(response.totalPriceFormatted);
                        $('#summary-base-price').text(response.basePriceFormatted);

                        var $discountBox = $('#summary-discount-price').closest('.box');
                        if (response.discountPrice > 0) {
                            $('#summary-discount-price').text(response.discountPriceFormatted);
                            $discountBox.show();
                        } else {
                            $discountBox.hide();
                        }

                    } else {
                        alert(response.error || 'Ошибка пересчета стоимости.');
                    }
                },
                error: function() {
                    alert('Произошла ошибка на сервере при пересчете.');
                },
                complete: function() {
                    $('#order-summary').css('opacity', '1');
                }
            });
        });


        // Оформление заказа
        orderForm.on('submit', function(e) {
            e.preventDefault();

            // Валидация формы: если есть невалидное поле в скрытом шаге — раскрываем шаг и фокусируем поле
            var formEl = this;
            var invalidEl = formEl.querySelector(':invalid');
            if (invalidEl) {
                var collapseEl = invalidEl.closest('.accordion-collapse');
                if (collapseEl && !collapseEl.classList.contains('show')) {
                    try {
                        var bs = bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
                        bs.show();
                    } catch (err) {}
                }

                setTimeout(function() {
                    try {
                        invalidEl.focus({ preventScroll: false });
                    } catch (err) {
                        try { invalidEl.focus(); } catch (err2) {}
                    }

                    if (typeof formEl.reportValidity === 'function') {
                        formEl.reportValidity();
                    }
                }, 60);

                return;
            }

let formData = $(this).serializeArray();
            formData.push({name: "action", value: "createOrder"});
            formData.push({name: "sessid", value: BX.bitrix_sessid()});

            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                data: $.param(formData),
                dataType: 'json',
                success: function(response) {
                    if(response.success && response.orderId) {
                        window.location.href = '/profile/?tab=orders';
                        //window.location.href = '/personal/orders/'; // Или '/order/success.php?ORDER_ID=' + response.orderId;
                    } else {
                        alert('Ошибка оформления: ' + (response.errors ? response.errors.join("\n") : 'Неизвестная ошибка'));
                    }
                },
                error: function() {
                    alert('Произошла ошибка на сервере.');
                }
            });
        });
    });

</script>

<script>
    $(document).ready(function() {
        var summaryBlock = $('#order-summary');
        if (summaryBlock.length) {
            var summaryContainer = summaryBlock.closest('.right');
            var summaryInitialTop = summaryBlock.offset().top;
            var originalWidth = 0;
            var containerOffsetLeft = 0;

            function calculatePosition() {
                summaryBlock.css({'position': '', 'width': '', 'left': '', 'right': ''});
                originalWidth = summaryBlock.width();
                containerOffsetLeft = summaryContainer.offset().left;

                if (summaryBlock.hasClass('fixed-summary')) {
                    summaryBlock.css({
                        'width': originalWidth + 'px',
                        'left': containerOffsetLeft + 'px',
                        'right': 'auto'
                    });
                }
            }

            calculatePosition();
            $(window).on('resize', calculatePosition);

            $(window).on('scroll', function() {
                var scrollTop = $(window).scrollTop();
                if (scrollTop > summaryInitialTop - 20) {
                    summaryBlock.css({
                        'width': originalWidth + 'px',
                        'left': containerOffsetLeft + 'px',
                        'right': 'auto'
                    });
                    summaryBlock.addClass('fixed-summary');
                } else {
                    summaryBlock.removeClass('fixed-summary');
                    summaryBlock.css({
                        'width': '',
                        'left': '',
                        'right': ''
                    });
                }
            });
        }
    });
</script>







<section class="platform-update" style="padding: 40px 0;">
    <div class="container">
        <div class="platform-update__content">
            <h2 class="sec_title">Обновленная структура платформы</h2>
            <p>
                Теперь аккаунт создается без немедленного выбора тарифа: в профиле можно вести несколько компаний,
                а тарифы и лимиты привязаны к каждой компании отдельно. Это удобно для холдингов и SMB, где один
                аккаунт управляет несколькими юридическими лицами.
            </p>

            <h3>Авторизация и профиль</h3>
            <ul>
                <li>Регистрация/вход по email и паролю или через Google.</li>
                <li>После входа открывается профиль с дашбордом и списком компаний (изначально пустой).</li>
                <li>На компанию предоставляется пробный период 14 дней без глобального тарифа.</li>
            </ul>
            <p>
                Подробнее о стартовой работе: <a href="https://support.moysklad.ru/hc/ru/articles/202968586-%D0%9D%D0%B0%D1%87%D0%B0%D0%BB%D0%BE-%D1%80%D0%B0%D0%B1%D0%BE%D1%82%D1%8B" target="_blank" rel="noopener noreferrer">support.moysklad</a>.
            </p>

            <h3>Компании: создание и управление</h3>
            <ul>
                <li>В разделе «Компании» — таблица с названием, статусом тарифа и количеством складов.</li>
                <li>Форма создания: название, ИНН, адрес, описание, валюта (₽ по умолчанию).</li>
                <li>После создания — переход в настройки компании для тарифа и складов.</li>
                <li>Переключение активной компании — через dropdown в хедере.</li>
                <li>Роли аккаунта: владелец по умолчанию, приглашение пользователей по email с ролями per компания.</li>
            </ul>

            <h3>Настройки компании: тарифы и склады</h3>
            <ul>
                <li><strong>Тариф</strong>: Бесплатный / Старт / Про, оплата и лимиты на компанию, активация мгновенная.</li>
                <li><strong>Склады</strong>: список и форма добавления (название, адрес, ячейки), лимиты зависят от тарифа.</li>
                <li>Удаление склада возможно только если он пустой.</li>
            </ul>
            <p>
                Практики по управлению складами: <a href="https://geones.ru/1s-unf/sklad/" target="_blank" rel="noopener noreferrer">geones.ru</a>.
            </p>

            <h3>Интеграция с остальными механиками</h3>
            <ul>
                <li>Все операции (товары, приемка, журнал) выполняются в контексте выбранной компании и склада.</li>
                <li>Журнал фильтруется по компании; уведомления приходят per компания (например, низкие запасы).</li>
                <li>Дашборд отображает агрегаты по активной компании или по всем компаниям.</li>
                <li>Данные изолируются по tenant_id в БД, как в multi-tenant практике.</li>
            </ul>
            <p>
                Дополнительно: <a href="https://prowizard.store/company/articles/moysklad_instruktsiya_kak_rabotat_v_programme/" target="_blank" rel="noopener noreferrer">prowizard</a>,
                <a href="https://support.moysklad.ru/hc/ru/sections/360001917137-%D0%97%D0%BD%D0%B0%D0%BA%D0%BE%D0%BC%D1%81%D1%82%D0%B2%D0%BE-%D1%81-%D0%B8%D0%BD%D1%82%D0%B5%D1%80%D1%84%D0%B5%D0%B9%D1%81%D0%BE%D0%BC" target="_blank" rel="noopener noreferrer">support.moysklad</a>.
            </p>
        </div>
    </div>
</section>

<section class="banner_slider" style="padding-bottom: 0;">
    <img src="/local/restore/img/bg3.png" alt="" class="bg3">
    <div class="container">
        <div class="swiper bannerSlide">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="banner_block">
                        <img src="/local/restore/img/banner_slider1.jpg" alt="" class="banner_img">
                        <div class="banner_info">
                            <p>100% качество изделий</p>
                            <h1>Заголовок акции или специального предложения</h1>
                            <a href="#!">посмотреть предложение</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="banner_block">
                        <img src="/local/restore/img/banner_slider2.png" alt="" class="banner_img">
                        <div class="banner_info">
                            <p>100% качество изделий</p>
                            <h1>Баннер с фруктами - это всегда хорошо</h1>
                            <a href="#!">посмотреть предложение</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="banner_block">
                        <img src="/local/restore/img/banner_slider1.jpg" alt="" class="banner_img">
                        <div class="banner_info">
                            <p>100% качество изделий</p>
                            <h1>Заголовок акции или специального предложения</h1>
                            <a href="#!">посмотреть предложение</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="banner_block">
                        <img src="/local/restore/img/banner_slider2.png" alt="" class="banner_img">
                        <div class="banner_info">
                            <p>100% качество изделий</p>
                            <h1>Заголовок акции или специального предложения</h1>
                            <a href="#!">посмотреть предложение</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="banner_block">
                        <img src="/local/restore/img/banner_slider1.jpg" alt="" class="banner_img">
                        <div class="banner_info">
                            <p>100% качество изделий</p>
                            <h1>Заголовок акции или специального предложения</h1>
                            <a href="#!">посмотреть предложение</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<?
$recentlyViewed = json_decode($_COOKIE['recentlyViewed'] ?? '[]');
global $recentlyViewedFilter;
$recentlyViewedFilter = ['ID' => $recentlyViewed];
if (false)://!empty($recentlyViewed)?>
<?
$APPLICATION->IncludeComponent(
    "bitrix:catalog.section",
    "product_slider", // Имя вашего нового шаблона
    array(
        "IBLOCK_TYPE" => "catalog", // Ваш тип инфоблока
        "IBLOCK_ID" => "1", // Ваш ID инфоблока
        "SECTION_ID" => "", // ID раздела (если нужно вывести конкретный раздел)
        "ELEMENT_SORT_FIELD" => "sort",
        "ELEMENT_SORT_ORDER" => "asc",
        "FILTER_NAME" => "recentlyViewedFilter", // Фильтр для выборки (если нужно)
        "PAGE_ELEMENT_COUNT" => "6", // Количество товаров для вывода
        "PRICE_CODE" => array("BASE"), // Код типа цены
        "ACTION_VARIABLE" => "action",
        "PRODUCT_ID_VARIABLE" => "id",
        "SECTION_ID_VARIABLE" => "SECTION_ID",
        "SHOW_ALL_WO_SECTION" => "Y", // Показать, даже если раздел не указан
        "SET_TITLE" => "N",
        "COMPONENT_TEMPLATE" => "product_slider"
    ),
    false
);
?>
<?endif;?>

<section class="new product_new" style="background: none;">
    <div class="container">
        <div class="new_block">
            <div class="new_title">
                <h1 class="sec_title">Вы недавно смотрели
                </h1>
                <a href="#!" class="sec_link">всё просмотренное</a>
            </div>

            <div class="new_slider new_slider2">
                <div class="swiper newSlider2 swiper-initialized swiper-horizontal swiper-backface-hidden">
                    <div class="swiper-wrapper" id="swiper-wrapper-8aca8e8cd8c72e74" aria-live="polite">
                        <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 6" data-swiper-slide-index="0" style="width: 312.25px; margin-right: 20px;">
                            <div class="new_card">
                                <a href="#!" class="new_card-photo">
                                    <img src="/local/restore/img/new_slider-img5.png" alt="">
                                    <b class="red">15% sale</b>
                                </a>
                                <div class="card_info-wrap">
                                    <div class="new_card-info">
                                        <div class="new_info-box">
                                            <b>Кувшин</b>
                                            <p>Орнамент Р319 Петухи синие </p>
                                        </div>
                                        <div class="new_info-price">
                                            <b>3 990 р.</b>
                                            <span>4 1000 р.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide swiper-slide-next" role="group" aria-label="2 / 6" data-swiper-slide-index="1" style="width: 312.25px; margin-right: 20px;">
                            <div class="new_card">
                                <a href="#!" class="new_card-photo">
                                    <img src="/local/restore/img/new_slider-img2.png" alt="">
                                    <b class="green">NEW</b>
                                </a>
                                <div class="card_info-wrap">
                                    <div class="new_card-info">
                                        <div class="new_info-box">
                                            <b>Блюдо M173 тарелка для завтрака</b>
                                            <p>Орнамент IM03</p>
                                        </div>
                                        <div class="new_info-price">
                                            <b>3 990 р.</b>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide" role="group" aria-label="3 / 6" data-swiper-slide-index="2" style="width: 312.25px; margin-right: 20px;">
                            <div class="new_card">
                                <a href="#!" class="new_card-photo">
                                    <img src="/local/restore/img/new_slider-img1.png" alt="">
                                </a>
                                <div class="card_info-wrap">
                                    <div class="new_card-info">
                                        <div class="new_info-box">
                                            <b>Блюдо M173</b>
                                            <p>Орнамент IM03</p>
                                        </div>
                                        <div class="new_info-price">
                                            <b>3 990 р.</b>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide" role="group" aria-label="4 / 6" data-swiper-slide-index="3" style="width: 312.25px; margin-right: 20px;">
                            <div class="new_card">
                                <a href="#!" class="new_card-photo">
                                    <img src="/local/restore/img/new_slider-img6.png" alt="">
                                    <b class="green">NEW</b>
                                </a>
                                <div class="card_info-wrap">
                                    <div class="new_card-info">
                                        <div class="new_info-box">
                                            <b>Блюдо M173</b>
                                            <p>Орнамент IM03</p>
                                        </div>
                                        <div class="new_info-price">
                                            <b>3 990 р.</b>
                                            <span>4 1000 р.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide" role="group" aria-label="5 / 6" data-swiper-slide-index="4" style="width: 312.25px; margin-right: 20px;">
                            <div class="new_card">
                                <a href="#!" class="new_card-photo">
                                    <img src="/local/restore/img/new_slider-img3.png" alt="">
                                    <b class="red">15% sale</b>
                                </a>
                                <div class="card_info-wrap">
                                    <div class="new_card-info">
                                        <div class="new_info-box">
                                            <b>Кувшин</b>
                                            <p>Орнамент Р319 Петухи синие </p>
                                        </div>
                                        <div class="new_info-price">
                                            <b>3 990 р.</b>
                                            <span>4 1000 р.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide" role="group" aria-label="6 / 6" data-swiper-slide-index="5" style="width: 312.25px; margin-right: 20px;">
                            <div class="new_card">
                                <a href="#!" class="new_card-photo">
                                    <img src="/local/restore/img/new_slider-img4.png" alt="">
                                    <b class="green">NEW</b>
                                </a>
                                <div class="card_info-wrap">
                                    <div class="new_card-info">
                                        <div class="new_info-box">
                                            <b>Блюдо M173 тарелка для завтрака</b>
                                            <p>Орнамент IM03</p>
                                        </div>
                                        <div class="new_info-price">
                                            <b>3 990 р.</b>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-8aca8e8cd8c72e74"></div>
                <div class="swiper-button-prev" tabindex="0" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-8aca8e8cd8c72e74"></div>
            </div>

            <a href="#!" class="sec_link new_more-mob">все новинки</a>
        </div>
    </div>
</section>

<section class="home">
    <div class="container">
        <div class="home_cards">
            <div class="home_card">
                <img src="/local/restore/img/home_card-img1.svg" alt="">
                <div class="home_card-info">
                    <h4>О керамике</h4>
                    <p>Как создается наша керамика и как её использовать</p>
                </div>
            </div>
            <hr>
            <div class="home_card">
                <img src="/local/restore/img/home_card-img2.svg" alt="">
                <div class="home_card-info">
                    <h4>Доставка и оплата</h4>
                    <p>Информация по доставке  и получению заказов</p>
                </div>
            </div>
            <hr>
            <div class="home_card">
                <img src="/local/restore/img/home_card-img3.svg" alt="">
                <div class="home_card-info">
                    <h4>Наши магазины</h4>
                    <p>Способы связи, адреса магазинов и офисов</p>
                </div>
            </div>
            <hr>
            <div class="home_card">
                <img src="/local/restore/img/home_card-img4.svg" alt="">
                <div class="home_card-info">
                    <h4>Подарочные карты</h4>
                    <p>Пластиковые карты- сертификаты номиналом 2000, 3000 и 5000 р.</p>
                </div>
            </div>
        </div>
    </div>
    <img src="/local/restore/img/bg1.png" alt="" class="bg1">
</section>
</section>
