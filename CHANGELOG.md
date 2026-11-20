The upgrade instructions are available at [Oro documentation website](https://doc.oroinc.com/master/backend/setup/upgrade-to-new-version/).

The current file describes significant changes in the code that may affect the upgrade of your customizations.


## Changes in the Serialized Fields package versions

- [5.0.0](#500-2022-01-26)
- [4.2.0](#420-2020-01-29)
- [4.1.0](#410-2020-01-31)
- [4.0.0](#400-2019-07-31)
- [3.1.0](#310-2019-01-30)
- [3.0.0](#300-2018-07-27)

## UNRELEASED

### Changed

#### EntitySerializedFieldsBundle
* Changed the `oro_serialized_fields.property_accessor.read_reflection_extractor` and `oro_serialized_fields.property_accessor.write_reflection_extractor` services to use `\Oro\Component\PhpUtils\Inflector\EnglishInflector`, so symfony/string updates no longer change the add and remove method names the `property_accessor` service looks for.

## 5.0.0 (2022-01-26)
[Show detailed list of changes](incompatibilities-5-0.md)

### Changed

Changed serialized fields database storage format from base64 encoded serialized string to native JSON and JSONB.

## 4.2.0 (2020-01-29)
[Show detailed list of changes](incompatibilities-4-2.md)

## 4.1.0 (2020-01-31)
[Show detailed list of changes](incompatibilities-4-1.md)

### Removed
* All `*.class` parameters were removed from the dependency injection container.

## 4.0.0 (2019-07-31)
[Show detailed list of changes](incompatibilities-4-0.md)

## 3.1.0 (2019-01-30)
[Show detailed list of changes](incompatibilities-3-1.md)

## 3.0.0 (2018-07-27)
[Show detailed list of changes](incompatibilities-3-0.md)
