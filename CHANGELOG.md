# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-backend-widget` 4.0, `infrangible/m2-core` 5.0 and `infrangible/m2-foundation` 3.0.
- The ACL resource `Infrangible_TableRate::config_infrangible_tablerate` is removed; the module has no configuration.

### Fixed

- Table rates for all countries were saved with an empty country, so that they never applied in the checkout. This
  also happened to imported rates that were opened and saved in the form. Such rates have an empty country in the
  grid; open and save them once to correct them.
- An empty postcode is saved as `*`, like in the CSV import.
- Texts and empty fields were saved as the price 0, and negative prices, regions of other countries and unknown
  conditions were accepted. Table rates are now checked with the rules of the CSV import.
- Postcodes with more than 10 characters were cut off without a message.
- Adding a table rate that already exists shows an understandable message instead of a database error.

### Changed

- "Any" can be selected and filtered as country.

### Added

- Hints for the postcode and the value in the form.
- Translations into 24 languages and regions.
- Unit tests.
