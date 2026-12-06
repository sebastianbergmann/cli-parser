<?php return array(
    'root' => array(
        'name' => '__root__',
        'pretty_version' => '4.2.x-dev',
        'version' => '4.2.9999999.9999999-dev',
        'reference' => '9605ee31dc1bab7eb50ff7b5faee7e9f59e9bbab',
        'type' => 'library',
        'install_path' => __DIR__ . '/../../',
        'aliases' => array(),
        'dev' => true,
    ),
    'versions' => array(
        '__root__' => array(
            'pretty_version' => '4.2.x-dev',
            'version' => '4.2.9999999.9999999-dev',
            'reference' => '9605ee31dc1bab7eb50ff7b5faee7e9f59e9bbab',
            'type' => 'library',
            'install_path' => __DIR__ . '/../../',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
        'friendsofphp/php-cs-fixer' => array(
            'dev_requirement' => true,
            'replaced' => array(
                0 => 'v3.95.33',
            ),
        ),
        'php-cs-fixer/shim' => array(
            'pretty_version' => 'v3.95.33',
            'version' => '3.95.33.0',
            'reference' => '2fce86b6a95bfb2c42f2a8d923da37007f5b0d5e',
            'type' => 'application',
            'install_path' => __DIR__ . '/../php-cs-fixer/shim',
            'aliases' => array(),
            'dev_requirement' => true,
        ),
    ),
);
