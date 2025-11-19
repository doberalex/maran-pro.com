<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<table class="order-step-info-table">
<tr>
	<td>
		<?
		if ($arResult["PAY_FROM_ACCOUNT"]=="Y")
		{
			?>
			<input type="checkbox" name="PAY_CURRENT_ACCOUNT" id="PAY_CURRENT_ACCOUNT" value="Y"<?if($arResult["PAY_CURRENT_ACCOUNT"]!="N") echo " checked";?>> <label for="PAY_CURRENT_ACCOUNT"><b><?echo GetMessage("STOF_PAY_FROM_ACCOUNT")?></b></label><br />
			<?=GetMessage("STOF_ACCOUNT_HINT1")?> <b><?=$arResult["CURRENT_BUDGET_FORMATED"]?></b> <?echo GetMessage("STOF_ACCOUNT_HINT2")?>
			<br /><br />
			<?
		}
		?>
		<?
		if(count($arResult["PAY_SYSTEM"])>0)
		{
			?>
			<table class="sale_order_full_table" id="sale_order_full_table" <? if ($arResult["PAY_FROM_ACCOUNT"]=="Y") echo "style=\"display:none_\""; ?>>
				<?
				foreach($arResult["PAY_SYSTEM"] as $arPaySystem)
				{
					?>
					<tr>
						<td>
							<label class="radio-label" for="ID_PAY_SYSTEM_ID_<?= $arPaySystem["ID"] ?>">
							<input class="radio" type="radio" id="ID_PAY_SYSTEM_ID_<?= $arPaySystem["ID"] ?>" name="PAY_SYSTEM_ID" value="<?= $arPaySystem["ID"] ?>"<?if ($arPaySystem["CHECKED"]=="Y") echo " checked";?>>
								<img alt="<?= $arPaySystem["PSA_NAME"] ?>" src="<?= $arPaySystem["PSA_LOGOTIP"]["SRC"] ?>" ><br />
									<?
									if (strlen($arPaySystem["DESCRIPTION"])>0)
										echo $arPaySystem["DESCRIPTION"]."<br />";
									?>
							</label>
						</td>
					</tr>

					<?
				}
				?>
			</table>
		<?
		}
		if ($arResult["HaveTaxExempts"]=="Y")
		{
			?>
			<br />
			<input type="checkbox" name="TAX_EXEMPT" value="Y" checked> <b><?echo GetMessage("STOF_TAX_EX")?></b><br />
			<?echo GetMessage("STOF_TAX_EX_PROMT")?>
			<br /><br />
			<?
		}
		?>
	</td>
</tr>
</table>
<button type="submit"  name="contButton"  class="step2 btn btn-main" type="submit"><?= GetMessage('SALE_CONTINUE') ?></button>
