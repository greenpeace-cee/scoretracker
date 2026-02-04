<?php

require_once 'scoretracker.civix.php';

use CRM_Scoretracker_ExtensionUtil as E;

/**
 * Implements hook_civicrm_config().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_config/
 */
function scoretracker_civicrm_config(&$config): void {
  _scoretracker_civix_civicrm_config($config);
}

/**
 * Implements hook_civicrm_install().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_install
 */
function scoretracker_civicrm_install(): void {
  _scoretracker_civix_civicrm_install();
}

/**
 * Implements hook_civicrm_enable().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_enable
 */
function scoretracker_civicrm_enable(): void {
  _scoretracker_civix_civicrm_enable();
}
