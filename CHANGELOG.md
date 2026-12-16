# Changelog

## [1.0.0] - Initial release

### Added

- Standalone Composer library for Apogee SOAP web services.
- `EtudiantMetierClient` for retrieving student contact details and updating student email addresses.
- INI and JSON configuration support through `hakuryo/config-parser`.
- Static `fromFile()` factory and configuration validation.
- Configurable WSDL, SOAP tracing and connection timeout.
- Dedicated DTOs for SOAP requests and responses.

### Changed

- Externalized the WSDL configuration and removed the unused development flag.
- Disabled SOAP tracing by default and enabled SOAP exceptions consistently.
- Renamed the email update helper to `setAdresseMail()` with a `void` return type.
- Propagated SOAP exceptions instead of printing or logging errors inside the client.
- Added explicit response validation to `recupererAdressesEtudiant_v2()`.

### Fixed

- Removed the duplicate SOAP call when retrieving student contact details.
- Prevented unknown response fields from creating dynamic DTO properties.
- Improved handling of null nested objects during DTO hydration.
- Improved address string formatting and handling of missing communes.
