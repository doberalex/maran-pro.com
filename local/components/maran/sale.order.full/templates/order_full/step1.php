<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<table border="0" cellspacing="0" cellpadding="5">
    <tr>
        <td valign="top" width="60%">
            <table class="sale_order_full_table">
                <tr>
                    <td nowrap>
                        <? echo GetMessage("STOF_SELECT_PERS_TYPE") ?><br/><br/>
                        <?
                        foreach ($arResult["PERSON_TYPE_INFO"] as $v) {
                            ?>
                            <input type="radio" id="PERSON_TYPE_<?= $v["ID"] ?>"
                                   name="PERSON_TYPE"
                                   value="<?= $v["ID"] ?>"<? if ($v["CHECKED"] == "Y") echo " checked"; ?>>
                            <label for="PERSON_TYPE_<?= $v["ID"] ?>"><?= $v["NAME"] ?></label><?
                        }
                        ?>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <? echo GetMessage("STOF_PROC_DIFFERS") ?><br/><br/>
            <? echo GetMessage("STOF_PRIVATE_NOTES") ?>
        </td>
    </tr>
    <tr>
        <td valign="top" width="60%">
            <input type="submit" name="contButton" class="btn enter-submit btn-main"
                   value="<?= GetMessage("SALE_CONTINUE") ?>">
        </td>
    </tr>
</table>
