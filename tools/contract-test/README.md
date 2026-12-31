# SDK contract regression

A language-neutral runner generates deterministic fixtures from OpenAPI specs
and, when present, GraphQL schemas and operations. It starts a loopback mock
server and runs an SDK adapter that calls public
SDK methods against it. It then checks the requests the SDK sent and the
results it decoded — no production credentials or live eBay calls needed.

## Workflow layout

From the repository root:

```text
.github/
|-- workflows/
|   |-- contract-regression.yml   PHP CI entry point
|   `-- php-contract.yml          Reusable PHP job
`-- actions/contract-test/
    `-- action.yml                Node setup, self-tests, runner launch
tools/contract-test/
|-- lib/
|   |-- runner.cjs                Fixtures, mock, and comparison
|   |-- graphql.cjs               GraphQL fixtures
|   `-- test_runner.cjs           Runner tests
`-- adapters/php/
  `-- adapter.php               Public PHP SDK calls
```

> **Key point:** [`contract-regression.yml`](../../.github/workflows/contract-regression.yml)
> calls the reusable [`php-contract.yml`](../../.github/workflows/php-contract.yml),
> which prepares the PHP SDK before invoking the shared
> [`action.yml`](../../.github/actions/contract-test/action.yml).

## High-level execution flow

The sequence below shows the main path for a case that sends an HTTP request.

```mermaid
sequenceDiagram
  participant C as CI action or local CLI
  participant R as Runner and mock
  participant A as SDK adapter
  participant S as Public SDK

  C->>R: Run with selected specs and adapter command
  R->>R: Generate fixtures and start loopback mock
  R->>A: Spawn with case manifest and results path
  loop Cases in order
    A->>S: Invoke public SDK method
    S->>R: HTTP request to mock
    R-->>S: Fixture HTTP response
    S-->>A: Decoded result or exception
    A->>A: Record result
  end
  A-->>R: Write results and exit
  R->>R: Compare requests and results against fixtures
  R-->>C: Case summary and exit code
```

> **Key point:** The mock lives inside the runner; the adapter is a separate
> process. `CONTRACT_CASES` and `CONTRACT_RESULTS` are file paths passed to it.

## Validation and comparison

```mermaid
flowchart LR
  Spec[OpenAPI specs] --> Fixture[Generated fixtures]
  Fixture --> Mock[Loopback mock]
  SDK[Public SDK] --> Mock
  Mock --> Request[Recorded requests]
  SDK --> Result[Decoded results]
  Fixture --> Check[Runner comparison]
  Request --> Check
  Result --> Check
  Check --> Verdict[PASS or FAIL]
```

> **Key point:** The mock serves responses; the runner compares evidence only
> after the adapter exits.

1. **Generate cases.** For each operation, use the lowest 2xx response;
   `--errors` adds the lowest declared 4xx. Ajv validates schema-sampled
   values; binary upload bytes use fixed test data.
2. **Serve and record.** The mock selects a fixture by `X-Contract-Case-Id`
   and records the request. Unknown or duplicate IDs receive 500. The mock
   does not validate the request.
3. **Call the SDK.** The adapter records the decoded response, 4xx status and
   decoded body when available, or an error for each case.
4. **Compare.** After the adapter exits, the runner checks the recorded HTTP
   request and SDK result against each fixture. Missing requests or results,
   adapter failures, unexpected IDs, and mismatched counts fail the run.

**Compared:** HTTP method, path, declared query/header values, bearer token,
non-null request body, and non-null expected response fields. For 4xx cases,
the status is also checked. Objects may have extra fields; arrays must match
in length and order. Extra query parameters and headers are allowed.

**Not directly compared:** null expected bodies, success status, and mock
response headers. `Content-Type`/`Accept` are not ordinary header checks;
binary and multipart bodies do check the `Content-Type` prefix. Actions logs
separate REST and GraphQL cases with collapsible `PASS`/`FAIL` entries and
section summaries; GraphQL also reports typed and raw counts. Failed cases
are listed separately. Expand a case in either list to inspect its mock
request/response and SDK request/response (recorded request headers are filtered,
but fixture values are logged). Runner unit tests print only failures. Do not
put secrets in contract specs.

## SDK integration

```mermaid
flowchart LR
  subgraph SDKRepos[Each SDK repo]
    PHPSDK[PHP SDK, specs, caller workflow]
  end
  subgraph SharedRepo[Shared contract-test repo]
    PHPJob[php-contract.yml]
    Action[contract-test action]
    Runner[Runner and mock]
    PHPAdapter[PHP adapter]
    PHPJob --> Action
    Action --> Runner
    Runner --> PHPAdapter
  end
  PHPSDK --> PHPJob
```

> **Key point:** The PHP SDK owns its specs and caller workflow. This payload
> supplies the PHP reusable workflow and adapter alongside the shared action
> and runner.

**Spec selection** (CLI flag / equivalent action input):

