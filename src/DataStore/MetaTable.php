<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Woocommerce\DataStore;

final class MetaTable
{
    /** @var string */
    private $prefix;
    /** @var string */
    private $metaType;
    /** @var string */
    private $objectIdFieldForMeta;

    public function __construct(string $prefix, string $metaType, string $objectIdFieldForMeta = '')
    {
        $this->prefix = $prefix;
        $this->metaType = $metaType;
        $this->objectIdFieldForMeta = $objectIdFieldForMeta;
    }

    /**
     * @return array{table:string,object_id_field:string,meta_id_field:string}
     */
    public function info(): array
    {
        $metaIdField = 'meta_id';
        $table = $this->prefix;
        $objectIdField = $this->metaType . '_id';

        if (!in_array($this->metaType, array('post', 'user', 'comment', 'term'), true)) {
            $table .= 'woocommerce_';
        }

        $table .= $this->metaType . 'meta';

        if ($this->metaType === 'user') {
            $metaIdField = 'umeta_id';
        }

        if ($this->objectIdFieldForMeta !== '') {
            $objectIdField = $this->objectIdFieldForMeta;
        }

        return array(
            'table' => $table,
            'object_id_field' => $objectIdField,
            'meta_id_field' => $metaIdField,
        );
    }
}
