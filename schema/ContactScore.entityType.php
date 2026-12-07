<?php
use CRM_Scoretracker_ExtensionUtil as E;

return [
  'name' => 'ContactScore',
  'table' => 'civicrm_contact_score',
  'class' => 'CRM_Scoretracker_DAO_ContactScore',
  'getInfo' => fn() => [
    'title' => E::ts('Contact Score'),
    'title_plural' => E::ts('Contact Scores'),
    'description' => E::ts('Calculated model scores for contacts'),
    'log' => TRUE,
  ],

  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique ContactScore ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'contact_id' => [
      'title' => E::ts('Contact ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'EntityRef',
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
    'created_date' => [
      'title' => E::ts('Created Date'),
      'sql_type' => 'timestamp',
      'input_type' => NULL,
      'required' => TRUE,
      'readonly' => TRUE,
      'default' => 'CURRENT_TIMESTAMP',
    ],
    'modified_date' => [
      'title' => E::ts('Modified Date'),
      'sql_type' => 'timestamp',
      'input_type' => NULL,
      'readonly' => TRUE,
      'default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
    ],
  ],
  'getIndices' => fn() => [
    'index_unique_contact_id_scoring_model_id' => [
      'fields' => [
        'contact_id' => TRUE,
        'scoring_model_id' => TRUE,
      ],
      'unique' => TRUE,
    ],
  ],
  'getPaths' => fn() => [],
];
