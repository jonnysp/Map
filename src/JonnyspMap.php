<?php

namespace Jonnysp\Map;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class JonnyspMap extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
