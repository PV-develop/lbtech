<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Sale\PriceMaths;

/**
 *
 * This file modifies result for every request (including AJAX).
 * Use it to edit output result for "{{ mustache }}" templates.
 *
 * @var array $result
 */

$this->arParams['BRAND_PROPERTY'] ??= '';

$mobileColumns = $this->arParams['COLUMNS_LIST_MOBILE'] ?? $this->arParams['COLUMNS_LIST'];
$mobileColumns = array_fill_keys($mobileColumns, true);

$result['BASKET_ITEM_RENDER_DATA'] = array();
$customRows = array();
if ($this->basketItems && Loader::includeModule('iblock'))
{
	$offersId = lbtechIblockId('catalog_offers');
	$productIds = array_unique(array_map(static fn($item) => (int)$item['PRODUCT_ID'], $this->basketItems));
	$offers = array();
	$seriesIds = array();
	$elements = CIBlockElement::GetList(
		array('ID' => 'ASC'),
		array('ID' => $productIds, 'IBLOCK_ID' => $offersId),
		false,
		false,
		array('ID', 'NAME', 'DETAIL_PAGE_URL')
	);
	while ($element = $elements->Fetch())
	{
		$element['PROPERTIES'] = array();
		$offers[(int)$element['ID']] = $element;
	}
	if ($offers)
	{
		CIBlockElement::GetPropertyValuesArray($offers, $offersId, array('ID' => array_keys($offers)));
	}
	foreach ($offers as $offer)
	{
		$seriesId = (int)($offer['PROPERTIES']['CML2_LINK']['VALUE'] ?? 0);
		if ($seriesId > 0)
		{
			$seriesIds[] = $seriesId;
		}
	}
	$kits = array();
	$kitsId = lbtechIblockId('catalog_kits');
	if ($kitsId > 0)
	{
		$kitElements = CIBlockElement::GetList(array('ID' => 'ASC'), array('ID' => $productIds, 'IBLOCK_ID' => $kitsId), false, false, array('ID', 'NAME'));
		while ($kit = $kitElements->Fetch())
		{
			$kit['PROPERTIES'] = array();
			$kits[(int)$kit['ID']] = $kit;
		}
		if ($kits)
		{
			CIBlockElement::GetPropertyValuesArray($kits, $kitsId, array('ID' => array_keys($kits)));
		}
		foreach ($kits as $kit)
		{
			$seriesId = (int)($kit['PROPERTIES']['SERIES']['VALUE'] ?? 0);
			if ($seriesId > 0)
			{
				$seriesIds[] = $seriesId;
			}
		}
	}
	$seriesNames = array();
	$seriesUrls = array();
	if ($seriesIds)
	{
		$series = CIBlockElement::GetList(array(), array('ID' => array_unique($seriesIds)), false, false, array('ID', 'IBLOCK_ID', 'IBLOCK_SECTION_ID', 'NAME', 'CODE'));
		while ($seriesElement = $series->Fetch())
		{
			$seriesId = (int)$seriesElement['ID'];
			$seriesNames[$seriesId] = $seriesElement['NAME'];
			$sectionCodes = array();
			$sectionChain = CIBlockSection::GetNavChain($seriesElement['IBLOCK_ID'], $seriesElement['IBLOCK_SECTION_ID']);
			while ($section = $sectionChain->Fetch())
			{
				$sectionCodes[] = $section['CODE'];
			}
			$sectionCodes[] = $seriesElement['CODE'];
			$seriesUrls[$seriesId] = '/catalog/' . implode('/', $sectionCodes) . '/';
		}
	}
	foreach ($this->basketItems as $item)
	{
		$offer = $offers[(int)$item['PRODUCT_ID']] ?? null;
		if (!$offer)
		{
			continue;
		}
		$properties = $offer['PROPERTIES'];
		$seriesId = (int)($properties['CML2_LINK']['VALUE'] ?? 0);
		$customRows[$item['PRODUCT_ID']] = array(
			'NAME' => $offer['NAME'],
			'~NAME' => $offer['NAME'],
			'DETAIL_PAGE_URL' => $seriesUrls[$seriesId] ?? $item['DETAIL_PAGE_URL'],
			'SERIES_NAME' => $seriesNames[$seriesId] ?? '',
			'THORLABS' => $properties['THORLABS']['VALUE'] ?? '—',
			'PARAMETERS' => implode(' · ', array_filter(array(
				$properties['SEAT']['VALUE'] ?? '',
				$properties['STANDARD']['VALUE'] ?? '',
			))),
		);
	}
	foreach ($this->basketItems as $item)
	{
		$kit = $kits[(int)$item['PRODUCT_ID']] ?? null;
		if (!$kit)
		{
			continue;
		}
		$properties = $kit['PROPERTIES'];
		$seriesId = (int)($properties['SERIES']['VALUE'] ?? 0);
		$names = $properties['COMPONENT_NAME']['VALUE'] ?? array();
		$meta = $properties['COMPONENT_META']['VALUE'] ?? array();
		$quantities = $properties['COMPONENT_QUANTITY']['VALUE'] ?? array();
		$selected = '';
		foreach ($item['PROPS'] ?? array() as $property)
		{
			if (($property['CODE'] ?? '') === 'LBTEX_COMPONENTS')
			{
				$selected = $property['~VALUE'] ?? $property['VALUE'] ?? '';
			}
		}
		$selectedNames = $selected !== '' ? array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $selected)))) : $names;
		$kitComponents = array();
		foreach ($selectedNames as $componentIndex => $name)
		{
			$index = array_search($name, $names, true);
			$metaText = $index === false ? '' : ($meta[$index] ?? '');
			$metaParts = array_map('trim', explode(' · ', $metaText));
			$kitComponents[] = array(
				'INDEX' => $componentIndex,
				'NAME' => $name,
				'ARTICLE' => array_shift($metaParts) ?? '',
				'PARAMS' => implode(' · ', $metaParts),
				'QUANTITY' => $index === false ? '' : ($quantities[$index] ?? ''),
				'IMAGE' => mb_stripos($name, 'Линза') !== false
					? SITE_TEMPLATE_PATH . '/images/catalog-optical-components.jpg'
					: SITE_TEMPLATE_PATH . '/images/catalog-optomechanics.jpg',
			);
		}
		$customRows[$item['PRODUCT_ID']] = array(
			'NAME' => $kit['NAME'],
			'~NAME' => $kit['NAME'],
			'DETAIL_PAGE_URL' => $seriesUrls[$seriesId] ?? $item['DETAIL_PAGE_URL'],
			'SERIES_NAME' => $seriesNames[$seriesId] ?? '',
			'THORLABS' => '—',
			'PARAMETERS' => 'Комплект',
			'IS_KIT' => true,
			'KIT_COMPONENTS' => $kitComponents,
			'KIT_SUMMARY' => implode(' · ', $selectedNames),
		);
	}
}