- `--spec-directory <dir>` / `spec-directory` — every JSON spec under a directory.
- `--spec <file>` (repeatable) / `specs` (space-separated) — an explicit subset. Don't combine with the above.
- `--errors` / `include-errors: true` — also exercise one declared 4xx response per operation.

### PHP

#### Integration

For Kiota-based PHP SDKs, the shared adapter handles binding, invocation, and
serialization without a bootstrap file:

```yaml
jobs:
  contract:
    uses: ./.github/workflows/php-contract.yml
```

- **Discovery:** The adapter searches the caller's Composer PSR-4 sources for
  the unique facade/configuration pair. When ambiguous, set optional
  `client-class` and/or `config-class` to fully qualified names (locally,
  `CONTRACT_PHP_CLIENT_CLASS` and `CONTRACT_PHP_CONFIG_CLASS`).
- **Configuration:** The adapter reads the default URL of every constructor
  parameter containing `baseUrl`, retains its path, and points it at the mock.
  When the configuration accepts `allowedHosts`, the adapter also trusts
  `127.0.0.1` so the SDK can send its token to the local HTTP mock.
  Missing or invalid defaults fail before the SDK is created. For unusual
  paths, set optional `base-urls` to a JSON object mapping constructor parameter
  names to path overrides, for example
  `'{"accountBaseUrl":"/api/v1"}'`. The adapter supplies `contract-token`;
  the token parameter defaults to `accessToken`.
- **SDK shape:** Expose REST clients via public fields or zero-argument `get...`
  methods. The adapter resolves `operationId` (using the spec filename to
  break ties). SDK methods need typed `requestOptions` with `headers` or
  `addHeader` (`headers` must be an array); JSON bodies use Kiota `Parsable`.
- **Errors:** `include-errors` accepts Kiota `ApiException` instances with a
  status and compares their decoded models. It also accepts Guzzle
  `BadResponseException` instances, comparing the HTTP status and raw JSON
  response body separately. Passing the Guzzle path does not prove that the SDK
  decoded the error into a Kiota model.

The reusable workflow defaults to PHP 8.5, `specs/openapi`, and success cases
only. It also scans `src/GraphQL/Operations` against the base schema
`specs/eBay_Graph.graphqls`. When the schema is absent, the action logs
`SKIP GraphQL` and runs REST only; when the schema exists, missing operations
fail the run. Override `graphql-operations` and `graphql-schema` together for
other layouts. The distributed workflow calls its local shared action and runner.

Each GraphQL operation generates a fixture for each reachable outer union member
branch (one if there are no such unions). Each fixture runs twice: first through
the typed PHP SDK method, then through `executeRawUnsafe`. Both invocations send
their own case ID and compare the SDK request and decoded response against the
fixture. REST and GraphQL cases have separate log sections and summaries;
GraphQL also reports typed and raw counts independently. GraphQL error responses
are not exercised.

#### Run locally

Run `composer install` in the SDK repository and `npm ci --prefix tools/contract-test`,
then from the SDK repository root:

```sh
node tools/contract-test/lib/runner.cjs \
  --spec-directory specs/openapi \
  --graphql-schema specs/eBay_Graph.graphqls \
  --graphql-operations src/GraphQL/Operations -- \
  php tools/contract-test/adapters/php/adapter.php
```

### Adapter protocol

The PHP adapter uses the same case manifest and result format as the other
language payloads:

- **Input (`CONTRACT_CASES`):** Path to `{ "port": 12345, "cases": [...] }`.
  Each case contains its unique `id`, `operationId`, method, path, parameters,
  `hasRequestBody`, body, expected status/response, and response headers.
  Binary bodies carry `dataBase64`.
- **Output (`CONTRACT_RESULTS`):** Path to a JSON array, one result per case in
  order: `{ "response": ... }`, `{ "status": <4xx>, "response": ... }`, or
  `{ "error": "reason" }`. Record per-case failures and continue with later
  cases; setup failures may abort the adapter.
- **Adapter contract:** Call the public SDK on `http://127.0.0.1:<port>` using
  bearer `contract-token` and `X-Contract-Case-Id: <id>`. Report the SDK-decoded
  response, never the expected fixture. Function names and method discovery
  are up to the adapter; it must not make HTTP calls directly.

Pass the adapter command to the runner after `--`.

### Limits

- **Scope:** One required-field success fixture per operation; `--errors`
  adds its first 4xx. `readOnly`/`writeOnly` fields are skipped. Optional-field
  combinations, other statuses, and pagination aren't covered. `204`
  has no body; a bare `type: object` response is counted but not compared.
  Only GET, POST, PUT, PATCH, and DELETE are selected; a selected operation
  without a 2xx response fails case generation.
- **Uploads:** Binary tests need `multipart/form-data` with a binary part, or
  `application/octet-stream` with a binary schema. Fixed bytes are checked
  against what's received; extra required multipart fields aren't fully sampled.
