<?php

use CRM_Scoretracker_ExtensionUtil as E;

return [
  [
    'name' => 'SavedSearch_Contact_Score_Histories',
    'entity' => 'SavedSearch',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Contact_Score_Histories',
        'label' => E::ts('Contact Score Histories'),
        'api_entity' => 'Contact',
        'api_params' => [
          'version' => 4,
          'select' => [
            'id',
            'Contact_ContactScoreHistory_contact_id_01.scoring_model_id:label',
            'Contact_ContactScoreHistory_contact_id_01.model_score',
            'Contact_ContactScoreHistory_contact_id_01.model_rank',
            'Contact_ContactScoreHistory_contact_id_01.confidence_interval_lower',
            'Contact_ContactScoreHistory_contact_id_01.confidence_interval_upper',
            'Contact_ContactScoreHistory_contact_id_01.scored_at',
          ],
          'orderBy' => [],
          'where' => [],
          'groupBy' => [],
          'join' => [
            [
              'ContactScoreHistory AS Contact_ContactScoreHistory_contact_id_01',
              'INNER',
              [
                'id',
                '=',
                'Contact_ContactScoreHistory_contact_id_01.contact_id',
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
    'name' => 'SavedSearch_Contact_Score_Histories_SearchDisplay_Contact_Score_Histories_Table',
    'entity' => 'SearchDisplay',
    'cleanup' => 'never',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Contact_Score_Histories_Table',
        'label' => E::ts('Contact Score Histories Table'),
        'saved_search_id.name' => 'Contact_Score_Histories',
        'type' => 'table',
        'settings' => [
          'description' => NULL,
          'sort' => [
            [
              'Contact_ContactScoreHistory_contact_id_01.scored_at',
              'DESC',
            ],
            [
              'Contact_ContactScoreHistory_contact_id_01.scoring_model_id:label',
              'ASC',
            ],
          ],
          'limit' => 50,
          'pager' => [],
          'placeholder' => 10,
          'columns' => [
            [
              'type' => 'field',
              'key' => 'Contact_ContactScoreHistory_contact_id_01.scoring_model_id:label',
              'dataType' => 'Integer',
              'label' => E::ts('Scoring Model'),
              'sortable' => TRUE,
            ],
            [
              'type' => 'field',
              'key' => 'Contact_ContactScoreHistory_contact_id_01.model_score',
              'dataType' => 'Money',
              'label' => E::ts('Score'),
              'sortable' => TRUE,
              'rewrite' => "{if \$Contact_ContactScoreHistory_contact_id_01.model_score === null}Unknown{else}{\$Contact_ContactScoreHistory_contact_id_01.model_score|round:2|string_format:'%.2f'}{/if}",
            ],
            [
              'type' => 'field',
              'key' => 'Contact_ContactScoreHistory_contact_id_01.confidence_interval_lower',
              'dataType' => 'Money',
              'label' => E::ts('Confidence Interval (CI)'),
              'sortable' => TRUE,
              'rewrite' => "{if \$Contact_ContactScoreHistory_contact_id_01.confidence_interval_lower === null}Unknown{else}{\$Contact_ContactScoreHistory_contact_id_01.confidence_interval_lower|round:2|string_format:'%.2f'}-{\$Contact_ContactScoreHistory_contact_id_01.confidence_interval_upper|round:2|string_format:'%.2f'}{/if}",
            ],
            [
              'type' => 'field',
              'key' => 'Contact_ContactScoreHistory_contact_id_01.model_rank',
              'dataType' => 'Integer',
              'label' => E::ts('Rank'),
              'sortable' => TRUE,
            ],
            [
              'type' => 'field',
              'key' => 'Contact_ContactScoreHistory_contact_id_01.scored_at',
              'dataType' => 'Timestamp',
              'label' => E::ts('Scored at'),
              'sortable' => TRUE,
            ],
          ],
          'actions' => FALSE,
          'classes' => [
            'table-striped',
            'table',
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