foreach ($this->basketItems as $row)
{
	$row = array_merge($row, $customRows[$row['PRODUCT_ID']] ?? array());
	$customText = '';
		foreach ($row['PROPS'] ?? array() as $property)
		{
			if (($property['CODE'] ?? '') === 'LBTEX_CUSTOM_TEXT')
			{
				$customText = (string)($property['~VALUE'] ?? $property['VALUE'] ?? '');
				break;
			}
		}
		$rowData = array(
		'ID' => $row['ID'],
		'PRODUCT_ID' => $row['PRODUCT_ID'],
		'NAME' => $row['~NAME'] ?? $row['NAME'],
		'QUANTITY' => $row['QUANTITY'],
		'PROPS' => $row['PROPS'],
		'PROPS_ALL' => $row['PROPS_ALL'],
		'HASH' => $row['HASH'],
		'SORT' => $row['SORT'],
		'DETAIL_PAGE_URL' => $row['DETAIL_PAGE_URL'],
		'CURRENCY' => $row['CURRENCY'],
		'DISCOUNT_PRICE_PERCENT' => $row['DISCOUNT_PRICE_PERCENT'],
		'DISCOUNT_PRICE_PERCENT_FORMATED' => $row['DISCOUNT_PRICE_PERCENT_FORMATED'],
		'SHOW_DISCOUNT_PRICE' => (float)$row['DISCOUNT_PRICE'] > 0,
		'PRICE' => $row['PRICE'],
		'PRICE_FORMATED' => $row['PRICE_FORMATED'],
		'FULL_PRICE' => $row['FULL_PRICE'],
		'FULL_PRICE_FORMATED' => $row['FULL_PRICE_FORMATED'],
		'DISCOUNT_PRICE' => $row['DISCOUNT_PRICE'],
		'DISCOUNT_PRICE_FORMATED' => $row['DISCOUNT_PRICE_FORMATED'],
		'SUM_PRICE' => $row['SUM_VALUE'],
		'SUM_PRICE_FORMATED' => $row['SUM'],
		'SUM_FULL_PRICE' => $row['SUM_FULL_PRICE'],
		'SUM_FULL_PRICE_FORMATED' => $row['SUM_FULL_PRICE_FORMATED'],
		'SUM_DISCOUNT_PRICE' => $row['SUM_DISCOUNT_PRICE'],
		'SUM_DISCOUNT_PRICE_FORMATED' => $row['SUM_DISCOUNT_PRICE_FORMATED'],
		'MEASURE_RATIO' => $row['MEASURE_RATIO'] ?? 1,
		'MEASURE_TEXT' => $row['MEASURE_TEXT'],
		'AVAILABLE_QUANTITY' => $row['AVAILABLE_QUANTITY'] ?? '0',
		'CHECK_MAX_QUANTITY' => $row['CHECK_MAX_QUANTITY'] ?? 'N',
		'MODULE' => $row['MODULE'],
		'PRODUCT_PROVIDER_CLASS' => $row['PRODUCT_PROVIDER_CLASS'],
		'NOT_AVAILABLE' => isset($row['NOT_AVAILABLE']) && $row['NOT_AVAILABLE'] === true,
		'DELAYED' => $row['DELAY'] === 'Y',
		'SKU_BLOCK_LIST' => array(),
		'COLUMN_LIST' => array(),
		'SHOW_LABEL' => false,
		'LABEL_VALUES' => array(),
		'BRAND' => $row[$this->arParams['BRAND_PROPERTY'] . '_VALUE'] ?? '',
		'SERIES_NAME' => $row['SERIES_NAME'] ?? '',
		'THORLABS' => $row['THORLABS'] ?? '—',
		'PARAMETERS' => $customText !== '' ? $customText : ($row['PARAMETERS'] ?? ''),
		'IS_KIT' => !empty($row['IS_KIT']),
		'IS_CUSTOM' => $customText !== '',
		'KIT_COMPONENTS' => $row['KIT_COMPONENTS'] ?? array(),
		'KIT_COUNT' => count($row['KIT_COMPONENTS'] ?? array()),
	);

	// show price including ratio
	if ($rowData['MEASURE_RATIO'] != 1)
	{
		$price = PriceMaths::roundByFormatCurrency($rowData['PRICE'] * $rowData['MEASURE_RATIO'], $row['CURRENCY']);
		if ($price != $rowData['PRICE'])
		{
			$rowData['PRICE'] = $price;
			$rowData['PRICE_FORMATED'] = CCurrencyLang::CurrencyFormat($price, $rowData['CURRENCY'], true);
		}

		$fullPrice = PriceMaths::roundByFormatCurrency($rowData['FULL_PRICE'] * $rowData['MEASURE_RATIO'], $row['CURRENCY']);
		if ($fullPrice != $rowData['FULL_PRICE'])
		{
			$rowData['FULL_PRICE'] = $fullPrice;
			$rowData['FULL_PRICE_FORMATED'] = CCurrencyLang::CurrencyFormat($fullPrice, $rowData['CURRENCY'], true);
		}

		$discountPrice = PriceMaths::roundByFormatCurrency($rowData['DISCOUNT_PRICE'] * $rowData['MEASURE_RATIO'], $row['CURRENCY']);
		if ($discountPrice != $rowData['DISCOUNT_PRICE'])
		{
			$rowData['DISCOUNT_PRICE'] = $discountPrice;
			$rowData['DISCOUNT_PRICE_FORMATED'] = CCurrencyLang::CurrencyFormat($discountPrice, $rowData['CURRENCY'], true);
		}
	}

	$rowData['SHOW_PRICE_FOR'] = (float)$rowData['QUANTITY'] !== (float)$rowData['MEASURE_RATIO'];

	$hideDetailPicture = false;

	if (!empty($row['PREVIEW_PICTURE_SRC']))
	{
		$rowData['IMAGE_URL'] = $row['PREVIEW_PICTURE_SRC'];
	}
	elseif (!empty($row['DETAIL_PICTURE_SRC']))
	{
		$hideDetailPicture = true;
		$rowData['IMAGE_URL'] = $row['DETAIL_PICTURE_SRC'];
	}

	if (!empty($row['SKU_DATA']))
	{
		$propMap = array();

		foreach($row['PROPS'] as $prop)
		{
			$propMap[$prop['CODE']] = !empty($prop['~VALUE']) ? $prop['~VALUE'] : $prop['VALUE'];
			if ($propMap[$prop['CODE']] == '')
			{
				$propMap[$prop['CODE']] = '-';
			}
		}

		$notSelectable = true;

		foreach ($row['SKU_DATA'] as $skuBlock)
		{
			$skuBlockData = array(
				'ID' => $skuBlock['ID'],
				'CODE' => $skuBlock['CODE'],
				'NAME' => $skuBlock['NAME']
			);

			$isSkuSelected = false;
			$isImageProperty = false;

			if (count($skuBlock['VALUES']) > 1)
			{
				$notSelectable = false;
			}

			foreach ($skuBlock['VALUES'] as $skuItem)
			{
				if ($skuBlock['TYPE'] === 'S' && $skuBlock['USER_TYPE'] === 'directory')
				{
					$valueId = $skuItem['XML_ID'];
				}
				elseif ($skuBlock['TYPE'] === 'E')
				{
					$valueId = $skuItem['ID'];
				}
				else
				{
					$valueId = $skuItem['NAME'];
				}

				$skuValue = array(
					'ID' => $skuItem['ID'],
					'NAME' => $skuItem['NAME'],
					'SORT' => $skuItem['SORT'],
					'PICT' => !empty($skuItem['PICT']) ? $skuItem['PICT']['SRC'] : false,
					'XML_ID' => !empty($skuItem['XML_ID']) ? $skuItem['XML_ID'] : false,
					'VALUE_ID' => $valueId,
					'PROP_ID' => $skuBlock['ID'],
					'PROP_CODE' => $skuBlock['CODE']
				);

				if (
					!empty($propMap[$skuBlockData['CODE']])
					&& ($propMap[$skuBlockData['CODE']] == $skuItem['NAME'] || $propMap[$skuBlockData['CODE']] == $skuItem['XML_ID'])
				)
				{
					$skuValue['SELECTED'] = true;
					$isSkuSelected = true;
				}

				$skuBlockData['SKU_VALUES_LIST'][] = $skuValue;
				$isImageProperty = $isImageProperty || !empty($skuItem['PICT']);
			}

			if (!$isSkuSelected && !empty($skuBlockData['SKU_VALUES_LIST'][0]))
			{
				$skuBlockData['SKU_VALUES_LIST'][0]['SELECTED'] = true;
			}

			$skuBlockData['IS_IMAGE'] = $isImageProperty;

			$rowData['SKU_BLOCK_LIST'][] = $skuBlockData;
		}
	}

	if ($row['NOT_AVAILABLE'])
	{
		foreach ($rowData['SKU_BLOCK_LIST'] as $blockKey => $skuBlock)
		{
			if (!empty($skuBlock['SKU_VALUES_LIST']))
			{
				if ($notSelectable)
				{
					foreach ($skuBlock['SKU_VALUES_LIST'] as $valueKey => $skuValue)
					{
						$rowData['SKU_BLOCK_LIST'][$blockKey]['SKU_VALUES_LIST'][0]['NOT_AVAILABLE_OFFER'] = true;
					}
				}
				elseif (!isset($rowData['SKU_BLOCK_LIST'][$blockKey + 1]))
				{
					foreach ($skuBlock['SKU_VALUES_LIST'] as $valueKey => $skuValue)
					{
						if ($skuValue['SELECTED'])
						{
							$rowData['SKU_BLOCK_LIST'][$blockKey]['SKU_VALUES_LIST'][$valueKey]['NOT_AVAILABLE_OFFER'] = true;
						}
					}
				}
			}
		}
	}

	if (!empty($result['GRID']['HEADERS']) && is_array($result['GRID']['HEADERS']))
	{
		$skipHeaders = [
			'NAME' => true,
			'QUANTITY' => true,
			'PRICE' => true,
			'PREVIEW_PICTURE' => true,
			'SUM' => true,
			'PROPS' => true,
			'DELETE' => true,
			'DELAY' => true,
		];

		foreach ($result['GRID']['HEADERS'] as &$value)
		{
			if (
				empty($value['id'])
				|| isset($skipHeaders[$value['id']])
				|| ($hideDetailPicture && $value['id'] === 'DETAIL_PICTURE'))
			{
				continue;
			}

			if ($value['id'] === 'DETAIL_PICTURE')
			{
				$value['name'] = Loc::getMessage('SBB_DETAIL_PICTURE_NAME');

				if (!empty($row['DETAIL_PICTURE_SRC']))
				{
					$rowData['COLUMN_LIST'][] = array(
						'CODE' => $value['id'],
						'NAME' => $value['name'],
						'VALUE' => array(
							array(
								'IMAGE_SRC' => $row['DETAIL_PICTURE_SRC'],
								'IMAGE_SRC_2X' => $row['DETAIL_PICTURE_SRC_2X'],
								'IMAGE_SRC_ORIGINAL' => $row['DETAIL_PICTURE_SRC_ORIGINAL'],
								'INDEX' => 0
							)
						),
						'IS_IMAGE' => true,
						'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
					);
				}
			}
			elseif ($value['id'] === 'PREVIEW_TEXT')
			{
				$value['name'] = Loc::getMessage('SBB_PREVIEW_TEXT_NAME');

				if ($row['PREVIEW_TEXT_TYPE'] === 'text' && !empty($row['PREVIEW_TEXT']))
				{
					$rowData['COLUMN_LIST'][] = array(
						'CODE' => $value['id'],
						'NAME' => $value['name'],
						'VALUE' => $row['PREVIEW_TEXT'],
						'IS_TEXT' => true,
						'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
					);
				}
			}
			elseif ($value['id'] === 'TYPE')
			{
				$value['name'] = Loc::getMessage('SBB_PRICE_TYPE_NAME');

				if (!empty($row['NOTES']))
				{
					$rowData['COLUMN_LIST'][] = array(
						'CODE' => $value['id'],
						'NAME' => $value['name'],
						'VALUE' => $row['~NOTES'] ?? $row['NOTES'],
						'IS_TEXT' => true,
						'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
					);
				}
			}
			elseif ($value['id'] === 'DISCOUNT')
			{
				$value['name'] = Loc::getMessage('SBB_DISCOUNT_NAME');

				if ($row['DISCOUNT_PRICE_PERCENT'] > 0 && !empty($row['DISCOUNT_PRICE_PERCENT_FORMATED']))
				{
					$rowData['COLUMN_LIST'][] = array(
						'CODE' => $value['id'],
						'NAME' => $value['name'],
						'VALUE' => $row['DISCOUNT_PRICE_PERCENT_FORMATED'],
						'IS_TEXT' => true,
						'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
					);
				}
			}
			elseif ($value['id'] === 'WEIGHT')
			{
				$value['name'] = Loc::getMessage('SBB_WEIGHT_NAME');

				if (!empty($row['WEIGHT_FORMATED']))
				{
					$rowData['COLUMN_LIST'][] = array(
						'CODE' => $value['id'],
						'NAME' => $value['name'],
						'VALUE' => $row['WEIGHT_FORMATED'],
						'IS_TEXT' => true,
						'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
					);
				}
			}
			elseif (!empty($row[$value['id'].'_SRC']))
			{
				$i = 0;

				foreach ($row[$value['id'].'_SRC'] as &$image)
				{
					$image['INDEX'] = $i++;
				}

				$rowData['COLUMN_LIST'][] = array(
					'CODE' => $value['id'],
					'NAME' => $value['name'],
					'VALUE' => $row[$value['id'].'_SRC'],
					'IS_IMAGE' => true,
					'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
				);
			}
			elseif (!empty($row[$value['id'].'_DISPLAY']))
			{
				$rowData['COLUMN_LIST'][] = array(
					'CODE' => $value['id'],
					'NAME' => $value['name'],
					'VALUE' => $row[$value['id'].'_DISPLAY'],
					'IS_TEXT' => true,
					'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
				);
			}
			elseif (!empty($row[$value['id'].'_LINK']))
			{
				$linkValues = array();

				foreach ($row[$value['id'].'_LINK'] as $index => $link)
				{
					$linkValues[] = array(
						'LINK' => $link,
						'IS_LAST' => !isset($row[$value['id'].'_LINK'][$index + 1])
					);
				}

				$rowData['COLUMN_LIST'][] = array(
					'CODE' => $value['id'],
					'NAME' => $value['name'],
					'VALUE' => $linkValues,
					'IS_LINK' => true,
					'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
				);
			}
			elseif (!empty($row[$value['id']]))
			{
				$rawValue = $row['~' . $value['id']] ?? $row[$value['id']];
				$isHtml = !empty($row[$value['id'].'_HTML']);

				$rowData['COLUMN_LIST'][] = array(
					'CODE' => $value['id'],
					'NAME' => $value['name'],
					'VALUE' => $rawValue,
					'IS_TEXT' => !$isHtml,
					'IS_HTML' => $isHtml,
					'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
				);
			}
		}

		unset($value);
	}

	if (!empty($row['LABEL_ARRAY_VALUE']))
	{
		$labels = array();

		foreach ($row['LABEL_ARRAY_VALUE'] as $code => $value)
		{
			$labels[] = array(
				'NAME' => $value,
				'HIDE_MOBILE' => !isset($this->arParams['LABEL_PROP_MOBILE'][$code])
			);
		}

		$rowData['SHOW_LABEL'] = true;
		$rowData['LABEL_VALUES'] = $labels;
	}

	$result['BASKET_ITEM_RENDER_DATA'][] = $rowData;
}

