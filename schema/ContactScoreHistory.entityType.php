<?php
use CRM_Scoretracker_ExtensionUtil as E;

return [
  'name' => 'ContactScoreHistory',
  'table' => 'civicrm_contact_score_history',
  'class' => 'CRM_Scoretracker_DAO_ContactScoreHistory',
  'getInfo' => fn() => [
    'title' => E::ts('Contact Score History'),
    'title_plural' => E::ts('Contact Score Histories'),
    'description' => E::ts('History of Contact Scores'),
    'log' => FALSE,
  ],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique ContactScoreHistory ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'contact_id' => [
      'title' => E::ts('Contact ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'EntityRef',
      'required' => TRUE,
      'description' => E::ts('FK to Contact'),
      'entity_reference' => [
        'entity' => 'Contact',
        'key' => 'id',
        'on_delete' => 'CASCADE',
      ],
    ],
    'scoring_model_id' => [
      'title' => E::ts('Scoring Model'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Select',
      'required' => TRUE,
      'description' => E::ts('ID of scoring model'),
      'pseudoconstant' => [
        'option_group_name' => 'scoring_model',
      ],
    ],
    'scored_at' => [
      'title' => E::ts('Scored at'),
      'sql_type' => 'datetime',
      'required' => TRUE,
      'input_type' => 'Select Date',
      'description' => E::ts('Score calculated at'),
    ],
    'model_score' => [
      'title' => E::ts('Model Score'),
      'sql_type' => 'decimal(7,6)',
      'input_type' => 'Number',
      'description' => E::ts('Model Score'),
    ],
    'model_rank' => [
      'title' => E::ts('Model Rank'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'description' => E::ts('Model Rank'),
    ],
    'confidence_interval_lower' => [
      'title' => E::ts('Confidence Interval Lower'),
      'sql_type' => 'decimal(7,6)',
      'input_type' => 'Number',
      'description' => E::ts('Lower end of the confidence interval for the calculated score'),
    ],
    'confidence_interval_upper' => [
      'title' => E::ts('Confidence Interval Upper'),
      'sql_type' => 'decimal(7,6)',
      'input_type' => 'Number',
      'description' => E::ts('Upper end of the confidence interval for the calculated score'),
    ],
  ],
  'getIndices' => fn() => [],
  'getPaths' => fn() => [],
];
