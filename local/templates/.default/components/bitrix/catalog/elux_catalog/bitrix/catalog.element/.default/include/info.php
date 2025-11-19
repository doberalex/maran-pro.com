<?php
switch ($shippingStatus)
{
	case 'A':
		$shippingMessage = 'CATALOG_DELIVERY_FROM_STOCK';
		break;
	case 'B':
		$shippingMessage = 'CATALOG_AVAILABLE';
		break;
	case 'C':
		$shippingMessage = 'CATALOG_ORDERABLE';
		break;
	case 'D':
		$shippingMessage = 'CATALOG_UPON_REQUEST';
		break;
	default:
		$shippingMessage = '';
}
?>
<div class="tab">
	<div class="tab__header">
		<div class="tab__link --active"><?= GetMessage('CATALOG_PRODUCT') ?></div>
		<div class="tab__link"><?= GetMessage('CATALOG_SPECIFICATIONS') ?></div>
		<?php if ($arResult['DOCUMENTS']): ?>
			<div class="tab__link"><?= GetMessage('CATALOG_DOCUMENTS') ?></div>
		<?php endif ?>
		<?php if ($shippingStatus): ?>
			<div class="tab__link"><?= GetMessage('CATALOG_SHIPPING_STATUS') ?></div>
		<?php endif ?>
	</div>
	<div class="tab__container --editor">
		<div class="tab__block --active">
			<div class="tab__block-title">
                <span><?= GetMessage('CATALOG_PRODUCT') ?></span>
            </div>
			<div itemprop="description" class="tab__block-inner">
				<h3>Electrolux Professional <?= $model ?> <?= GetMessage('CATALOG_PRODUCT_FEATURES') ?></h3>
                <p><?= $arResult['DETAIL_TEXT'] ?></p>
                <p><?= $title_seo ?></p>
			</div>
		</div>
		<div class="tab__block">
			<div class="tab__block-title"><span><?= GetMessage('CATALOG_SPECIFICATIONS') ?></span></div>
			<div class="tab__block-inner">
				<h3>Electrolux Professional <?= $model ?> <?= GetMessage('CATALOG_SPECIFICATIONS') ?></h3>
				<ul>
					<?php foreach ($arResult['PROPERTIES'] as $property):
						if (is_array($property['~VALUE']))
						{
							continue;
						}
						$value = trim($property['~VALUE']);
						if (!$value)
						{
							continue;
						}

						switch ($property['NAME'])
						{
							case 'TITLE':
							case 'Title':
							case 'Text':
							case 'url':
							case 'Canonical':
							case 'Shipping_Status':
							case 'Shipping Status':
							case 'Lieferstatus':
							case 'Delivery_from_Stock':
							case 'disc_group':
							case 'Sale price':
							case 'Status':
								continue 2;
						}

						if ($property['Link'])
						{
							$value = "<a rel='nofollow' target='_blank' href='$value'>manufacturer's website</a>";
						}
						?>
						<li><?= $property['NAME'] ?>: <?= $value ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		<?php if ($arResult['DOCUMENTS']): ?>
			<div class="tab__block">
				<div class="tab__block-title"><span><?= GetMessage('CATALOG_DOCUMENTS') ?></span></div>
				<div class="tab__block-inner">
					<h3>Electrolux Professional <?= $model ?> <?= GetMessage('CATALOG_DOCUMENTS') ?></h3>
					<!--googleoff: all-->
					<ul>
						<?php foreach ($arResult['DOCUMENTS'] as $doc): ?>
							<li><?= $doc['UF_TYPE'] ?>: <a rel='nofollow' target='_blank' href='https://tools.electroluxprofessional.com/Mirror/Doc/<?= $doc['UF_URL'] ?>'><?= $doc['UF_TITLE'] ?></a></li>
						<?php endforeach; ?>
					</ul>
					<!--googleon: all-->
				</div>
			</div>
		<?php endif; ?>
		<?php if ($shippingStatus): ?>
			<div class="tab__block">
				<div class="tab__block-title"><span><?= GetMessage('CATALOG_SHIPPING_STATUS') ?></span></div>
				<div class="tab__block-inner">
					<h3>Electrolux Professional <?= $model ?> <?= GetMessage('CATALOG_SHIPPING_STATUS') ?></h3>
					<div><p><?= GetMessage($shippingMessage) ?></p></div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>
<div class="clb"></div>
