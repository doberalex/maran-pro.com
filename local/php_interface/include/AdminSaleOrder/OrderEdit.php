<?php

class OrderEdit
{
    public static function AdminOrderEdit(): array
    {
        return array(
            "BLOCKSET" => "OrderEdit",
//            "check" => array("OrderEdit", "mycheck"),
            "action" => array("OrderEdit", "myaction"),
//            "getScripts" => array("OrderEdit", "mygetScripts"),
            "getBlocksBrief" => array("OrderEdit", "mygetBlocksBrief"),
            "getBlockContent" => array("OrderEdit", "mygetBlockContent"),
        );
    }
    public static function myaction($args): bool
    {
        updateOrder($args['ORDER']);
        if (!empty($_POST['CHECK_PAY']) && $_POST['CHECK_PAY'][0] == 'on') {
            $args['ORDER']->getPropertyCollection()->getItemByOrderPropertyCode('CHECK_PAY')->setValue('Y');
            $args['ORDER']->save();
        }
        if (!empty($_POST['CHECK_PAY']) && $_POST['CHECK_PAY'][0] == 'off') {
            $args['ORDER']->getPropertyCollection()->getItemByOrderPropertyCode('CHECK_PAY')->setValue('N');
            $args['ORDER']->save();
        }
        // заказ сохранен, сохраняем данные пользовательских блоков
        // возвращаем True в случае успеха и False - в случае ошибки
        // в случае ошибки $GLOBALS["APPLICATION"]->ThrowException("Ошибка!!!", "ERROR");
        return true;
    }

//    public static function mycheck($args): bool
//    {
//        // заказ еще не сохранен, делаем проверки
//        // возвращаем True, если можно все сохранять, иначе False
//        // в случае ошибки $GLOBALS["APPLICATION"]->ThrowException("Ошибка!!!", "ERROR");
//        return true;
//    }

    public static function mygetBlocksBrief($args): array
    {
        return array(
            'custom_table' => array("TITLE" => "Подтверждение заказа"),
        );
    }

    public static function mygetBlockContent($blockCode, $selectedTab, $args): string
    {
        $result = '';
        $id = !empty($args['ORDER']) ? $args['ORDER']->getId() : 0;

        $checkPay = $args['ORDER']->getPropertyCollection()->getItemByOrderPropertyCode('CHECK_PAY');

        $checkboxChecked = '';
        $input = '';

        if (!is_null($checkPay)) {
            $checkPayValue = $checkPay->getValue();
            if (!empty($checkPayValue) && $checkPayValue == 'Y') {
                $checkboxChecked = 'checked';
            }
            $input = "Подтверждение заказа <input type='checkbox' name='CHECK_PAY[]' value='on' " . $checkboxChecked . ">
                                            <input type='hidden' name='CHECK_PAY[]' value='off'>";
        }

        if ($selectedTab == 'tab_order') {
            if ($blockCode == 'custom_table') {
                $result = "
                <div class='adm-bus-pay'>
                    <div class='adm-bus-pay-section'>
                        <div class='adm-bus-pay-section-title-container'>
                            <div class='adm-bus-pay-section-title'>Подтверждение заказа ID - " . $id . " для оплаты</div>
                        </div>
                        <div class='adm-bus-section-container-section-content'>
                            <div class='adm-bus-section-container-section-status'>
                                <div class='adm-shipment-block-short-info'>
                                    " . $input . "                                
                                </div>
                            </div>
                        </div>                
                    </div>
                </div>
                ";
            }
        }

        return $result;
    }
    //вставим итоговую стоимость заказа в кастомное поле №2 на странице создания/изменения заказа
//    public static function mygetScripts($args)
//    {
//        $id = !empty($args['ORDER']) ? $args['ORDER']->getId() : 0;
//
//        return '<script type="text/javascript"> BX.ready(function(){
//			BX.Sale.Admin.OrderEditPage.registerFieldsUpdaters({
//				"TOTAL_PRICES": function(prices){
//					var custom = BX("custom2_field");
//					if (custom2_field)
//						custom2_field.value = prices.PRICE_TOTAL;
//				}
//			});
//		});	</script>';
//    }

}