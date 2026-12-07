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

/**
 * Implements hook_civicrm_permission().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_permission
 */
function scoretracker_civicrm_permission(array &$permissions): void {
  $permissions['access contact scores'] = [
    'label' => E::ts('Access Contact Scores'),
    'description' => E::ts('View contact scores and their history'),
  ];
}

/**
 * Implements hook_civicrm_merge().
 *
 * The kept contact's current scores win. Before core moves the other
 * contact's scores, delete those for models the kept contact already has a
 * score for, as they would violate the unique index on
 * (contact_id, scoring_model_id) and abort the merge.
 */
function scoretracker_civicrm_merge($type, &$data, $mainId = NULL, $otherId = NULL, $tables = NULL): void {
  if ($type !== 'sqls') {
    return;
  }
  $data = array_values($data);
  foreach ($data as $offset => $sql) {
    if (str_starts_with($sql, 'UPDATE civicrm_contact_score ')) {
      $delete = sprintf(
        'DELETE other FROM civicrm_contact_score other
        INNER JOIN civicrm_contact_score main
          ON main.scoring_model_id = other.scoring_model_id AND main.contact_id = %d
        WHERE other.contact_id = %d',
        $mainId,
        $otherId
      );
      array_splice($data, $offset, 0, [$delete]);
      return;
    }
  }
}
