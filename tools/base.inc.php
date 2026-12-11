<?php
  // Loads all base requirements
  // Should be included in all scripts
  require_once __DIR__ . '/../vendor/autoload.php';
  require_once __DIR__ . '/autoload.php';

  use Keyman\Site\Common\KeymanSentry;
  use Keyman\Site\Common\SiteEnvironment;

  KeymanSentry::Init(SiteEnvironment::$SENTRY_DSN_API_KEYMAN_COM);
