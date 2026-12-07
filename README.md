# scoretracker

Track model scores in CiviCRM.

This is an [extension for CiviCRM](https://docs.civicrm.org/sysadmin/en/latest/customize/extensions/), licensed
under [AGPL-3.0](LICENSE.txt).

## Requirements

* PHP 8.5+
* CiviCRM 6.21+

## Getting Started

The extension provides two entities:

- `ContactScore`: Store current scores and their corresponding rank and CI for
contacts and definable models
- `ContactScoreHistory`: Provide a history of contact scores.

Models are options of the option group `scoring_model`. Scores can be managed
through API4.

The contact summary has a "Scoring" tab with the current scores and the score
history. Reading scores and seeing the tab requires the permission
`access contact scores`. Writing scores through API4 requires
`administer CiviCRM`. Updates and deletes also require `access contact scores`.

When contacts are merged, the kept contact's current scores win over the other
contact's scores for the same model.

## Known Issues

`ContactScoreHistory` is currently not maintained by the extension.

## Development

Run the tests in a buildkit/civibuild environment:

```bash
CIVICRM_UF=UnitTests phpunit9
```
