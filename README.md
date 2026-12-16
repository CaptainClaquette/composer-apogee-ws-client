# Apogee WS Client

PHP client library for Apogee SOAP web services. Currently supports the `EtudiantMetier` service for retrieving student contact details and updating student email addresses.

## Requirements

- PHP 8.1 or later (recommended baseline; tested by the maintainer on PHP 8.5)
- PHP SOAP extension (`ext-soap`)
- Composer
- `hakuryo/config-parser`
- Access to an Apogee SOAP endpoint

## Installation

Once the package is available in your configured Composer repository:

```bash
composer require hakuryo/apogee-ws-client
```

## Configuration

Create a `config.ini` file:

```ini
[apogee]
WSDL = "https://example.org/apo-webservices/services/EtudiantMetier?wsdl"
TRACE = false
TIMEOUT = 30
```

JSON configuration is also supported:

```json
{
    "apogee": {
        "WSDL": "https://example.org/apo-webservices/services/EtudiantMetier?wsdl",
        "TRACE": false,
        "TIMEOUT": 30
    }
}
```

| Key | Type | Required | Default | Description |
| --- | --- | --- | --- | --- |
| `WSDL` | string | Yes | — | Non-empty WSDL URL or local path |
| `TRACE` | boolean | No | `false` | Enable SOAP request and response tracing |
| `TIMEOUT` | integer | No | `30` | Positive connection timeout in seconds (not the total request timeout) |

## Usage

```php
require 'vendor/autoload.php';

use hakuryo\ApogeeWSClient\Client\EtudiantMetierClient;

$client = EtudiantMetierClient::fromFile('config.ini', 'apogee');
```

Alternatively, instantiate the client directly with native SOAP options:

```php
$client = new EtudiantMetierClient($wsdl, [
    'trace' => false,
    'connection_timeout' => 30
]);
```

SOAP exceptions are always enabled by the constructor.

### Retrieve student contact details

```php
$details = $client->recupererAdressesEtudiant_v2('12345678', '2026');

$email = $details->getEmail();
$mobile = $details->getNumTelPortable();
$annualAddress = $details->getAdresseAnnuelle();
$permanentAddress = $details->getAdresseFixe();
```

The method returns an `AdressesEtudiant` DTO. An optional third string parameter, `$recupAnnuaire`, is forwarded to Apogee and defaults to an empty string.

### Update a student email address

```php
$client->setAdresseMail('12345678', '2026', 'student@example.org');
```

This method retrieves existing contact details, builds an update payload and invokes the Apogee `mettreAJourAdressesEtudiant` operation. It returns `void`. The update assumes that the existing addresses, country and accommodation type are available. Concurrent changes to contact details may be overwritten by this read-modify-write operation.

## Error handling

```php
try {
    $details = $client->recupererAdressesEtudiant_v2('12345678', '2026');
} catch (\SoapFault $e) {
    // Handle the SOAP error in the consuming application.
} catch (\UnexpectedValueException $e) {
    // Handle an unexpected SOAP response structure.
}
```

Configuration parsing exceptions and invalid configuration values are propagated to the caller. Invalid configuration values raise `InvalidArgumentException`. The library does not log SOAP errors or convert them into application-specific exceptions.

Some DTO getters require non-null nested objects; incomplete responses may therefore raise PHP type errors. SOAP tracing may contain personal data and should only be enabled when necessary.

## Native SOAP operations

`EtudiantMetierClient` extends PHP's `SoapClient`, so native methods such as `__getFunctions()`, `__getTypes()` and `__soapCall()` remain available.
