<?php
use Contao\ArrayUtil;

use Jonnysp\Map\Model\MapModel;
use Jonnysp\Map\Model\MapPointsModel;

use Jonnysp\Map\Widget\PositionSelectorField;

$GLOBALS['TL_MODELS']['tl_map'] = MapModel::class;
$GLOBALS['TL_MODELS']['tl_map_points'] = MapPointsModel::class;

$GLOBALS['BE_MOD']['map']['map' ] = array
(
	'tables' => array('tl_map', 'tl_map_points')
);


$GLOBALS['BE_FFL']['positionselectorfield'] = PositionSelectorField::class;