$regularItems = array_values(array_filter($result['BASKET_ITEM_RENDER_DATA'], static fn($item) => empty($item['IS_KIT'])));
$kitItems = array_values(array_filter($result['BASKET_ITEM_RENDER_DATA'], static fn($item) => !empty($item['IS_KIT'])));
$totalData = array(
	'DISABLE_CHECKOUT' => (int)$result['ORDERABLE_BASKET_ITEMS_COUNT'] === 0,
	'PRICE' => $result['allSum'],
	'PRICE_FORMATED' => $result['allSum_FORMATED'],
	'PRICE_WITHOUT_DISCOUNT_FORMATED' => $result['PRICE_WITHOUT_DISCOUNT'],
	'CURRENCY' => $result['CURRENCY'],
	'POSITIONS' => count($regularItems),
	'QUANTITY' => array_sum(array_map(static fn($item) => (int)$item['QUANTITY'], $regularItems)),
	'KITS' => array_sum(array_map(static fn($item) => (int)$item['QUANTITY'], $kitItems)),
	'TOTAL_QUANTITY' => array_sum(array_map(static fn($item) => (int)$item['QUANTITY'], $result['BASKET_ITEM_RENDER_DATA'])),
);

if ($result['DISCOUNT_PRICE_ALL'] > 0)
{
	$totalData['DISCOUNT_PRICE_FORMATED'] = $result['DISCOUNT_PRICE_FORMATED'];
}

if ($result['allWeight'] > 0)
{
	$totalData['WEIGHT_FORMATED'] = $result['allWeight_FORMATED'];
}

if ($this->priceVatShowValue === 'Y')
{
	$totalData['SHOW_VAT'] = true;
	$totalData['VAT_SUM_FORMATED'] = $result['allVATSum_FORMATED'];
	$totalData['SUM_WITHOUT_VAT_FORMATED'] = $result['allSum_wVAT_FORMATED'];
}

if ($this->hideCoupon !== 'Y' && !empty($result['COUPON_LIST']))
{
	$totalData['COUPON_LIST'] = $result['COUPON_LIST'];

	foreach ($totalData['COUPON_LIST'] as &$coupon)
	{
		if ($coupon['JS_STATUS'] === 'ENTERED')
		{
			$coupon['CLASS'] = 'danger';
		}
		elseif ($coupon['JS_STATUS'] === 'APPLYED')
		{
			$coupon['CLASS'] = 'muted';
		}
		else
		{
			$coupon['CLASS'] = 'danger';
		}
	}
}

$result['TOTAL_RENDER_DATA'] = $totalData;
