<?php
use Contao\ArrayUtil;
use Contao\System;
use Symfony\Component\HttpFoundation\Request;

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


/**
 * Style sheet
 */
if (System::getContainer()->get('contao.routing.scope_matcher')
	->isBackendRequest(System::getContainer()->get('request_stack')->getCurrentRequest() ?? Request::create(''))
)  
{
	$GLOBALS['TL_CSS'][] = 'bundles/jonnyspmap/map.css|static';

}
