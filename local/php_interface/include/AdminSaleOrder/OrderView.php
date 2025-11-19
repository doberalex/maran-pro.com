<?php

class OrderView
{
    public static function AdminOrderView(): array
    {
        return array("BLOCKSET" => "OrderView",
//            "getScripts" => array("OrderView", "mygetScripts"),
            "getBlocksBrief" => array("OrderView", "mygetBlocksBrief"),
            "getBlockContent" => array("OrderView", "mygetBlockContent"),
        );
    }

    public static function mygetBlocksBrief($args): array
    {
        return array(
            'custom_table' => array("TITLE" => "Подтверждение заказа"),
        );
    }

//    public static function mygetScripts($args)
//    {
//        return '<script type="text/javascript">... </script>';
//    }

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
            $input = "Подтверждение заказа <input type='checkbox' disabled " . $checkboxChecked . ">";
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
}