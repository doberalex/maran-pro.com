<?php
/**
 * @var \Bitrix\Sale\Order $order
 */

$translate = [
	'VORNAME' => 'Name',
	'COUNTRY' => 'Country',
	'FIRMA' => 'Company',
	'NACHNAME' => 'Last name',
	'ADRESS' => 'Adress',
	'ADRESS2' => 'Adress',
	'PERSONAL_NOTES' => 'Additional address',
	'PERSONAL_NOTES2' => 'Additional address',
	'WORK_NOTES' => 'VAT Reg.No',
	'ZIP' => 'ZIP',
	'ZIP2' => 'ZIP',
	'CITY' => 'City',
	'CITY2' => 'City',
	'EMAIL' => 'Email',
	'PHONE' => 'Phone',
	'MOBILE' => 'Mobile phone',
];

$basket = $order->getBasket();

$user = CUser::GetByID($order->getUserId())->fetch();
$country = CSaleLocation::GetByID($user['PERSONAL_COUNTRY'], 'en');

ob_start();
?>
<style>
	table {
		border-collapse: collapse;
	}
	th, td {
		padding: 5px 10px;
		border: 1px solid #f2f2f2;
	}
</style>
<table>
	<thead>
	<tr>
		<th colspan="2">Order details</th>
	</tr>
	</thead>
	<tbody>
	<tr>
		<td>Number:</td>
		<td><?= $order->getField('ACCOUNT_NUMBER') ?></td>
	</tr>
	<tr>
		<td>Date:</td>
		<td><?= $order->getField('DATE_INSERT')->format('d.m.Y H:i') ?></td>
	</tr>
	<?php foreach ($order->getPropertyCollection() as $property) :
		$field = $property->getFieldValues();
		if(!$field['VALUE'])
		{
			continue;
		}
		$key = strtoupper($field['CODE']);
		?>
	<tr>
		<td><?= array_key_exists($key, $translate) ? $translate[$key] : $key ?>:</td>
		<td><?= $field['VALUE'] ?></td>
	</tr>
	<?php endforeach; ?>
	</tbody>
</table>
<br>
<table>
	<tbody>
	<tr>
		<th colspan="5">Products</th>
	</tr>
	<tr>
		<th>#</th>
		<th>Name</th>
		<th>Quantity</th>
		<th>Price</th>
		<th>Sum</th>
	</tr>
	<?php
	$total = 0;
	foreach ($basket->getBasketItems()  as $i => $product) :
		$quantity = (float) $product->getField('QUANTITY');
		$price = $product->getField('PRICE');
		$sum = $price*$quantity;
		$total += $sum;
		?>
	<tr>
		<td><?= ($i+1) ?></td>
		<td><a href="https://www.maran-pro.com<?= $product->getField('DETAIL_PAGE_URL') ?>" target="_blank"><?= $product->getField('NAME') ?></a></td>
		<td align="right"><?= $quantity ?></td>
		<td align="right"><?= number_format($price, 2) ?></td>
		<td align="right"><?= number_format($sum, 2)  ?></td>
	</tr>
	<?php endforeach; ?>
	<tr>
		<th colspan="4" align="right">Total:</th>
		<th align="right"><?= number_format($total, 2)  ?></th>
	</tr>
	</tbody>
</table>
<br>
<table>
	<tbody>
	<tr>
		<th colspan="2">User</th>
	</tr>
	<tr>
		<td>Name:</td>
		<td><?= $user['NAME'] ?></td>
	</tr>
	<tr>
		<td>Last name:</td>
		<td><?= $user['LAST_NAME'] ?></td>
	</tr>
	<tr>
		<td>Email:</td>
		<td><?= $user['EMAIL'] ?></td>
	</tr>
	<tr>
		<td>Phone:</td>
		<td><?= $user['PERSONAL_PHONE'] ?></td>
	</tr>
	<tr>
		<td>Mobile:</td>
		<td><?= $user['PERSONAL_MOBILE'] ?></td>
	</tr>
	<tr>
		<td>Street:</td>
		<td><?= $user['PERSONAL_STREET'] ?></td>
	</tr>
	<tr>
		<td>Additional address:</td>
		<td><?= $user['PERSONAL_NOTES'] ?></td>
	</tr>
	<tr>
		<td>City:</td>
		<td><?= $user['PERSONAL_CITY'] ?></td>
	</tr>
	<tr>
		<td>Zip:</td>
		<td><?= $user['PERSONAL_ZIP'] ?></td>
	</tr>
	<tr>
		<td>Country:</td>
		<td><?= $country ? $country['COUNTRY_NAME'] : '' ?></td>
	</tr>
	<tr>
		<td>Company:</td>
		<td><?= $user['WORK_COMPANY'] ?></td>
	</tr>
	<tr>
		<td>VAT Reg.No:</td>
		<td><?= $user['WORK_NOTES'] ?></td>
	</tr>
	</tbody>
</table>
<?php return ob_get_clean();
