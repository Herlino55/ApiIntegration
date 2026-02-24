<?php
/**
 * Module Registration
 */
use Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(
    ComponentRegistrar::MODULE,
    'Learning_ApiIntegration',
    __DIR__
);

// ```

// **Explication :**
// - Ce fichier enregistre le module auprès de Magento
// - `Learning_ApiIntegration` est le nom complet du module (Vendor_ModuleName)

// ---