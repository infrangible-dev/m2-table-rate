# Infrangible Table Rate

Manages the rates of Magento's shipping method "Table Rates" directly in the admin, without exporting and importing CSV
files.

## Behavior

- A grid shows all table rates with website, country, region, postcode, condition, value, price and cost, with filters
  and sorting. Table rates can be added, edited and deleted.
- The module works on the table of Magento's shipping method, so changes take effect in the checkout immediately. The
  CSV import and export of Magento can still be used; an import replaces all rates of the website and the condition.
- Table rates are checked with the rules of the CSV import: value, price and cost must be numbers from 0, the region
  must belong to the country, and each combination of website, destination, condition and value can exist only once.
- "Any" as country or region and an empty postcode (or `*`) stand for all destinations.

## Usage

- Infrangible Solutions > Table Rates > Manage: the table rates.
- Stores > Configuration > Sales > Delivery Methods > Table Rates: activates Magento's shipping method and selects its
  condition. Only the table rates with this condition apply.
- The access is controlled with the resource "Table Rates" in the user roles.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-table-rate
bin/magento module:enable Infrangible_TableRate
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Table Rate is licensed under the MIT License - see the LICENSE file for details.
