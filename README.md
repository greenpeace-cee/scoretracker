# scoretracker

Track model scores in CiviCRM.

This is an [extension for CiviCRM](https://docs.civicrm.org/sysadmin/en/latest/customize/extensions/), licensed
under [AGPL-3.0](LICENSE.txt).

## Getting Started

The extension provides two entities:

- `ContactScore`: Store current scores and their corresponding rank and CI for
contacts and definable models
- `ContactScoreHistory`: Provide a history of contact scores.

## Known Issues

`ContactScoreHistory` is currently not maintained by the extension.
