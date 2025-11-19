<?php
use Bitrix\Main\Loader;
Loader::includeModule("highloadblock");
use Bitrix\Highloadblock as HL;
use Bitrix\Main\Entity;

class DeliveryInfoHL
{
    public int $hlbl_ID = 6;
    private $dataClass;

    public function IssetId (int $order_id): bool
    {
        $this->Help();
        $rsData = $this->dataClass::getList(array(
            "select" => array("UF_ORDER_ID"),
            "order" => array("ID" => "ASC"),
            "filter" => array("UF_ORDER_ID"=>$order_id,)
        ))->Fetch();
        if ($rsData) {
            return true;
        } else {
            return false;
        }
    }

    public function SetIdOrder(int $order_id): bool
    {
        $this->Help();
        $data = array(
            "UF_ORDER_ID" => $order_id,
        );
        $res = $this->dataClass::add($data);
        return $res->isSuccess();
    }

    public function Help()
    {
        $hlblock = HL\HighloadBlockTable::getById($this->hlbl_ID)->fetch();
        $entity = HL\HighloadBlockTable::compileEntity($hlblock);
        $this->dataClass = $entity->getDataClass();
    }

    public function getData(int $order_id): array
    {
        $this->Help();
        $rsData = $this->dataClass::getList(array(
            "select" => array("*"),
            "order" => array("ID" => "ASC"),
            "filter" => array("UF_ORDER_ID"=>$order_id,)
        ))->Fetch();

        return $rsData;
    }

    public function DateFormat($date): string
    {
        if (is_null($date)) {
            return '';
        }
        return $date->format('Y-m-d');
    }

    public function getDateHl($date): string
    {
        if (is_null($date)) {
            return '';
        }
        return $date->format('d-m-Y');
    }

    public function updateFile(int $hl_id, array $data): bool
    {
        $this->Help();
        $dataF = [
            'UF_SHIPPING_DOC' => $data
        ];
        $result = $this->dataClass::update($hl_id, $dataF);
        return $result->isSuccess();
    }

    public function updateDataHl(int $hl_id, array $data): bool
    {
        $this->Help();
        $result = $this->dataClass::update($hl_id, $data);
        return $result->isSuccess();
    }

}
