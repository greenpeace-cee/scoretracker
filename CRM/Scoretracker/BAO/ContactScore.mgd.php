<?php

use CRM_Scoretracker_ExtensionUtil as E;

return [
  [
    'name' => 'OptionGroup_scoring_model',
    'entity' => 'OptionGroup',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'scoring_model',
        'title' => E::ts('Scoring Model'),
        'description' => E::ts('Scoring Model'),
        'data_type' => 'Integer',
        'is_reserved' => FALSE,
        'is_active' => TRUE,
        'option_value_fields' => [
          'name',
          'label',
          'description',
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
];
