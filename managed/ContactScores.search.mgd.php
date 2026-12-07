<?php

use CRM_Scoretracker_ExtensionUtil as E;

return [
  [
    'name' => 'SavedSearch_Contact_Scores',
    'entity' => 'SavedSearch',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Contact_Scores',
        'label' => E::ts('Contact Scores'),
        'api_entity' => 'Contact',
        'api_params' => [
          'version' => 4,
          'select' => [
            'id',
            'Contact_ContactScore_contact_id_01.scoring_model_id:label',
            'Contact_ContactScore_contact_id_01.model_score',
            'Contact_ContactScore_contact_id_01.model_rank',
            'Contact_ContactScore_contact_id_01.scored_at',
            'Contact_ContactScore_contact_id_01.confidence_interval_lower',
            'Contact_ContactScore_contact_id_01.confidence_interval_upper',
          ],
          'orderBy' => [],
          'where' => [],
          'groupBy' => [],
          'join' => [
            [
              'ContactScore AS Contact_ContactScore_contact_id_01',
              'INNER',
              [
                'id',
                '=',
                'Contact_ContactScore_contact_id_01.contact_id',
              ],
            ],
          ],
          'having' => [],
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'SavedSearch_Contact_Scores_SearchDisplay_Contact_Scores_Table',
    'entity' => 'SearchDisplay',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Contact_Scores_Table',
        'label' => E::ts('Contact Scores Table'),
        'saved_search_id.name' => 'Contact_Scores',
        'type' => 'table',
        'settings' => [
          'description' => NULL,
          'sort' => [
            [
              'Contact_ContactScore_contact_id_01.scoring_model_id:label',
              'ASC',
            ],
          ],
          'limit' => 50,
          'pager' => FALSE,
          'placeholder' => 5,
          'columns' => [
            [
              'type' => 'field',
              'key' => 'Contact_ContactScore_contact_id_01.scoring_model_id:label',
              'dataType' => 'Integer',
              'label' => E::ts('Scoring Model'),
              'sortable' => TRUE,
              'rewrite' => '',
            ],
            [
              'type' => 'field',
              'key' => 'Contact_ContactScore_contact_id_01.model_score',
              'dataType' => 'Money',
              'label' => E::ts('Score'),
              'sortable' => TRUE,
              'rewrite' => "{if \$Contact_ContactScore_contact_id_01.model_score === null}Unknown{else}{\$Contact_ContactScore_contact_id_01.model_score|round:2|string_format:'%.2f'}{/if}",
            ],
            [
              'type' => 'field',
              'key' => 'Contact_ContactScore_contact_id_01.confidence_interval_lower',
              'dataType' => 'Money',
              'label' => E::ts('Confidence Interval (CI)'),
              'sortable' => TRUE,
              'rewrite' => "{if \$Contact_ContactScore_contact_id_01.confidence_interval_lower === null}Unknown{else}{\$Contact_ContactScore_contact_id_01.confidence_interval_lower|round:2|string_format:'%.2f'}-{\$Contact_ContactScore_contact_id_01.confidence_interval_upper|round:2|string_format:'%.2f'}{/if}",
            ],
            [
              'type' => 'field',
              'key' => 'Contact_ContactScore_contact_id_01.model_rank',
              'dataType' => 'Integer',
              'label' => E::ts('Rank'),
              'sortable' => TRUE,
            ],
            [
              'type' => 'field',
              'key' => 'Contact_ContactScore_contact_id_01.scored_at',
              'dataType' => 'Timestamp',
              'label' => E::ts('Scored at'),
              'sortable' => TRUE,
            ],
            [
              'type' => 'html',
              'key' => 'Contact_ContactScore_contact_id_01.confidence_interval_upper',
              'dataType' => 'Money',
              'label' => E::ts('Model Description'),
              'sortable' => TRUE,
              'rewrite' => '[Contact_ContactScore_contact_id_01.scoring_model_id:description]',
            ],
          ],
          'actions' => FALSE,
          'classes' => [
            'table',
            'table-striped',
            'crm-sticky-header',
          ],
        ],
      ],
      'match' => [
        'saved_search_id',
        'name',
      ],
    ],
  ],
];
