<?php

require_once join(DIRECTORY_SEPARATOR, [__DIR__, '..', '..', '..', 'vendor', 'autoload.php']);

use VBCompetitions\CompetitionsAPI\App;

$config = [
  'url_base_path' => '/example/my-app/my-pages',
  'url_logout_path' => '/example/my-app/my-pages',
  'vbc_dir' => join(DIRECTORY_SEPARATOR, [__DIR__, '..', '..', 'data']),
];

$app = new App($config);

$app->logout();
