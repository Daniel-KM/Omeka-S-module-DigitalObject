<?php declare(strict_types=1);

namespace DigitalObject\DataType;

use DigitalObject\Entity\DigitalObject as DigitalObjectEntity;
use Laminas\View\Renderer\PhpRenderer;
use Omeka\DataType\Resource\AbstractResource;

class DigitalObject extends AbstractResource
{
    public function getName()
    {
        return 'resource:digitalobject';
    }

    /**
     * Group the data type with the core resources when the core merges the
     * option groups, else in its own group, because the core replaced its
     * group "Resource" by the one of the modules.
     */
    public function getOptgroupLabel()
    {
        return method_exists(\Omeka\View\Helper\DataType::class, 'mergeOptgroups')
            ? 'Resource' // @translate
            : 'Digital objects'; // @translate
    }

    public function getLabel()
    {
        return 'Digital object'; // @translate
    }

    public function form(PhpRenderer $view)
    {
        return $view->partial('common/data-type/resource', [
            'dataType' => $this->getName(),
            'resource' => $view->resource,
        ]);
    }

    public function getValidValueResources()
    {
        return [DigitalObjectEntity::class];
    }
}
