<?php
namespace Jonnysp\Map\Controller\ContentElement;

use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\ContentModel;
use Contao\BackendTemplate;
use Contao\StringUtil;
use Contao\System;
use Contao\FilesModel;
use Contao\File;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

use Jonnysp\Map\Model\MapModel;
use Jonnysp\Map\Model\MapPointsModel;

#[AsContentElement(category: 'map', template: 'ce_mapviewer')]
class MapViewerController extends AbstractContentElementController
{
    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $points = [];

        System::loadLanguageFile('tl_map');
        System::loadLanguageFile('tl_map_points');
        
        $GLOBALS['TL_JAVASCRIPT'][] = 'bundles/jonnyspmap/leaflet.js';
        $GLOBALS['TL_CSS'][] = 'bundles/jonnyspmap/leaflet.css';

        // Prüfen, ob die Karte existiert
        if (null === ($objMap = MapModel::findByPK($model->map))) {
            $template->Points = $points;
            return $template->getResponse();
        }

        $mapPosition = StringUtil::deserialize($objMap->position, true);

        $lat = isset($mapPosition[0]) && '' !== $mapPosition[0] ? $mapPosition[0] : 0;
        $lng = isset($mapPosition[1]) && '' !== $mapPosition[1] ? $mapPosition[1] : 0;
        $zoom = isset($mapPosition[2]) && '' !== $mapPosition[2] ? $mapPosition[2] : 5;

        $Map = [
            "id" => $objMap->id,
            "titleURL" => $objMap->titleURL,
            "copyright" => $objMap->copyright,
            "title" => $objMap->title,
            "description" => $objMap->description,
            "height" => $objMap->height,
            "latitude" => $lat,
            "longitude" => $lng,
            "zoom" => $zoom,
            "autozoom" => (bool) $objMap->autozoom,
            "mousescroll" => (bool) $objMap->mousescroll,
            "minzoom" => $objMap->minzoom,
            "maxzoom" => $objMap->maxzoom
        ];

        $template->Map = $Map;

        $filter = ['column' => ['pid=?', 'published=?'], 'value' => [$objMap->id, 1]];
        $objPoints = MapPointsModel::findAll($filter);

        if (null !== $objPoints) {
            foreach ($objPoints as $key => $value) {
                try {
                    $position = unserialize((string) $value->position, ['allowed_classes' => false]);
                } catch (\Exception $e) {
                    $position = [];
                }

                $imagemodel = isset($value->image) ? FilesModel::findByPk($value->image) : null;
                $imagePath = null;
                $imageSize = null;

                if ($imagemodel !== null) {
                    $imagePath = $imagemodel->path;
                    $objFile = new File($imagemodel->path);
                    $imageSize = $objFile->imageSize;
                }

                $points[$key] = [
                    "title" => $value->title,
                    "image" => $imagePath,
                    "size" => $imageSize,
                    "latitude" => $position[0] ?? 0,
                    "longitude" => $position[1] ?? 0,
                    "zoom" => $position[2] ?? 5,
                    "description" => $value->description,
                    "info" => (bool) $value->info
                ];
            }
        }

        $template->Points = $points;

        return $template->getResponse();
    }
}