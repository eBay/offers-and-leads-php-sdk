# ChangeLog

## 0.4.0 (12/15/2026)

### Breaking changes

- GraphQL input classes' `fromArray()` no longer unwraps data nested under an `input` key. Pass the input object's fields directly.

### Fixed

- GraphQL fields typed as an interface now decode as the concrete class named by `__typename`, for example `OfferBusinessRuleViolation` as `OfferItemEnded` or `OfferPriceNotWhole`. This covers `OfferBusinessRuleViolation` and `ProfileAddress`. Data without `__typename`, or with a type the SDK does not know, still decodes as the base class.

## 0.3.1 (12/11/2026)

### Security

- Upgraded `guzzlehttp/guzzle` to `^7.16.5` to fix [CVE-2026-145603](https://www.cve.org/CVERecord?id=CVE-2026-145603), where Guzzle's cURL handlers could silently skip a malformed proxy URL and send requests directly.

## 0.3.0 (11/26/2026)

### Security

- `KiotaAuthProvider` created with an empty `$allowedHosts` list no longer returns the access token for every host. It now requires the URL's host to be in the list.

### Added

- The Negotiation API, moved here from the Communication SDK.

- The following clients were added:
  - `NegotiationClient`
- The following members were added to `OffersAndLeadsClient`:
  - `$negotiation`

- Local mock servers: a base URL may use plain `http` when its host is a loopback host (`127.0.0.1`, `::1` or `localhost`) that you also pass in `$allowedHosts`, for example `allowedHosts: ['127.0.0.1']`. Every other host still requires `https`. `OffersAndLeadsConfiguration::LOOPBACK_HOSTS` lists the loopback hosts.
- `OffersAndLeadsConfiguration::untrustedReason()` says why a URL may not receive the access token, and `OffersAndLeadsConfiguration::normalizeHost()` normalizes a host the same way the SDK compares hosts.

### Changed

- Updated the GraphQL schema to the latest definitions.
- Hosts are compared lowercased and without IPv6 brackets, so `[::1]` and `::1` match.
- A rejected base URL now says whether the scheme or the host is not trusted.

## 0.2.0 (09/14/2026)

### Breaking changes

#### Renamed clients and members

| Surface | Previous | Current |
| --- | --- | --- |
| REST client | `LeadsClient` | `ClassifiedLeadsClient` |
| `OffersAndLeadsClient` member | `$leads` | `$classifiedLeads` |
