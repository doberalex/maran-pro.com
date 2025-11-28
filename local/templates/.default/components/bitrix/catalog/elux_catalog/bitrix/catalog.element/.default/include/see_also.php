<?php
if (SITE_ID === 's1')
{
	$brandProperty = 'Marke';
	$modelProperty = 'Modell';
} else
{
	$brandProperty = 'Brand';
	$modelProperty = 'Model';
}

$LINK_ON_PAGE = 30;
$items = [];

$res = CIBlockElement::GetList(
	array('ID' => 'ASC'),
	array(
		'>ID' => $arResult['ID'],
		'SECTION_ID' => $arResult['IBLOCK_SECTION_ID'],
		'IBLOCK_ID ' => $IBLOCK_ID,
	),
	false,
	array(
		'nTopCount' => $LINK_ON_PAGE
	),
	array("ID", "NAME", "DETAIL_PAGE_URL", "DETAIL_PICTURE", "PROPERTY_$modelProperty", "PROPERTY_$brandProperty")
);

while ($arItem = $res->GetNextElement())
{
	$items[] = $arItem->GetFields();
}

if (count($items) < $LINK_ON_PAGE)
{
	$res = CIBlockElement::GetList(
		array('ID' => 'ASC'),
		array(
			'!ID' => $arResult['ID'],
			'SECTION_ID' => $arResult['IBLOCK_SECTION_ID'],
			'IBLOCK_ID ' => $IBLOCK_ID,
		),
		false,
		array(
			'nTopCount' => ($LINK_ON_PAGE - count($items))
		),
		array("ID", "NAME", "DETAIL_PAGE_URL", "DETAIL_PICTURE", "PROPERTY_$modelProperty", "PROPERTY_$brandProperty")
	);
	while ($arItem = $res->GetNextElement())
	{
		$items[] = $arItem->GetFields();
	}
}
?>
<?php if (count($items)) : ?>
	<section class="also section">
        <div class="wrap">
            <h2 class="h2"><?= GetMessage('CATALOG_SEE_ALSO') ?></h2>
            <div class="also__inner">
                <?php
                if (count($items) > 1) { ?>
                    <div class="also__arrow --prev">
                        <svg width="22" height="18" viewBox="0 0 22 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8.56267 0.874973C8.6696 0.874355 8.7756 0.894852 8.8746 0.935284C8.97359 0.975718 9.06363 1.0353 9.13955 1.1106C9.2157 1.18613 9.27615 1.276 9.3174 1.37501C9.35865 1.47402 9.37988 1.58021 9.37988 1.68747C9.37988 1.79473 9.35865 1.90093 9.3174 1.99994C9.27615 2.09895 9.2157 2.18882 9.13955 2.26435L2.3958 8.99997L9.13955 15.7356C9.29254 15.8886 9.3785 16.0961 9.3785 16.3125C9.3785 16.5288 9.29254 16.7363 9.13955 16.8893C8.98655 17.0423 8.77904 17.1283 8.56267 17.1283C8.3463 17.1283 8.13879 17.0423 7.9858 16.8893L0.673298 9.57685C0.597143 9.50131 0.536696 9.41145 0.495447 9.31244C0.454198 9.21343 0.43296 9.10723 0.43296 8.99997C0.43296 8.89271 0.454198 8.78651 0.495447 8.6875C0.536696 8.58849 0.597143 8.49863 0.673298 8.4231L7.9858 1.1106C8.06172 1.0353 8.15176 0.975717 8.25075 0.935284C8.34974 0.894852 8.45574 0.874355 8.56267 0.874973Z" fill="white" />
                            <path d="M1.25 8.1875L20.75 8.1875C20.9655 8.1875 21.1722 8.2731 21.3245 8.42548C21.4769 8.57785 21.5625 8.78451 21.5625 9C21.5625 9.21549 21.4769 9.42215 21.3245 9.57452C21.1722 9.7269 20.9655 9.8125 20.75 9.8125L1.25 9.8125C1.03451 9.8125 0.827847 9.7269 0.675474 9.57452C0.5231 9.42215 0.437498 9.21549 0.437498 9C0.437498 8.78451 0.5231 8.57785 0.675474 8.42547C0.827847 8.2731 1.03451 8.1875 1.25 8.1875Z" fill="white" />
                        </svg>
                    </div>
                    <?php
                }?>
                <div class="also__slider swiper">
                    <div class="swiper-wrapper">
                        <?php foreach ($items as $item) :
                            $file = CFile::ResizeImageGet($item['DETAIL_PICTURE'], array('width' => 196, 'height' => 119), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                            ?>
                            <div class="swiper-slide">
                                <a class="also__item" href="<?= $item['DETAIL_PAGE_URL'] ?>">
                                    <div class="also__img">
                                        <?php if ($item['DETAIL_PICTURE']): ?>
                                            <img width="<?= $file['width'] ?>" height="<?= $file['height'] ?>" src="<?= $file['src'] ?>" alt="Electrolux Professional <?= $item["PROPERTY_".strtoupper($modelProperty)."_VALUE"] ?>">
                                        <?php endif; ?>
                                        <?php if (!$item['DETAIL_PICTURE']): ?>
                                            <img height="119" src="/img/sorry_big_<?= SITE_CUR_LANG ?>.gif" alt="Electrolux Professional <?= $item["PROPERTY_".strtoupper($modelProperty)."_VALUE"] ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="also__text">Electrolux Professional <?= $item["PROPERTY_".strtoupper($modelProperty)."_VALUE"] ?></div>
                                </a>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
                <?php
                if (count($items) > 1) { ?>
                    <div class="also__arrow --next">
                        <svg width="22" height="18" viewBox="0 0 22 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.4373 17.125C13.3304 17.1256 13.2244 17.1051 13.1254 17.0647C13.0264 17.0243 12.9364 16.9647 12.8605 16.8894C12.7843 16.8139 12.7239 16.724 12.6826 16.625C12.6414 16.526 12.6201 16.4198 12.6201 16.3125C12.6201 16.2053 12.6414 16.0991 12.6826 16.0001C12.7239 15.901 12.7843 15.8112 12.8605 15.7357L19.6042 9.00003L12.8605 2.2644C12.7075 2.11141 12.6215 1.9039 12.6215 1.68753C12.6215 1.47116 12.7075 1.26365 12.8605 1.11065C13.0135 0.957657 13.221 0.871704 13.4373 0.871704C13.6537 0.871704 13.8612 0.957657 14.0142 1.11065L21.3267 8.42315C21.4029 8.49869 21.4633 8.58855 21.5046 8.68756C21.5458 8.78657 21.567 8.89277 21.567 9.00003C21.567 9.10729 21.5458 9.21349 21.5046 9.3125C21.4633 9.41151 21.4029 9.50137 21.3267 9.5769L14.0142 16.8894C13.9383 16.9647 13.8482 17.0243 13.7493 17.0647C13.6503 17.1051 13.5443 17.1256 13.4373 17.125Z" fill="white" />
                            <path d="M20.75 9.8125L1.25 9.8125C1.03451 9.8125 0.827849 9.7269 0.675475 9.57452C0.523102 9.42215 0.4375 9.21549 0.4375 9C0.4375 8.78451 0.523102 8.57785 0.675476 8.42548C0.827849 8.2731 1.03451 8.1875 1.25 8.1875L20.75 8.1875C20.9655 8.1875 21.1722 8.27311 21.3245 8.42548C21.4769 8.57785 21.5625 8.78452 21.5625 9C21.5625 9.21549 21.4769 9.42216 21.3245 9.57453C21.1722 9.7269 20.9655 9.8125 20.75 9.8125Z" fill="white" />
                        </svg>
                    </div>
                    <?php
                }?>
            </div>
        </div>
	</section>
<?php endif; ?>
