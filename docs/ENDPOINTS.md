<!-- @generated Auto-generated from OpenAPI spec — do not edit manually. -->
<!-- @see scripts/generate-endpoints-digest.php -->

# Freelo API Endpoints

**Freelo API — v1.0.0**

This digest exists to give LLMs and humans fast access to endpoint semantics (use cases, behavior notes, side effects) without parsing the full spec. Regenerated from `.openapi/freelo-api.yaml` on every `composer generate`.

Total endpoints: **160** across 23 tag(s).

## Table of contents

- [Clients](#clients) — 8 endpoints
- [Comments](#comments) — 4 endpoints
- [Custom Fields](#custom-fields) — 18 endpoints
- [Directories](#directories) — 4 endpoints
- [Events](#events) — 1 endpoint
- [Files](#files) — 4 endpoints
- [Invoicing](#invoicing) — 5 endpoints
- [Links](#links) — 3 endpoints
- [Notes](#notes) — 4 endpoints
- [Notifications](#notifications) — 3 endpoints
- [Pinned Items](#pinned-items) — 3 endpoints
- [Project Labels](#project-labels) — 5 endpoints
- [Project files](#project-files) — 3 endpoints
- [Projects](#projects) — 20 endpoints
- [Search](#search) — 1 endpoint
- [States](#states) — 1 endpoint
- [Subtasks](#subtasks) — 4 endpoints
- [Task Labels](#task-labels) — 7 endpoints
- [Tasklists](#tasklists) — 10 endpoints
- [Tasks](#tasks) — 37 endpoints
- [Time Tracking](#time-tracking) — 4 endpoints
- [Users](#users) — 7 endpoints
- [Work Reports](#work-reports) — 4 endpoints

## Clients

### `DELETE /client/{client_id}`

**Delete a client**

`operationId`: `deleteClient`

Deletes the client and removes it from all its projects; the projects stay.

**Behavior notes:**
- When the client is assigned to a project the user cannot see, it cannot be deleted — returns 403 with `error: client_used_in_hidden_projects`.
- The removal from projects does not change their `date_edited_at`.

**Responses:**

- `200` — Client deleted _(schema: `SuccessResponse`)_
- `403` — The user cannot access this client, or the client is assigned to projects the user cannot see
- `404` — Client not found _(schema: `ErrorResponse`)_

---

### `GET /client/{client_id}`

**Get client detail**

`operationId`: `getClient`

**Responses:**

- `200` — Client detail _(schema: `Client`)_
- `403` — The user cannot access this client _(schema: `ErrorResponse`)_
- `404` — Client not found _(schema: `ErrorResponse`)_

---

### `PATCH /client/{client_id}`

**Update a client**

`operationId`: `updateClient`

Partial update: only sent fields change, `null` clears a field.

**Behavior notes:**
- The client must keep `name` or `company`, otherwise 400.
- When the client is assigned to a project the user cannot see, the client cannot be changed — returns 403 with `error: client_used_in_hidden_projects` and `hidden_projects_count`. `GET /client/{client_id}/projects` shows the visible part.
- A collision with another client of the same owner returns 409 (see `POST /clients`).

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `ClientInput`

**Responses:**

- `200` — Client updated _(schema: `Client`)_
- `400` — Invalid request body, or the client would have neither `name` nor `company` _(schema: `ErrorResponse`)_
- `403` — The user cannot access this client, or the client is assigned to projects the user cannot see
- `404` — Client not found _(schema: `ErrorResponse`)_
- `409` — A client with the same e-mail and company ID already exists _(schema: `ClientAlreadyExistsError`)_

---

### `GET /client/{client_id}/projects`

**Get projects of a client**

`operationId`: `getClientProjects`

Projects (active, archived and templates) the client is assigned to. Only projects the user can see are listed; `total_count` and `is_complete` tell whether the list is complete.

**Use cases:**
- Checking where a client is used before changing or deleting it

**Parameters:**

- `client_id` [path, required] (integer)

**Responses:**

- `200` — Projects of the client _(schema: `ClientProjects`)_
- `403` — The user cannot access this client _(schema: `ErrorResponse`)_
- `404` — Client not found _(schema: `ErrorResponse`)_

---

### `GET /clients`

**Get clients**

`operationId`: `getClients`

Paginated list of clients the user can work with: clients the user owns and clients owned by users in whose (not deleted) projects the user is a project manager.

**Use cases:**
- Picking a client to assign to a project
- Syncing clients with a CRM or invoicing tool

**Parameters:**

- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Paginated clients
- `400` — Negative page number _(schema: `ErrorResponse`)_

---

### `POST /clients`

**Create a client**

`operationId`: `createClient`

Creates a client owned by the authenticated user. To assign it to a project, call `PUT /project/{project_id}/client`.

**Behavior notes:**
- `name` or `company` is required (after trimming).
- A client with the same `email` and `company_id` (or the same `email` and no `company_id`) already owned by the user returns 409 with `existing_client_id`. Clients without an e-mail never collide.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `ClientInput`

**Responses:**

- `201` — Client created _(schema: `Client`)_
- `400` — Invalid request body, or neither `name` nor `company` filled _(schema: `ErrorResponse`)_
- `409` — A client with the same e-mail and company ID already exists _(schema: `ClientAlreadyExistsError`)_

---

### `DELETE /project/{project_id}/client`

**Remove the client from a project**

`operationId`: `removeProjectClient`

Removes the client from the project; the client itself stays. Requires the right to edit the project.

**Responses:**

- `200` — Client removed _(schema: `SuccessResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No right to edit the project _(schema: `ErrorResponse`)_
- `404` — Project not found _(schema: `ErrorResponse`)_

---

### `PUT /project/{project_id}/client`

**Assign a client to a project**

`operationId`: `setProjectClient`

Sets or replaces the client of the project. Requires the right to edit the project. The client must be accessible to the user and owned by the project owner or by a project manager of the owner's projects.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `client_id` **required** (integer)

**Responses:**

- `200` — Client assigned _(schema: `SuccessResponse`)_
- `400` — Invalid request body _(schema: `ErrorResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No right to edit the project, or the client cannot be used for it _(schema: `ErrorResponse`)_
- `404` — Project or client not found _(schema: `ErrorResponse`)_

---

## Comments

### `GET /all-comments`

**Get all comments (paginated, filterable)**

`operationId`: `getAllComments`

Global comment feed across all accessible projects / tasks / files / docs / links. Supports filtering by `type` (task comments, document comments, etc.).

**Use cases:**
- Activity-feed widgets
- Auditing recent comments across a portfolio
- Extracting comment history for AI summarization

**Behavior notes:**
- Response is ACL-filtered — only comments on entities the caller can read are returned.
- Default order: `date_add desc` (newest first).
- `type=all` is the default and combines every comment category; narrow down as needed.

**Parameters:**

- `projects_ids[]` [query] (array<integer>)
- `type` [query] (string enum: all|task|document|file|link) — Comment type
- `order_by` [query] (string enum: date_add|date_edited_at)
- `order` [query] (string enum: asc|desc)
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

### `DELETE /comment/{comment_id}`

**Delete a comment**

`operationId`: `deleteComment`

Deletes an existing comment.

**Behavior notes:**
- ACL: only the comment's author can delete. Otherwise 404 is returned (not 403, to avoid leaking the existence of inaccessible comments).
- **Time window:** a comment can be deleted only within **15 minutes** of being posted. After that the endpoint returns 400. (Editing a comment has no such time limit.)

**Parameters:**

- `comment_id` [path, required] (integer)

**Responses:**

- `200` — Comment deleted
- `400` — The 15-minute deletion window has expired
- `404` — Comment not found or not owned by the caller

---

### `POST /comment/{comment_id}`

**Edit an existing comment**

`operationId`: `editComment`

Overwrites the text and / or attachments of an existing comment.

**Use cases:**
- Correcting typos in a posted comment
- Updating a status comment with new info

**Behavior notes:**
- Inline files follow `content` whether or not `files` is sent: a file whose anchor stays (as read back, or as a new `data-freelo-uuid` anchor) is kept or attached, a file whose anchor is removed is archived. Plain attachments are kept without `files`; with `files` they are replaced by exactly that list (`[]` removes them all). Pass the complete list, not a delta.
- Files can also be attached inline via a `<a data-freelo-uuid="{file_uuid}">…</a>` anchor in `content` (see `POST /task/{id}/comments`). Use one mechanism per file, never both for the same UUID.
- Files already attached to this comment may be listed again. Any other file must be your own fresh upload — a reused, foreign, unknown or archived-attachment UUID returns **400** and the comment is left unchanged.
- ACL: only the comment's author can edit (or project owner / commander depending on role rules). Otherwise 404 `NotFoundException` is returned (not 403, to avoid leaking the existence of inaccessible comments).
- The method used is `POST` for historical reasons, not `PUT`/`PATCH`.

**Parameters:**

- `comment_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `content` **required** (string) — Comment body (HTML / plain text). Supports inline file anchors (`<a data-freelo-uuid="{file_uuid}">…</a>`) and user mentions — see `POST /task/{id}/comments`.
    - `files` (array<FileUpload>) — Files to attach as plain attachments (not placed inline in the body). The complete list of plain attachments; omit it to keep them. Inline files follow `content` either way. Use one mechanism per file — do not also embed the same UUID in `content`.
    - `notify_author` (boolean) — When true, the authenticated caller (the action author) is kept in the notification recipients even though they triggered the action. Useful for automations acting under your own token. Only takes effect if you are otherwise a subscriber/worker/tracking user of the target.

**Responses:**

- `200` — Comment updated _(schema: `Comment`)_
- `400` — `files` that cannot be attached (see the `FileCannotBeAttached` response), or a `files[].download_url` that was refused or could not be downloaded: it must be a publicly reachable http(s) URL on port 80/443; redirects, Freelo's own servers and private or local addresses are not fetched, and the file must not exceed 1945 MiB. The error message states the cause. _(schema: `ErrorResponse`)_

---

### `POST /task/{task_id}/comments`

**Add a comment to a task**

`operationId`: `createComment`

Posts a new comment on the given task. Text is passed as `content` (HTML / plain text). A previously uploaded file (see `POST /file/upload`) can be attached in two independent ways — see **Attaching files** below.

**Use cases:**
- Logging progress or questions on a task
- Posting automated status updates from integrations
- Attaching supporting files to a task body

**Behavior notes (non-obvious):**
- **If the task has no comments yet, this call creates the task's description instead of a regular comment** (the `ICommentIsDescriptionFiller` auto-flips `is_description=true` on the first comment). From the second comment onward this endpoint behaves like a normal comment.
- Subsequent calls are always regular comments; the description is managed separately via `/task/{id}/description`.
- Fires notifications to the task's tracking users and a `comment_created` event.

**Attaching files (two ways — pick one per file):**
1. **As an attachment** — list the file in the `files` array (`{ "uuid": "…" }`). The file is attached to the comment but not placed at a specific position in the text.
2. **Inline in the body** — embed an anchor with `data-freelo-uuid` in `content`:
   `<a data-filename="{filename}" data-freelo-uuid="{file_uuid}">caption</a>`
   The server extracts the UUID from `content`, attaches the file automatically (so you do **not** also add it to `files`), and keeps the anchor in the stored `content` — so a later `GET` shows the file inside the comment body. The anchor must be an `<a>` element (not a `<div>`); the text between the tags becomes the file caption and must not be empty.

   Send only those attributes — **no `href` and no `target`**. The server fills in the file metadata and adds `target` itself when it stores the comment; supplying an `href` to an app domain suppresses that and stores markup the web UI never produces. `data-filename` is optional but recommended, so stored content matches what the UI creates.

   ⚠️ Do not reference the same file UUID in both `content` and `files` — it would be attached twice.
Each uploaded file UUID can be attached **only once** and **only by the user who uploaded it**. A reused, foreign or unknown UUID (in `files` or in an inline anchor) returns **400** and nothing is saved — upload the file again via `POST /file/upload`.

**Mentioning users:**
Embed a mention in `content` as an HTML span:
`<span data-freelo-mention="1" data-freelo-user-id="{id}">@{mention_key}</span>`
where `{id}` is the user's id and `{mention_key}` is the visible text after `@` (the normalized `fullname` — whitespace stripped, diacritics removed). Get both from the user's `UserBasic` object (e.g. `GET /users/me`). The mentioned user is notified.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `content` **required** (string) — Comment body (HTML / plain text). **Inline file attachment:** embed an anchor to attach an uploaded file inside the body: `<a data-filename="{filename}" data-freelo-uuid="{file_uuid}">caption</a>` The UUID is extracted server-side and the file is attached automatically (do not also list it in `files`). The anchor stays in the stored content, so the file is rendered inside the comment on read. Send no `href` and no `target` — the server adds the file metadata and `target` itself. **Mention a user:** embed a span: `<span data-freelo-mention="1" data-freelo-user-id="{id}">@{mention_key}</span>` (`id` and `mention_key` come from the user's `UserBasic` object, e.g. `GET /users/me`).
    - `files` (array<FileUpload>) — Files to attach as plain attachments (not placed inline in the body). Alternative to embedding an anchor in `content` — use one mechanism per file, never both for the same UUID.
    - `notify_author` (boolean) — When true, the authenticated caller (the action author) is kept in the notification recipients even though they triggered the action. Useful for automations acting under your own token. Only takes effect if you are otherwise a subscriber/worker/tracking user of the target. If this call creates the task's description (the task has no comments yet), it behaves as on `POST /task/{task_id}/description`: it only keeps your existing unread notifications on the task, and the description does not notify you.

**Responses:**

- `200` — Comment created _(schema: `Comment`)_
- `400` — `files` that cannot be attached (see the `FileCannotBeAttached` response), or a `files[].download_url` that was refused or could not be downloaded: it must be a publicly reachable http(s) URL on port 80/443; redirects, Freelo's own servers and private or local addresses are not fetched, and the file must not exceed 1945 MiB. The error message states the cause. _(schema: `ErrorResponse`)_

---

## Custom Fields

### `POST /custom-field-enum/change/{custom_field_enum_uuid}`

**Rename an enum option**

`operationId`: `editEnumOption`

Updates the display `value` (label) of an enum option. The option's UUID is preserved, so any existing task values referencing it continue to work.

**Use cases:**
- Fixing a typo in a dropdown value across all tasks using it
- Re-labeling a status category

**Behavior notes:**
- Only `value` is editable via this endpoint; the order and type are managed elsewhere.

**Parameters:**

- `custom_field_enum_uuid` [path, required] (string<uuid>)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `value` **required** (string)

**Responses:**

- `200` — Enum option updated

---

### `POST /custom-field-enum/create/{custom_field_uuid}`

**Add an option to an enum custom field**

`operationId`: `createEnumOption`

Creates a new enum option (dropdown value) on an enum-typed custom field.

**Use cases:**
- Extending a "Status" dropdown with a new option ("Blocked", "In review")
- Importing categorical data from an external system

**Behavior notes:**
- Caller-supplied `uuid` is respected if present; otherwise server-generated.
- Calling on a non-enum custom field produces a validation error.
- ACL: project commander.

**Parameters:**

- `custom_field_uuid` [path, required] (string<uuid>)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `uuid` (string<uuid>)
    - `value` **required** (string)

**Responses:**

- `200` — Enum option created

---

### `DELETE /custom-field-enum/delete/{custom_field_enum_uuid}`

**Delete an unused enum option (safe)**

`operationId`: `deleteEnumOption`

Removes an enum option **only if no tasks currently reference it**.

**Use cases:**
- Safe cleanup of never-used options
- Quality gating: if this succeeds, no data loss happened

**Behavior notes (non-obvious):**
- If the option is in use by any task value, the delete is **refused** with a `UserVisibleErrorMessageException`. To delete anyway (and null out the referencing values), use `/custom-field-enum/force-delete/{id}`.
- Even non-used soft-deleted references may block deletion — inspect carefully.

**Parameters:**

- `custom_field_enum_uuid` [path, required] (string<uuid>)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `DELETE /custom-field-enum/force-delete/{custom_field_enum_uuid}`

**Force-delete enum option (destructive)**

`operationId`: `forceDeleteEnumOption`

Deletes the enum option even if it is currently used by task values. Referencing task values are cleared.

**Use cases:**
- Cleanup after a renamed / merged option that can't be resolved with a regular delete
- Workspace housekeeping when preserving data in tasks is not required

**Behavior notes (non-obvious):**
- **Destructive:** any task value that referenced this option is cleared. The `custom_field_value_history` row is kept for audit, but the current value becomes null/empty.
- There is no undo. Prefer `/custom-field-enum/delete` when in doubt.
- ACL: project commander.

**Parameters:**

- `custom_field_enum_uuid` [path, required] (string<uuid>)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /custom-field-enum/get-for-custom-field/{custom_field_uuid}`

**List enum options of a custom field**

`operationId`: `getEnumOptionsForCustomField`

Returns the list of enum options (dropdown values) defined for an enum-typed custom field. Use the returned `uuid`s as `value` in `/custom-field/add-or-edit-enum-value`.

**Use cases:**
- Populating a dropdown picker in a UI
- Resolving display labels to option UUIDs when importing

**Behavior notes:**
- Only non-deleted options are returned; soft-deleted options are filtered out.

**Parameters:**

- `custom_field_uuid` [path, required] (string<uuid>)

**Responses:**

- `200` — Successful response

---

### `POST /custom-field/add-enum-value/{task_id}`

**Assign an enum option to a task (deprecated)**

`operationId`: `addCustomFieldEnumValue`

**Deprecated** — use `POST /custom-field/add-or-edit-enum-value` instead.

Assigns an enum option of an enum-typed custom field to the given task.

**Behavior notes:**
- The custom field is passed as `customFieldUuid` (camelCase) in the body — unlike the rest
  of the API, which uses snake_case. This inconsistency is one reason the endpoint is deprecated.
- `value` is the **UUID of the enum option**, not the displayed string.

**Parameters:**

- `task_id` [path, required] (integer) — ID of the task the option is assigned to.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `uuid` (string<uuid>) — UUID of the created value. Generated server-side when omitted.
    - `customFieldUuid` **required** (string<uuid>)
    - `value` **required** (string<uuid>) — UUID of the enum option.

**Responses:**

- `200` — Enum option assigned

---

### `POST /custom-field/add-or-edit-enum-value`

**Upsert enum custom-field value on a task**

`operationId`: `addOrEditEnumValue`

Sets the value of an **enum-typed** custom field on a task by referencing one of the field's predefined enum options (by UUID). Upsert semantics — creates or updates based on the (`task_id`, `custom_field_uuid`) pair.

**Use cases:**
- Selecting a dropdown / status value on a task programmatically
- Bulk-updating categorical fields during data imports

**Behavior notes (non-obvious):**
- `value` is the **UUID of an enum option** (fetched from `/custom-field-enum/get-for-custom-field/{uuid}`), **not** the display string.
- Same cross-project rule applies: custom field and task must be in the same project; otherwise 409.
- If the enum option UUID does not exist or belongs to a different custom field, 404 with "Enum was not found.".
- Response is wrapped: `{ "custom_field_value": { ... } }`.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `custom_field_uuid` **required** (string<uuid>)
    - `task_id` **required** (integer)
    - `value` **required** (string<uuid>) — UUID of enum option

**Responses:**

- `200` — Enum value set

---

### `POST /custom-field/add-or-edit-value`

**Upsert scalar custom-field value on a task**

`operationId`: `addOrEditCustomFieldValue`

Sets the value of a **non-enum** (text / number) custom field on a task. Upsert semantics — if the task already has a value for this `custom_field_uuid`, it is updated; otherwise a new value is created.

**Use cases:**
- Syncing structured metadata from an external system into Freelo tasks
- Allowing a user to set / change a custom field value without knowing whether one already exists

**Behavior notes (non-obvious):**
- Matching key for upsert is the **pair (`task_id`, `custom_field_uuid`)**, not a UUID. Callers cannot specify the resulting value's UUID — it is generated server-side on create and preserved on update.
- The task and the custom field must belong to the **same project** — otherwise HTTP 409 Conflict with `"Custom field is in the different project than the task."`.
- For enum-typed custom fields, use `/custom-field/add-or-edit-enum-value` instead. Using this endpoint on an enum field produces unexpected `checker` validation errors.
- Writes a custom-field-value-history row on every call (even no-op updates). Use sparingly for heavy polling loads.
- Response is wrapped: `{ "custom_field_value": { ... } }`.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `custom_field_uuid` **required** (string<uuid>)
    - `task_id` **required** (integer)
    - `value` **required** (string)

**Responses:**

- `200` — Value set

---

### `POST /custom-field/add-value/{task_id}`

**Add a scalar custom-field value to a task (deprecated)**

`operationId`: `addCustomFieldValue`

**Deprecated** — use `POST /custom-field/add-or-edit-value` instead, which upserts by
(`task_id`, `custom_field_uuid`) and does not require the caller to know whether a value exists.

Creates a value of a **non-enum** custom field on the given task.

**Parameters:**

- `task_id` [path, required] (integer) — ID of the task the value is assigned to.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `uuid` (string<uuid>) — UUID of the created value. Generated server-side when omitted.
    - `custom_field_uuid` **required** (string<uuid>)
    - `value` **required** (string)

**Responses:**

- `200` — Value created

---

### `POST /custom-field/change-enum-value/{uuid}`

**Change an assigned enum option (deprecated)**

`operationId`: `changeCustomFieldEnumValue`

**Deprecated** — use `POST /custom-field/add-or-edit-enum-value` instead.

Changes which enum option an existing custom-field value points to.

**Parameters:**

- `uuid` [path, required] (string<uuid>) — UUID of the custom-field value to change.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `value` **required** (string<uuid>) — UUID of the enum option.

**Responses:**

- `200` — Enum option changed

---

### `POST /custom-field/change-value/{uuid}`

**Change a scalar custom-field value (deprecated)**

`operationId`: `changeCustomFieldValue`

**Deprecated** — use `POST /custom-field/add-or-edit-value` instead.

Changes an existing value of a **non-enum** custom field, addressed by the value's own UUID.

**Parameters:**

- `uuid` [path, required] (string<uuid>) — UUID of the custom-field value.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `value` **required** (string)

**Responses:**

- `200` — Value changed

---

### `POST /custom-field/create/{project_id}`

**Define a custom field on a project**

`operationId`: `createCustomField`

Creates a custom-field definition (column) on the specified project. Tasks in this project then expose this field in their custom field values.

**Use cases:**
- Adding "Estimated points", "Client ID", "Severity" fields to projects
- Structured metadata for reporting

**Behavior notes (non-obvious):**
- Caller must be a **project commander** of the target project. Otherwise `UserIsNotProjectCommander` → 403.
- `type` is a **UUID referencing a predefined type** from `GET /custom-field/get-types` (text / number / enum). Invalid UUIDs → 404.
- If `uuid` is provided in the body it is honored (useful for reproducible provisioning); otherwise the server generates one.
- Plan limits apply — creating a field beyond the account's allowance throws `PlanExceededException` (typically 402/429).

**Parameters:**

- `project_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `uuid` (string<uuid>)
    - `name` **required** (string)
    - `type` **required** (string<uuid>) — UUID of custom field type: - `2f7bfe3a-c950-470e-b910-95b4caf5dc4f` - text - `b1e56fa9-a97a-429b-8ab4-82bebe58933a` - number - `f9729a8f-d340-40e4-b2c0-dc46c37e18ce` - enum

**Responses:**

- `200` — Custom field created

---

### `DELETE /custom-field/delete-value/{uuid}`

**Remove a custom-field value from a task**

`operationId`: `deleteCustomFieldValue`

Deletes the specific custom-field value by its UUID. The field definition itself and other tasks' values are unaffected.

**Use cases:**
- Clearing a field on a task (differentiating "no value" from "empty string")

**Behavior notes:**
- A history row is written capturing the previous value.
- 404 if the value UUID doesn't exist or belongs to a deleted custom field.

**Parameters:**

- `uuid` [path, required] (string<uuid>)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `DELETE /custom-field/delete/{uuid}`

**Soft-delete custom field**

`operationId`: `deleteCustomField`

Marks a custom-field definition as deleted. Existing task values of this field are preserved but hidden; can be restored via `/custom-field/restore/{uuid}`.

**Use cases:**
- Retiring an obsolete field without losing historical data

**Behavior notes:**
- Soft-delete; use `/restore` to undo.
- ACL: requires project commander of the field's project.

**Parameters:**

- `uuid` [path, required] (string<uuid>)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /custom-field/find-by-project/{project_id}`

**List custom fields of a project**

`operationId`: `findCustomFieldsByProject`

Returns all custom-field definitions configured on a project, plus a boolean indicating whether the caller is the project's commander (relevant for the admin-level mutation endpoints in this tag).

**Use cases:**
- Rendering the custom-field columns on a task board
- Deciding in UI whether to show "Create custom field" button (based on `is_commander`)

**Behavior notes:**
- Soft-deleted custom fields are excluded.
- Includes enum fields with their options embedded.
- Returns an empty `custom_fields` list when the project owner can't use Business features (custom fields are a Business feature). The project owner's plan decides, not the caller's.

**Parameters:**

- `project_id` [path, required] (integer)

**Responses:**

- `200` — Successful response

---

### `GET /custom-field/get-types`

**List supported custom-field types**

`operationId`: `getCustomFieldTypes`

Returns the catalog of custom-field type definitions (e.g. text, number, enum) available for use in `POST /custom-field/create/{project_id}`. Response includes the UUID of each type — that's the value you pass in `type` when creating a custom field.

**Use cases:**
- Populating a type picker in a custom-field creation UI
- Validating `type` UUIDs before sending a create request

**Responses:**

- `200` — Successful response

---

### `POST /custom-field/rename/{uuid}`

**Rename a custom field**

`operationId`: `renameCustomField`

Changes the display name of an existing custom field.

**Behavior notes:**
- ACL: caller must be project commander of the field's project; otherwise 403.
- The field's UUID / type are immutable via this endpoint; only `name` changes.

**Parameters:**

- `uuid` [path, required] (string<uuid>)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` **required** (string)

**Responses:**

- `200` — Custom field renamed

---

### `POST /custom-field/restore/{uuid}`

**Restore a soft-deleted custom field**

`operationId`: `restoreCustomField`

Reverses a prior `/custom-field/delete`. Previously preserved values become visible again.

**Behavior notes:**
- 404 if the custom field doesn't exist or was never soft-deleted.
- ACL: requires project commander.

**Parameters:**

- `uuid` [path, required] (string<uuid>)

**Responses:**

- `200` — Custom field restored

---

## Directories

### `POST /directories`

**Create a directory in the Files section**

`operationId`: `createDirectory`

Creates a directory in the project Files section — in the project root or inside another directory (`directory_uuid`). Returns the created item in the same shape as an item of `GET /all-docs-and-files`.

**Use cases:**
- Structuring project documents like a disk (e.g. *Clients › ABC › Contracts*)
- Preparing a target directory before uploading or linking documents into it

**Behavior notes:**
- The directory is appended at the end of its parent directory (`order`).
- Directory nesting is limited to 50 levels (a directory in the project root is level 1). Creating a directory below level 50 returns 409.
- The parent directory must be active and belong to the same project, otherwise 404. A directory inside a deleted directory counts as deleted.
- Archived projects are read-only for new items — returns 403. Guest accounts have no access to the Files section — returns 403.
- Unknown body fields are rejected with 400.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `DirectoryCreateRequest`

**Responses:**

- `201` — Directory created _(schema: `DocsAndFilesItem`)_
- `400` — Invalid request body _(schema: `ErrorResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No access to the project or its Files section, or the project is archived _(schema: `ErrorResponse`)_
- `404` — Project or parent directory not found _(schema: `ErrorResponse`)_
- `409` — The directory would be nested deeper than 50 levels _(schema: `ErrorResponse`)_

---

### `DELETE /directories/{directory_uuid}`

**Permanently delete a directory**

`operationId`: `deleteDirectory`

**Permanently deletes the directory. This cannot be undone via the API.**

**Use cases:**
- Removing an empty directory that is no longer needed
- Removing a directory that still contains items (`force=true`)

**Behavior notes:**
- A directory that is not empty is rejected with 409 by default; the error says how many items it contains. Repeat the request with `force=true` to delete it anyway.
- With `force=true` the directory is deleted even when it is not empty. Its items are not deleted one by one. **This cannot be undone.**
- The whole content of a deleted directory (subdirectories, files, links, notes) stops being available through the API — it is not returned by `GET /all-docs-and-files`, by detail, edit or download (`GET /file/{file_uuid}` returns 404).
- Deleting is allowed in archived projects too.
- Deleting an already deleted directory returns 404.
- A directory inside a deleted directory counts as deleted — returns 404.
- Guest accounts have no access to the Files section — returns 403.

**Parameters:**

- `directory_uuid` [path, required] (string<uuid>)
- `force` [query] (boolean) — `true` deletes a directory even when it is not empty. This cannot be undone.

**Responses:**

- `200` — Directory deleted _(schema: `SuccessResponse`)_
- `400` — Invalid directory UUID or `force` value _(schema: `ErrorResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No access to the project or its Files section _(schema: `ErrorResponse`)_
- `404` — Directory not found or already deleted _(schema: `ErrorResponse`)_
- `409` — The directory is not empty and `force=true` was not sent _(schema: `ErrorResponse`)_

---

### `GET /directories/{directory_uuid}`

**Get a directory**

`operationId`: `getDirectory`

Returns a directory of the project Files section including `items_count` — the number of its direct items.

**Use cases:**
- Checking how many items a directory holds before deleting it
- Resolving a directory UUID to its name and parent

**Behavior notes:**
- To list the content of the directory use `GET /all-docs-and-files`.
- A deleted directory, or a directory inside a deleted directory, returns 404.
- Guest accounts have no access to the Files section — returns 403.

**Parameters:**

- `directory_uuid` [path, required] (string<uuid>)

**Responses:**

- `200` — Directory _(schema: `DocsAndFilesItem`)_
- `400` — Invalid directory UUID _(schema: `ErrorResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No access to the project or its Files section _(schema: `ErrorResponse`)_
- `404` — Directory not found _(schema: `ErrorResponse`)_

---

### `PATCH /directories/{directory_uuid}`

**Rename, recolor or move a directory**

`operationId`: `editDirectory`

Updates only the fields present in the body. Moving = sending `directory_uuid` (`null` moves the directory to the project root).

**Use cases:**
- Renaming a directory when the project changes
- Restructuring the Files section without recreating directories

**Behavior notes:**
- The directory is moved together with its whole content, within the same project only.
- Moving a directory into itself or into one of its subdirectories returns 409.
- The resulting structure may not be deeper than 50 levels (the moved directory counts with its own subdirectories), otherwise 409.
- A directory inside a deleted directory counts as deleted — returns 404.
- The target directory must be active and belong to the same project, otherwise 404.
- A moved directory is appended at the end of the target directory.
- Editing is allowed in archived projects (same as in the app). An empty body changes nothing.
- Unknown body fields are rejected with 400.

**Parameters:**

- `directory_uuid` [path, required] (string<uuid>)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `DirectoryEditRequest`

**Responses:**

- `200` — Updated directory _(schema: `DocsAndFilesItem`)_
- `400` — Invalid request body _(schema: `ErrorResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No access to the project or its Files section _(schema: `ErrorResponse`)_
- `404` — Directory or target directory not found _(schema: `ErrorResponse`)_
- `409` — Move into its own subdirectory, or nesting deeper than 50 levels _(schema: `ErrorResponse`)_

---

## Events

### `GET /events`

**Get activity events (audit log)**

`operationId`: `getAllEvents`

Paginated activity feed across projects, tasks, users, and event types the caller has access to. This is effectively the audit / history log.

**Use cases:**
- Activity timeline UI
- Webhook-like polling for "what changed since last sync"
- Reconstructing a project's history

**Behavior notes (non-obvious):**
- The caller's accessible `projects_ids`, `users_ids`, and allowed event types are **injected implicitly** into the filter as a safety net. Requests filtered for projects / users / types the caller can't see are silently constrained; you won't see data you shouldn't, even if you pass the IDs explicitly.
- Use `/events-types` (see `Events:findTypes` in the router) to discover valid `events_types[]` values.
- Default order: `date desc` (newest first). No sort-by-type support.

**Parameters:**

- `projects_ids[]` [query] (array<integer>)
- `users_ids[]` [query] (array<integer>)
- `events_types[]` [query] (array<string>) — Values from `GET /events-types`. **Planned:** an unknown type is silently dropped today (with none left the type filter is not applied and all types are returned); it will return `400`.
- `order` [query] (string enum: asc|desc)
- `date_range[date_from]` [query] (string<date>)
- `date_range[date_to]` [query] (string<date>)
- `tasks_ids[]` [query] (array<integer>)
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

## Files

### `GET /all-docs-and-files`

**List docs, files, links, and directories (paginated)**

`operationId`: `getAllDocsAndFiles`

Global listing of **all four types of project assets** — directories, links, files, and documents — across accessible projects. Use `type` to narrow to a single category.

**Use cases:**
- Building a cross-project "library" search
- Export / backup of non-task assets
- Content of one directory: `projects_ids[]=X&directory_uuid=<uuid>` (or `directory_uuid=root` for the project root)
- Finding a document by name: `search=contract`

**Behavior notes:**
- ACL-filtered by the caller's visible projects.
- Without `projects_ids[]`, spans every project the caller can see.
- Guest accounts do not see directories, links and files; without the notes permission they do not see notes either.
- Attachments of comments (task, note or file discussions) are never listed.
- Items inside a deleted directory (at any depth) are not listed.
- `search` matches a case- and accent-insensitive substring of the name of a directory, link or note, and of the displayed `name` of a file (its caption, or `original_filename` when the caption is empty). It searches the whole project; together with `directory_uuid` only the direct items of that directory.
- Changed in this version (backward compatible): `name` is now filled for files; new field `original_filename`.

**Parameters:**

- `projects_ids[]` [query] (array<integer>)
- `type` [query] (string enum: directory|link|file|document)
- `directory_uuid` [query] (string) — Lists only the direct items of this directory; `root` lists the items in the project root. Requires exactly one `projects_ids[]`.
- `search` [query] (string) — Case- and accent-insensitive substring of the item `name`; for a file its caption, or `original_filename` when the caption is empty. At most 255 characters.
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `400` — Empty or over-long (more than 255 characters) `search`, empty or invalid `directory_uuid`, or `directory_uuid` without exactly one `projects_ids[]` _(schema: `ErrorResponse`)_
- `404` — The `directory_uuid` directory does not exist, is deleted, lies inside a deleted directory, or does not belong to the project _(schema: `ErrorResponse`)_
- `200` — Successful response

---

### `POST /file/upload`

**Upload a file as an attachment (multipart)**

`operationId`: `uploadFile`

**Prepares an attachment** for a comment, task description or note — the file is **not** stored in the project's Files section and does not appear in `GET /all-docs-and-files`. To store a file in the Files section use `POST /project-files`.

Uploads a single file (**max 1945 MiB**). Returns a UUID that can be referenced from other endpoints.

**Use cases:**
- Attaching an image to a comment: embed `<a data-freelo-uuid="{uuid}">caption</a>` in the comment content
- Attaching files to a task description via `POST /task/{id}/description`

**Behavior notes:**
- The upload does **not** automatically attach the file anywhere — it produces a UUID you then reference.
- `multipart/form-data` is mandatory; JSON body is rejected.
- A missing file or an upload error returns 400.

**Request body:**

_Request body (required)_

- Content-Type: `multipart/form-data`
- Schema: `object`
- Properties:
    - `file` **required** (string<binary>)

**Responses:**

- `200` — File uploaded

---

### `DELETE /file/{file_uuid}`

**Delete a file or document by UUID**

`operationId`: `deleteDocOrFileByUuid`

**Deletes a single file or document/note identified by its UUID. This cannot be undone via the API.**

**Use cases:**
- Removing a file or note surfaced by the listing, by UUID alone

**Behavior notes:**
- The resource type is resolved from the UUID automatically.
- A deleted file or note stops being available through the API — it is not returned by `GET /all-docs-and-files` and `GET /file/{file_uuid}` returns 404.
- Deleting an already deleted file or note returns 200 again, unless it lies inside a deleted directory — then 404.
- Attachments of tasks, task comments, notes and file or link discussions cannot be deleted here — returns 404.
- Returns 404 if no file or document matches the UUID, it lies inside a deleted directory, or the caller has no access to it.
- Guest accounts have no access to the Files section and to notes — returns 403.

**Parameters:**

- `file_uuid` [path, required] (string<uuid>)

**Responses:**

- `200` — File or document deleted _(schema: `SuccessResponse`)_
- `403` — The caller's role (guest account) has no access to the Files section or to notes _(schema: `ErrorResponse`)_
- `404` — No deletable file or document found for the given UUID (attachments are not deletable here), it lies inside a deleted directory, or it is not accessible

---

### `GET /file/{file_uuid}`

**Download a file by UUID**

`operationId`: `downloadFile`

Streams the raw file content (any MIME type) identified by UUID. ACL-checked: the caller must have access to a project the file belongs to.

**Use cases:**
- Rendering an attachment preview in a client
- Proxying file downloads through an integration

**Behavior notes:**
- Content-Type is derived from the stored MIME type. Content-Disposition header carries the original filename.
- Returns 404 if the file does not exist, was deleted, is an attachment of a deleted file or link, lies inside a deleted directory (also an attachment of a note, file or link inside it), or the caller has no access to any project it is attached to.
- Guest accounts have no access to the Files section and to notes: a Files-section file, an attachment of a file or link discussion and a note attachment return 403. Attachments of tasks and task comments stay downloadable for guests.

**Parameters:**

- `file_uuid` [path, required] (string<uuid>)

**Responses:**

- `200` — File content
- `403` — The file belongs to the Files section or to a note and the caller's role (guest account) has no access to them _(schema: `ErrorResponse`)_
- `404` — File not found, deleted, an attachment of a deleted file or link, inside a deleted directory, or not accessible _(schema: `ErrorResponse`)_

---

## Invoicing

### `GET /issued-invoice/{invoice_id}`

**Get an issued invoice detail**

`operationId`: `getIssuedInvoiceDetail`

Detail of a single invoice — total price and minutes (sums of its items), currency, note,
the attached external invoice (`subject`), and the items with the work report rows they bill.
The rows are a snapshot taken when the invoice was created; each carries its `project` (`id` is `null`
when the project has been deleted, `name` is the snapshot).

**Use cases:**
- Showing an invoice with its items and billed work
- Fetching metadata to pre-fill an external accounting entry

**Behavior notes:**
- Only the invoice's author can read it; other users get `404`.
- Unlike `GET /issued-invoices`, the invoice state is not checked: the author also gets deleted and not yet issued invoices, and the response has no state field. The work reports of a deleted invoice are uninvoiced again.

**Parameters:**

- `invoice_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `IssuedInvoiceDetail`)_

---

### `POST /issued-invoice/{invoice_id}/mark-as-invoiced`

**Attach an external invoice (URL + subject)**

`operationId`: `markAsInvoiced`

Stores the link and subject of the invoice issued in an external tool (Fakturoid, iDoklad, etc.)
on the Freelo invoice. Work reports are not changed: the work reports assigned to the invoice's
items are invoiced already when the invoice is issued in Freelo.

**Use cases:**
- After creating an invoice in an external accounting tool, link it from Freelo

**Behavior notes (non-obvious):**
- Calling it again overwrites the URL and subject of the first attached external invoice, including one created by the Fakturoid/iDoklad integration in the app. The attached link cannot be removed via API.
- `url` is returned as `subject.invoice_url`; it should point to the external invoice detail.
- `subject` is returned as `subject.company_name`.
- Only the invoice's author can call it; other users get `404`. The invoice state is not checked, so a deleted or not yet issued invoice of the author is accepted too.

**Parameters:**

- `invoice_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `url` **required** (string<uri>)
    - `subject` **required** (string)

**Responses:**

- `200` — Invoice detail with the attached external invoice _(schema: `IssuedInvoiceDetail`)_

---

### `GET /issued-invoice/{invoice_id}/reports`

**Download invoice's work reports as CSV**

`operationId`: `downloadIssuedInvoiceReports`

Streams a **CSV download** of all work reports included in the invoice. Content-Type is `text/csv`.

**Use cases:**
- Attaching the work-report backup to a physical invoice
- Manual review of an invoice

**Behavior notes:**
- This is a file download — the body is not JSON. Response framework sets a Content-Disposition header with a server-chosen filename.
- For programmatic access prefer `/reports-json` which returns structured data.
- The invoice state is not checked: deleted and not yet issued invoices are exported too.

**Parameters:**

- `invoice_id` [path, required] (integer)

**Responses:**

- `200` — CSV file

---

### `GET /issued-invoice/{invoice_id}/reports-json`

**Get invoice's work reports as JSON**

`operationId`: `getIssuedInvoiceReportsJson`

Returns the invoice's work report rows as a JSON array — programmatic equivalent of the `/reports` CSV endpoint.
The rows are a snapshot of the work reports taken when the invoice was created, not the work reports themselves.

**Use cases:**
- Feeding invoice data into an external accounting or BI system
- Mapping invoice rows to projects (`project.id`)

**Behavior notes:**
- Returns all rows of the invoice, including rows not assigned to any item. Rows have no state and no item ID.
- Only rows assigned to an item are invoiced (once the invoice is issued). A row that is not in the detail's `inv_items[].reports[]` is not invoiced and its work report stays uninvoiced. To get the invoiced rows, match `id` with `inv_items[].reports[].id` from `GET /issued-invoice/{invoice_id}`.
- `work_report_id` is the original work report, or `null` when it has been deleted.
- Only the invoice's author can read it; other users get `404`. The invoice state is not checked: deleted and not yet issued invoices are returned too.

**Parameters:**

- `invoice_id` [path, required] (integer)

**Responses:**

- `200` — JSON array of work report rows _(schema: `array<WorkReportExtended>`)_

---

### `GET /issued-invoices`

**List issued invoices (paginated)**

`operationId`: `getIssuedInvoices`

Returns a paginated list of issued invoices created by the caller, newest first.

An invoice has no `project_id` and can cover several projects; each item in `inv_items` usually
covers one. The project of each row (`project.id`) is in the detail (`/issued-invoice/{invoice_id}`) and in
`/issued-invoice/{invoice_id}/reports-json`.

**Use cases:**
- Overview of issued invoices
- Syncing invoices to an accounting tool or CRM

**Behavior notes:**
- Scope: only issued invoices whose author is the caller. Invoices created by other users are not returned, even on projects the caller owns or manages.
- `date_range` filters by the invoice's `date_add` (when the invoice draft was created), not by the dates of its work reports. Both days are inclusive: `date_range[date_to]` includes invoices created at any time that day.
- `projects_ids[]` returns the whole invoice when at least one of its work report rows belongs to one of the projects (including rows not assigned to any item).

**Parameters:**

- `date_range[date_from]` [query] (string<date>) — Invoices with `date_add` on or after this day.
- `date_range[date_to]` [query] (string<date>) — Invoices with `date_add` on or before this day (the whole day is included).
- `projects_ids[]` [query] (array<integer>)
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

## Links

### `POST /links`

**Add a link to the Files section**

`operationId`: `createLink`

Stores a link to an external document (Google Doc, Drive folder, Dropbox, OneDrive or any URL) in the project Files section — in the project root or inside a directory (`directory_uuid`). Freelo downloads nothing, it only keeps the link. Returns the created item in the same shape as an item of `GET /all-docs-and-files`.

**Use cases:**
- Making documents that live elsewhere reachable from the project
- Putting a link next to related documents in a directory

**Behavior notes:**
- `link` must be an absolute http(s) URL with a host. International domain names and diacritics are allowed and stored as sent.
- `link_type` is derived from `link` and must not be sent; sending it (like any other unknown field) returns 400.
- The link is appended at the end of its directory (`order`).
- The target directory must be active and belong to the same project, otherwise 404. A directory inside a deleted directory counts as deleted.
- Archived projects are read-only for new items — returns 403. Guest accounts have no access to the Files section — returns 403.

**Link type detection** (`link_type` is derived from `link`, never sent):

| URL | `link_type` |
|---|---|
| `docs.google.com/document/…` | `google_doc` |
| `docs.google.com/spreadsheets/…` | `google_sheet` |
| `docs.google.com/presentation/…` | `google_slide` |
| other `docs.google.com/…`, `drive.google.com/…` | `google_general` |
| `dropbox.com` and its subdomains | `dropbox` |
| `1drv.ms`, `onedrive.live.com`, `onedrive.com`, `*.sharepoint.com` | `onedrive` |
| anything else | `link` |

Google Workspace (`/a/<domain>/…`) and multi-account (`/u/<n>/…`) prefixes are ignored. Hosts match exactly or as a subdomain (`evil-dropbox.com` is a plain `link`).

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `LinkCreateRequest`

**Responses:**

- `201` — Link created _(schema: `DocsAndFilesItem`)_
- `400` — Invalid request body (including a sent `link_type`) _(schema: `ErrorResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No access to the project or its Files section, or the project is archived _(schema: `ErrorResponse`)_
- `404` — Project or directory not found _(schema: `ErrorResponse`)_

---

### `DELETE /links/{link_uuid}`

**Delete a link (soft-delete)**

`operationId`: `deleteLink`

Soft-deletes the link — it is marked deleted, not physically removed. The API cannot restore it.

**Use cases:**
- Removing a link to a document that is no longer relevant

**Behavior notes:**
- Deleting an already deleted link returns 404.
- A link inside a deleted directory counts as deleted — returns 404.
- Deleting is allowed in archived projects too.
- Guest accounts have no access to the Files section — returns 403.

**Parameters:**

- `link_uuid` [path, required] (string<uuid>)

**Responses:**

- `200` — Link deleted _(schema: `SuccessResponse`)_
- `400` — Invalid link UUID _(schema: `ErrorResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No access to the project or its Files section _(schema: `ErrorResponse`)_
- `404` — Link not found or already deleted _(schema: `ErrorResponse`)_

---

### `PATCH /links/{link_uuid}`

**Edit or move a link**

`operationId`: `editLink`

Updates only the fields present in the body. Moving = sending `directory_uuid` (`null` moves the link to the project root).

**Use cases:**
- Fixing the name, URL or note of a link
- Moving a link into the directory with related documents

**Behavior notes:**
- Changing `link` recalculates `link_type` (see `POST /links`); `link_type` itself must not be sent — returns 400.
- `note: null` removes the note. The note is sanitized like a comment.
- A link is moved within the same project only. The target directory must be active and belong to the same project, otherwise 404.
- A link inside a deleted directory counts as deleted — returns 404.
- Editing is allowed in archived projects (same as in the app). An empty body changes nothing.
- Unknown body fields are rejected with 400.

**Parameters:**

- `link_uuid` [path, required] (string<uuid>)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `LinkEditRequest`

**Responses:**

- `200` — Updated link _(schema: `DocsAndFilesItem`)_
- `400` — Invalid request body (including a sent `link_type`) _(schema: `ErrorResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No access to the project or its Files section _(schema: `ErrorResponse`)_
- `404` — Link or target directory not found _(schema: `ErrorResponse`)_

---

## Notes

### `DELETE /note/{note_id}`

**Delete a note**

`operationId`: `deleteNote`

Soft-deletes the note. It is hidden from listings but retained in the database for audit.

**Behavior notes:**
- Response returns the (now-deleted) note's state for confirmation. This is a quirk — most delete endpoints return a SuccessResponse; this one returns the Note.
- Accepts the numeric id **or** the note `uuid` (as returned by `GET /all-docs-and-files`).

**Parameters:**

- `note_id` [path, required] — Numeric note ID (`documents.id`) or note UUID (`documents.uuid`) — both are accepted in the same position. `GET /all-docs-and-files` returns only the UUID for notes.

**Responses:**

- `200` — Note deleted _(schema: `Note`)_

---

### `GET /note/{note_id}`

**Get a note detail**

`operationId`: `getNote`

Fetches a single note by ID. As with create, notes are backed by the Document entity.

**Behavior notes:**
- ACL-checked via the note's project.
- Accepts the numeric id **or** the note `uuid` (as returned by `GET /all-docs-and-files`).

**Parameters:**

- `note_id` [path, required] — Numeric note ID (`documents.id`) or note UUID (`documents.uuid`) — both are accepted in the same position. `GET /all-docs-and-files` returns only the UUID for notes.

**Responses:**

- `200` — Successful response _(schema: `Note`)_

---

### `POST /note/{note_id}`

**Edit a note**

`operationId`: `editNote`

Updates an existing note's title (`name`) and / or body (`content`).

**Behavior notes:**
- Overwrites content — there is no history / diff tracking exposed via the API.
- Accepts the numeric id **or** the note `uuid` (as returned by `GET /all-docs-and-files`).

**Content and attachments:**
| Request | Result |
|---|---|
| `name` only (no `content` key) | Only the title changes; body and attachments stay as they are. |
| `content` without `files` | The body is replaced. Inline files follow it: a file whose anchor stays is kept, a file whose anchor is removed is archived. Plain attachments are kept with their captions. |
| `content` with `files` | `files` is the **complete** list of plain attachments — attached files neither listed nor anchored in `content` are removed. Already attached files may be listed again. |
| `content` with `files: []` | The body is replaced; plain attachments are removed, files anchored in `content` stay. |
| `content: null` | The body is cleared, so its inline files are archived; plain attachments are kept without `files` and replaced with `files`. |
| `files` without `content` | Rejected with 400 — send the current `content` to keep it. |

Files can also be attached inline via `<a data-freelo-uuid="{file_uuid}">caption</a>` in `content`.
- Each uploaded file UUID can be attached **only once** and **only by the user who uploaded it**. A reused, foreign or unknown UUID (in `files` or in an inline anchor) returns **400** and nothing is saved — upload the file again via `POST /file/upload`.

**Parameters:**

- `note_id` [path, required] — Numeric note ID (`documents.id`) or note UUID (`documents.uuid`) — both are accepted in the same position. `GET /all-docs-and-files` returns only the UUID for notes.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` **required** (string)
    - `content` (string) — New body. Omit it to change only the title. Supports inline file anchors.
    - `files` (array<FileUpload>) — Complete list of the note's plain attachments; requires `content`. Omit to keep them. Inline files follow `content`.
    - `notify_author` (boolean) — When true, the authenticated caller (the action author) is kept in the notification recipients even though they triggered the action. Useful for automations acting under your own token. Only takes effect if you are otherwise a subscriber/worker/tracking user of the target.

**Responses:**

- `200` — Note updated _(schema: `Note`)_
- `400`

---

### `POST /project/{project_id}/note`

**Create a note in a project**

`operationId`: `createNote`

Creates a project-level **note** (a Document entity internally — notes and documents share the same storage and presenter). Notes are rich-text blocks attached to the project rather than to a task.

**Use cases:**
- Capturing meeting minutes on a project
- Storing shared reference docs without needing a separate doc tool

**Behavior notes (non-obvious):**
- Internally handled by `DocumentPresenter` — the `/note/*` paths are aliases of `/document/*`. The response shape is a Document. `name` maps to the note title, `content` to the body.

**Attaching files (two ways — pick one per file):**
1. **As an attachment** — list a file uploaded via `POST /file/upload` in `files` (`{ "uuid": "…", "caption": "…" }`), or let the server download it with `{ "download_url": "…", "filename": "…" }`. `content` may be omitted when you only attach files.
2. **Inline in the body** — embed `<a data-freelo-uuid="{file_uuid}">caption</a>` in `content`; the file is attached automatically.
- Each uploaded file UUID can be attached **only once** and **only by the user who uploaded it**. A reused, foreign or unknown UUID (in `files` or in an inline anchor) returns **400** and nothing is saved — upload the file again via `POST /file/upload`.

**Parameters:**

- `project_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` **required** (string)
    - `content` (string) — Note body (HTML / plain text). Supports inline file anchors `<a data-freelo-uuid="{file_uuid}">caption</a>`.
    - `files` (array<FileUpload>) — Files to attach to the note. Use one mechanism per file — do not also embed the same UUID in `content`.

**Responses:**

- `200` — Note created _(schema: `Note`)_
- `400`

---

## Notifications

### `GET /all-notifications`

**Get my notifications (paginated, filterable)**

`operationId`: `getAllNotifications`

Paginated list of notifications addressed to the authenticated caller.

**Use cases:**
- Rendering the notifications dropdown
- Digest / email summaries
- Integrations that mirror Freelo activity into Slack / Teams

**Behavior notes:**
- Notifications are **always scoped to the caller** — there is no way to read another user's notifications through this endpoint.
- `users_ids[]` filters by **authors** of the notification-triggering events, not recipients.
- `teams_uuids[]` filters by the team context of the notification (e.g. all notifications from Team X).
- `is_only_unread=1` is useful for badge counters.
- Default order: `date_add desc` (newest first).

**Parameters:**

- `projects_ids[]` [query] (array<integer>)
- `users_ids[]` [query] (array<integer>) — Authors of notifications
- `teams_uuids[]` [query] (array<string<uuid>>)
- `order` [query] (string enum: asc|desc)
- `notifications_types[]` [query] (array<string>)
- `is_only_unread` [query] (integer enum: 0|1) — Only return unread notifications. Pass `1` to enable, `0` to disable — string values like `true`/`false` are not accepted and silently fall back to the default.
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

### `POST /notification/{notification_id}/mark-as-read`

**Mark a notification as read**

`operationId`: `markNotificationAsRead`

Marks a single notification (addressed to the caller) as read.

**Use cases:**
- Acknowledging an item from the bell dropdown
- Auto-read flow in an integration when a user interacts with the linked entity

**Behavior notes:**
- Idempotent — calling on an already-read notification returns 200.
- 404 if the notification does not exist **or** does not belong to the caller.

**Parameters:**

- `notification_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /notification/{notification_id}/mark-as-unread`

**Mark a notification as unread**

`operationId`: `markNotificationAsUnread`

Reverts a previous "read" on a notification — re-surfaces it in the unread feed.

**Use cases:**
- Restoring a notification the user wants to revisit
- Bulk "unread" automation after a snooze

**Behavior notes:**
- Idempotent; 404 if notification does not belong to caller.

**Parameters:**

- `notification_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

## Pinned Items

### `DELETE /pinned-item/{pinned_item_id}`

**Delete pinned item**

`operationId`: `deletePinnedItem`

Removes a single pinned item from its project. The underlying target (task / document / file / link) is **not** affected — only the pin is deleted.

**Use cases:**
- Un-pinning outdated references
- Cleanup flows after a resource was moved / renamed

**Behavior notes:**
- ACL: the caller must have rights to modify pinned items in the owning project (usually worker+).
- Returns 404 if the pinned item does not exist or the caller has no access to its project.

**Parameters:**

- `pinned_item_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /project/{project_id}/pinned-items`

**Get pinned items of project**

`operationId`: `getPinnedItems`

Returns all pinned items (pinned links, tasks, documents, files, project-links, directories) attached to the given project, filtered by the caller's ACL.

**Use cases:**
- Rendering the "pinned" sidebar of a project detail page
- Exporting quick-access resources for reporting / documentation

**Behavior notes:**
- The result is an ACL-filtered list — pinned items whose target (a file, a task, a document) the caller cannot see are omitted silently.
- The response is a flat array, not paginated.

**Parameters:**

- `project_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `array<PinnedItem>`)_

---

### `POST /project/{project_id}/pinned-items`

**Pin an external link to project**

`operationId`: `pinItemToProject`

Pins a user-supplied external URL to the project. The returned item is either the newly created pin or — if an equivalent internal pin (same task / document / file / project-link / directory) already exists — the pre-existing one.

**Use cases:**
- Quick-attach of reference material (spec doc, drive link) to a project
- Programmatic pinning from integrations (e.g. Slack → Freelo bot)

**Behavior notes (non-obvious):**
- The endpoint accepts an **external link** (schema shown here), but in the internal code path it is a dispatcher: if the URL is recognized as an internal Freelo resource (task, document, file, project-link, project-directory), the PinnedItemCreator performs a **fetch-or-create** — returning the existing internal pin if one already exists for that target, instead of creating a duplicate. So a `POST` with the same internal resource is idempotent.
- For purely external URLs, each POST creates a new row even if the same URL was pinned before.
- `title` is optional; when omitted the server derives a display name from the link target.

**Parameters:**

- `project_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `link` **required** (string<uri>) — Full URL to pin. If the URL matches an internal Freelo resource, the endpoint is idempotent (see description).
    - `title` (string) — Optional display label. If omitted, a default is derived from the target.

**Responses:**

- `200` — Item pinned _(schema: `PinnedItem`)_

---

## Project Labels

### `POST /project-labels/add-to-project/{projectId}`

**Attach label to project (fetch-or-create)**

`operationId`: `addProjectLabelToProject`

Attaches a project label to the given project. The request body selects the label in **one of two mutually exclusive modes**:

1. **By ID** — pass `id` of an existing label. In this mode `name`, `color` and `is_private` are **ignored** (even if sent).
2. **By data** — pass `name` + `is_private` (and optionally `color`). The server looks up an existing label owned by the correct user with the same data and re-uses it; if none exists, it **creates a new label** and attaches it.

> Non-standard behavior: the presence of `id` completely overrides the other fields. Sending `{id: 123, name: "typo", color: "#ff0000"}` will attach label 123 and silently ignore the name/color. If you want a new label with a specific name, omit `id`.

**Use cases:**
- Organizing projects by client / status / priority using a shared label
- Bulk-tagging projects during an import

**Behavior notes:**
- Attaching a label that is already on the project swallows the `UniqueConstraintViolationException` and returns 200 (idempotent).
- ACL: private labels can only be attached by their owner; public labels require the caller to be a project manager of the target project.

**Parameters:**

- `projectId` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` (string) — Label name. Used only when `id` is omitted.
    - `color` (string) — Hex color or named color from the server enum. Used only when `id` is omitted.
    - `is_private` (boolean) — Whether the label is private to its owner. Used only when `id` is omitted. Required in data mode.
    - `id` (integer) — ID of an existing label. When present, `name`/`color`/`is_private` are ignored.

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /project-labels/find-available`

**Get project labels usable by caller**

`operationId`: `findAvailableProjectLabels`

Returns all project labels (tags) the authenticated user can assign — their own private labels plus public labels from projects they participate in.

**Use cases:**
- Populating a label picker before calling `/project-labels/add-to-project/{projectId}`
- Showing the caller which labels already exist so they don't create a duplicate

**Behavior notes:**
- Response field is `labels` — an array. The tag's `tag` entity property is exposed as `name` in API shape (the TagNameKeyReplacer maps it).

**Responses:**

- `200` — Successful response

---

### `POST /project-labels/remove-from-project/{projectId}`

**Detach label from project**

`operationId`: `removeProjectLabelFromProject`

Detaches a label from a single project. The label itself continues to exist and remains attached to other projects.

**Use cases:**
- Re-categorizing a project without deleting the label from the workspace
- Bulk cleanup of mis-applied labels

**Behavior notes (non-obvious):**
- Request body follows the same two-mode rule as `/add-to-project`: if `id` is present, `name`/`color`/`is_private` are **ignored**; otherwise the server looks the label up by data (name + is_private + owner).
- In data mode (no `id`), the label is matched by owner + data; in ID mode, any referenced label is targeted.
- If the label is not attached to the project, `ITagForRemoveFromProjectFetcher` throws `NotFoundException` → HTTP 404.

**Parameters:**

- `projectId` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` (string)
    - `color` (string)
    - `is_private` (boolean)
    - `id` (integer) — ID of the label to detach. When present, `name`/`color`/`is_private` are ignored.

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `DELETE /project-labels/{labelId}`

**Delete project label (global)**

`operationId`: `deleteProjectLabel`

Removes the label entirely — it is detached from all projects it was attached to and the tag entity itself is deleted.

**Use cases:**
- Cleaning up unused / obsolete labels
- Consolidating duplicates (delete one, re-attach projects to the other)

**Behavior notes:**
- This is a **hard delete of the global label**, not a "detach from one project". To just unlink a label from a single project use `POST /project-labels/remove-from-project/{projectId}`.
- ACL applies: only the owner of a private label (or a user passing `IProjectTagAclChecker`) can delete it.

**Parameters:**

- `labelId` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /project-labels/{labelId}`

**Edit project label**

`operationId`: `editProjectLabel`

Updates an existing project label identified by path parameter `labelId`. Renames it, changes its color, and/or toggles private/public visibility.

**Use cases:**
- Recoloring / renaming a label across all projects that use it
- Flipping a label from private (owner-only) to public once a team is ready to share it

**Behavior notes:**
- The label is global — the edit propagates to **every project** where the label is attached.
- ACL: only the label's owner (or a user passing the `IProjectTagAclChecker`) may edit private labels. Editing public labels requires the relevant project-manager permission.
- All fields in the body are optional; omit a field to leave it unchanged.

**Parameters:**

- `labelId` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` (string)
    - `color` (string)
    - `is_private` (boolean)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

## Project files

### `POST /project-files`

**Upload a file into the Files section (multipart)**

`operationId`: `createProjectFile`

**Stores the file in the project's Files section** (optionally in a directory). The file appears in `GET /all-docs-and-files`. Returns the created item in the same shape as an item of `GET /all-docs-and-files`.

**Not for comment attachments — use `POST /file/upload` for that.**

**Use cases:**
- Keeping a document with the project instead of an e-mail or a shared drive
- Uploading straight into a directory (`directory_uuid`) without moving the file afterwards

**Behavior notes:**
- Max file size is 1945 MiB. An empty file returns 400.
- The file name may have at most 255 bytes and its extension at most 16 bytes, otherwise 400.
- `original_filename` is the file name exactly as sent by the client. `caption` defaults to it; a caption is at most 90 characters (a longer default is shortened, a longer sent caption returns 400). `name` is the caption.
- `filename` is the internal storage name.
- Empty form fields count as not sent (`directory_uuid=""` = project root).
- The target directory must be active and belong to the project, otherwise 404. A directory inside a deleted directory counts as deleted.
- Archived projects are read-only for new items — returns 403. Guest accounts have no access to the Files section — returns 403.
- Invalid input returns 400 before any access check (403/404).
- Unknown form fields are rejected with 400.

**Request body:**

_Request body (required)_

- Content-Type: `multipart/form-data`
- Schema: `object`
- Properties:
    - `file` **required** (string<binary>)
    - `project_id` **required** (integer)
    - `directory_uuid` (string<uuid>) — Target directory; empty or missing = project root.
    - `caption` (string) — Defaults to the uploaded file name.
    - `note` (string)
    - `color` (string enum: #77787a|#15acc0|#367fee|#10aa40|#f2830b|#ca3e99|#9235e4|#e9483a|#ffffff|#e3b51e)

**Responses:**

- `201` — File stored in the Files section _(schema: `DocsAndFilesItem`)_
- `400` — Missing, empty or too large file, or invalid form fields _(schema: `ErrorResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No access to the project or its Files section, or the project is archived _(schema: `ErrorResponse`)_
- `404` — Project or target directory not found _(schema: `ErrorResponse`)_

---

### `DELETE /project-files/{file_uuid}`

**Delete a file of the Files section**

`operationId`: `deleteProjectFile`

Permanently deletes the file from the Files section. This cannot be undone via the API.

**Behavior notes:**
- Only files of the Files section are accepted — an attachment of a task, task comment, note or file or link discussion, or a temporary upload, returns 404. A file inside a deleted directory counts as deleted (404).
- Deleting an already deleted file returns 404.
- Allowed in archived projects. Guest accounts have no access to the Files section — returns 403.

**Parameters:**

- `file_uuid` [path, required] (string<uuid>)

**Responses:**

- `200` — File deleted _(schema: `SuccessResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No access to the project or its Files section _(schema: `ErrorResponse`)_
- `404` — File not found _(schema: `ErrorResponse`)_

---

### `PATCH /project-files/{file_uuid}`

**Edit a file of the Files section**

`operationId`: `editProjectFile`

Changes the caption, note or colour of a file in the project Files section, or moves it to another directory of the same project. The file content stays as it is.

**Behavior notes:**
- Missing fields stay unchanged; `{}` returns the current state. `"note": null` removes the note.
- `"directory_uuid": null` moves the file to the project root. Moving is limited to the file's project.
- Only files of the Files section are accepted — an attachment of a task, task comment, note or file or link discussion, or a temporary upload, returns 404. A file inside a deleted directory counts as deleted (404).
- The target directory must be active and belong to the project, otherwise 404.
- Guest accounts have no access to the Files section — returns 403.
- Allowed in archived projects, same as in the app.
- Unknown body fields are rejected with 400.

**Parameters:**

- `file_uuid` [path, required] (string<uuid>)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `ProjectFileEditRequest`

**Responses:**

- `200` — File edited _(schema: `DocsAndFilesItem`)_
- `400` — Invalid request body _(schema: `ErrorResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No access to the project or its Files section _(schema: `ErrorResponse`)_
- `404` — File or target directory not found _(schema: `ErrorResponse`)_

---

## Projects

### `GET /all-projects`

**Get all accessible projects (owned + invited)**

`operationId`: `getAllProjects`

Paginated collection of all projects the authenticated user can see — both owned and those they were invited to, filtered by state and tag.

**Use cases:**
- Primary project list for end-user UI where both owned and invited projects are shown
- Backfills / syncing to external systems that need every project regardless of ownership
- Narrow search by state (active / archived / template) combined with tag and owner filters

**Behavior notes:**
- Pagination is **required** for large accounts — use `p` (or its alias `page`); page size is fixed server-side.
- `states_ids[]` accepts any combination of `1=active`, `2=archived`, `3=template`. When omitted, the server applies a default (typically active only) — always pass it explicitly if you need archived/templates.
- `tags[]` matches any of the specified tags; pass the literal string `"without"` to get projects **without** any tag (this is a magic value, not a real tag name).
- `users_ids[]` filters by project **owner** only, not by workers.
- Default ordering is `date_add asc`.

**Parameters:**

- `order_by` [query] (string enum: name|date_add|date_edited_at)
- `order` [query] (string enum: asc|desc)
- `tags[]` [query] (array<string>) — Filter by tags. Use "without" to get projects without tags.
- `states_ids[]` [query] (array<integer enum: 1|2|3>) — Project states: 1=active, 2=archived, 3=template
- `users_ids[]` [query] (array<integer>) — Filter by project owner IDs
- `created_in_range[date_from]` [query] (string<date>)
- `created_in_range[date_to]` [query] (string<date>)
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

### `GET /archived-projects`

**Get archived projects**

`operationId`: `getArchivedProjects`

Paginated list of projects the authenticated user can see that are in the **archived** state.

**Use cases:**
- Archive browser UI (read-only view of finished work)
- Exporting historical project data for reporting / accounting
- Restoring an archived project — find its ID here, then call `POST /project/{id}/activate`

**Behavior notes:**
- Includes both owned and invited archived projects.
- Each project comes with its tasklists embedded (active and archived tasklists alike — the project's archived state does not restrict the embedded tasklists).
- Only pagination parameters are accepted.

**Parameters:**

- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

### `GET /invited-projects`

**Get projects where I am a worker (not owner)**

`operationId`: `getInvitedProjects`

Paginated list of active projects where the authenticated user is a worker — i.e. they were **invited** to the project, not its owner. Each project includes its active tasklists.

**Use cases:**
- "Projects shared with me" view, separating them from my own projects
- Freelancer dashboards that show only client work
- Cross-account collaboration views

**Behavior notes:**
- Returns only **active** projects. Archived invited projects do not appear here.
- `minutes` and `cost` of the project and its tasklists depend on the caller: the project owner and commanders get the total of all work reports; other users get the sum of their own work reports and the reports shared with them; users not allowed to see work reports (e.g. guests) get `0`. For a caller who is not a commander, the project values are the sum of the returned tasklists.
- Ordering and filtering parameters are **not** accepted — only pagination.

**Parameters:**

- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

### `POST /project/create-from-template/{template_id}`

**Create project from a template**

`operationId`: `createProjectFromTemplate`

Clones a project template (state_id=3) into a brand-new active project, copying its tasklists, tasks, subtasks, and optionally shifting floating due-dates based on `preset_date_from`.

**Use cases:**
- Spinning up a standardized client-onboarding project
- Mass-provisioning projects from a shared blueprint
- Kick-starting recurring engagements

**Behavior notes (non-obvious):**
- `currency_iso` is optional — if omitted, the new project takes the template's currency. A project's currency cannot be changed later.
- `project_owner_id` defaults to the authenticated caller if not provided. The user must be owner-eligible; otherwise `400 InvalidArgumentException`.
- `preset_date_from` anchors every due date of the template's tasks: each moves by its offset from the task's creation date. There are no fixed dates. If omitted, dates are anchored to today.
- `layout` (top-level) sets the new project's default view. If omitted, the template's view is kept.
- `users_ids` is a list of users **from the template's member list** you want to carry over as invitees; IDs of anyone else are silently ignored. `invite_all_workers: true` invites every template member (ignored when `users_ids` is given). The author and the owner are always members.
- `name` defaults to the template's name (often with a suffix applied in front-end flows) — pass it to override.

**Parameters:**

- `template_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` (string)
    - `project_owner_id` (integer)
    - `currency_iso` (string enum: CZK|EUR|USD) — Currency of the new project (default the template's); cannot be changed later
    - `preset_date_from` (string<date>) — Date the template's task due dates are anchored to (default today)
    - `layout` (string enum: rows|kanban|table|timeline|mind_map) — Default view of the new project (default the template's)
    - `users_ids` (array<integer>) — Template members to invite
    - `invite_all_workers` (boolean) — Invite every template member (ignored when users_ids is given)

**Responses:**

- `200` — Project created from template

---

### `DELETE /project/{project_id}`

**Delete project (soft-delete)**

`operationId`: `deleteProject`

Marks the project as deleted. The project disappears from all listings, but is retained in the database.

**Use cases:**
- Removing a test / mistakenly-created project
- Permanent cleanup when archiving is not enough (e.g. client contract terminated)

**Behavior notes:**
- This is a **soft-delete** — the project row stays, but `deletedAt` is set. `POST /project/{id}/activate` restores it (the activate endpoint un-archives and un-deletes).
- Side effects: cascades to tasks/tasklists that inherit the deletion; running timetrackings may be stopped server-side; webhooks fire.
- Requires the caller to have project delete permissions (usually owner / commander).

**Parameters:**

- `project_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /project/{project_id}`

**Get project detail**

`operationId`: `getProject`

Returns full detail of a single project — metadata, tasklists (filtered by caller's ACL), date-edited timestamp, the caller's hourly rate on the project, and current budget / spent totals.

**Use cases:**
- Opening the project detail page in a UI
- Pulling budget vs. spent numbers for reporting
- Retrieving the list of tasklists the caller can see before drilling into tasks

**Behavior notes:**
- Embedded tasklists respect the caller's ACL (tasklists the caller is not authorized for are filtered out).
- Budget / spent numbers are computed on the fly for the **calling** user's view — different users may see different totals depending on their hourly rates and worker relationships.
- Works for any project state (active, archived, template) as long as the caller has access.

**Parameters:**

- `project_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `ProjectDetail`)_

---

### `PATCH /project/{project_id}`

**Update project**

`operationId`: `updateProject`

Partially updates a project's name and/or deadline. Only fields present in the body are
changed; an omitted field is left unchanged; `due_date: null` clears the deadline.
Any other field in the body is ignored.

Name and deadline are the only editable fields — project owner and currency cannot be
changed via the API (use the Freelo app). Only the project owner or a project commander
may edit; for everyone else the project is indistinguishable from a non-existent one
and the response is `404`.

**Parameters:**

- `project_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` (string)
    - `due_date` (string<date>) — Project deadline as a calendar date (`YYYY-MM-DD`). The project deadline has no time-of-day component.

**Responses:**

- `200` — Project updated _(schema: `ProjectMutationResult`)_
- `400` — Malformed `due_date` or invalid `name`
- `404` — Project does not exist, or the caller is neither its owner nor a commander

---

### `POST /project/{project_id}/activate`

**Activate (unarchive / undelete) project**

`operationId`: `activateProject`

Restores a project into the **active** state. Works as a single entry point for both "unarchive" and "undelete".

**Use cases:**
- Re-opening an archived project for follow-up work
- Recovering a project that was soft-deleted by mistake

**Behavior notes (non-obvious):**
- The endpoint inspects the project's current state and performs the appropriate transition: if archived → unarchive; if deleted → undelete; otherwise no-op returning 200.
- Can fail with `PlanExceededException` — restoring a project counts against the caller's plan limits and may be refused if the plan is already at its project cap.
- Requires project-admin permission.

**Parameters:**

- `project_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /project/{project_id}/archive`

**Archive project**

`operationId`: `archiveProject`

Moves an active project into the **archived** state (state_id=2). Archived projects are hidden from the default lists but are still readable and can be reactivated via `POST /project/{id}/activate`.

**Use cases:**
- Completing a client engagement and removing it from active views
- Freezing a project at year-end without losing data

**Behavior notes:**
- No request body is expected.
- Archiving is idempotent: calling it on an already archived project succeeds (200) without side effects.
- Archiving **does not** stop running timetrackings automatically — check timetracking state separately if needed.
- Requires project-admin level permission (owner / commander).

**Parameters:**

- `project_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /project/{project_id}/budget`

**Get project budget state**

`operationId`: `getProjectBudget`

Returns the current budget state for a project: the configured settings plus consumption
and remaining values for both money and time.

Only the project owner and project commanders may read the budget.

**Parameters:**

- `project_id` [path, required] (integer)

**Responses:**

- `200` — Current budget state _(schema: `ProjectBudgetState`)_

---

### `POST /project/{project_id}/budget`

**Set or change project budget**

`operationId`: `updateProjectBudget`

Sets or changes the project budget (amount, time budget, recurrence and reset day/interval).

To **cancel** the budget, send `budget: null` and `minutes_budget: 0` (with `is_recurrent: false`) — it resets to empty/zero.

Only the project owner and project commanders may change the budget.

**Parameters:**

- `project_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `ProjectBudgetSettingsInput`

**Responses:**

- `200` — Updated budget state _(schema: `ProjectBudgetState`)_

---

### `POST /project/{project_id}/budget/reset`

**Reset project budget**

`operationId`: `resetProjectBudget`

Resets the project budget now: snapshots the current period into budget history and zeroes
consumption. Returns the budget state after the reset.

When nothing has been consumed yet (no tracked time and no cost), the reset is a no-op: no
history entry is written and `next_reset_date` of a recurrent budget is left unchanged. The
endpoint still responds `200` with the current budget state.

Only the project owner and project commanders may reset the budget.

**Parameters:**

- `project_id` [path, required] (integer)

**Responses:**

- `200` — Budget state after reset _(schema: `ProjectBudgetState`)_

---

### `POST /project/{project_id}/remove-workers/by-emails`

**Remove workers from project by email**

`operationId`: `removeProjectWorkersByEmails`

Same behavior as `/remove-workers/by-ids`, but the caller references workers by their email instead of user ID. Useful when IDs are not available (e.g. integration receives emails from CRM).

**Use cases:**
- Removing invited externals by their email address
- Integrations that sync membership with email-based identity sources

**Behavior notes:**
- Every email **must** belong to a user currently in the project — otherwise the request fails (pre-check via `IProjectWorkersByEmailChecker`). No partial success.
- Emails are resolved to user IDs server-side and then the ID-based ACL check is run. Same "owner cannot be removed" rule applies.

**Parameters:**

- `project_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `users_emails` **required** (array<string<email>>)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /project/{project_id}/remove-workers/by-ids`

**Remove workers from project by user IDs**

`operationId`: `removeProjectWorkersByIds`

Removes one or more users (by their internal user IDs) from the project's worker list.

**Use cases:**
- Off-boarding teammates from a specific project
- Cleaning up external collaborators after an engagement ends
- Batch deprovisioning as part of automated HR flows

**Behavior notes:**
- All given IDs are checked at once by the remove-workers ACL checker — if the caller lacks rights to remove any single user, the whole request fails (no partial removal).
- The project **owner** cannot be removed via this endpoint; attempting to do so results in an error.
- Removing a user also cleans up their task assignments and ACL tasklists in this project.

**Parameters:**

- `project_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `users_ids` **required** (array<integer>)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /project/{project_id}/workers`

**Get project workers**

`operationId`: `getProjectWorkers`

Paginated list of all users (workers + owner + guests) assigned to the given project.

**Use cases:**
- Worker picker when assigning tasks / time estimates / work reports
- Validating that an email is already a member before calling `POST /users/manage-workers`
- Audit / export of project membership

**Behavior notes:**
- Returns basic user data only — it is **not** filtered by ACL-tasklist membership (a worker assigned only to some tasklists still appears in the full list).
- Deleted (former) workers do not appear.
- `hour_rate` is the worker's hourly rate in this project. The project owner and commanders see every
  worker's rate; other callers see only their own and `null` for everyone else.

**Parameters:**

- `project_id` [path, required] (integer)
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

### `POST /project/{project_id}/workers/{user_id}/hour-rate`

**Set project worker hour rate**

`operationId`: `setProjectWorkerHourRate`

Sets, locks or removes the hourly rate of one user in one project — the same setting as the hourly rate
field and the "user cannot change it" checkbox in the project's Users section.

**Use cases:**
- Setting rates for project members without clicking through every project and user in the UI

**Behavior notes:**
- The rate is stored in the **project currency**; `hour_rate` is in minor currency units (`150000` = 1500.00).
- Send `hour_rate: null` to remove the rate; this also removes the lock. `is_fixed: true` together with
  `hour_rate: null` is rejected with 400.
- `is_fixed` is optional. When omitted, the current lock is kept (`false` for a user without a rate).
- The rate applies **only to future work reports**. Existing work reports keep their stored cost and are
  not recalculated — use `POST /work-reports/{work_report_id}` to change them.
- Only the project owner and project commanders may set rates. A commander cannot change the owner's rate.
- The user must already be a member of the project; no membership is created.

**Parameters:**

- `project_id` [path, required] (integer)
- `user_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `hour_rate` **required** () — Amount in minor currency units of the project currency (`150000` = 1500.00), or `null` to remove the rate.
    - `is_fixed` (boolean) — When `true`, the user cannot change the rate themselves.

**Responses:**

- `200` — Hour rate after the change
- `400` — Invalid `hour_rate` (negative, not a whole number of minor units, missing), invalid `is_fixed`, `is_fixed: true` with `hour_rate: null`, or the user is not a member of the project
- `403` — The caller is not the project owner or a project commander, or a commander tried to change the owner's rate
- `404` — Project not found or not visible to the caller, or the user does not exist

---

### `GET /projects`

**Get own active projects**

`operationId`: `getProjects`

Returns active projects **owned** by the authenticated user (not projects they were only invited to), each with its active tasklists eagerly loaded.

**Use cases:**
- Primary project picker in dashboards / onboarding — show projects the user owns and manages
- Populating a "my projects" widget without paging (this endpoint is **not** paginated)
- Bulk tooling that needs owner-scoped projects before branching into tasklists

**Behavior notes:**
- Scope is owner-only. Projects where the user is only a worker / guest are **not** returned — use `GET /all-projects` or `GET /invited-projects` for those.
- Filters only projects in the **active** state (state_id=1). Archived / template projects are excluded — use `/archived-projects` or `/template-projects`.
- Response is a flat array (not paginated). For large accounts consider `GET /all-projects` with paging.
- Tasklists embedded in each project also include only active tasklists.

**Parameters:**

- `order_by` [query] (string enum: name|date_add|date_edited_at) — Order column
- `order` [query] (string enum: asc|desc) — Order direction

**Responses:**

- `200` — Successful response _(schema: `array<ProjectWithTasklists>`)_

---

### `POST /projects`

**Create project**

`operationId`: `createProject`

Creates a new active project. The authenticated user becomes the project **author** automatically. If `project_owner_id` is omitted, the author is also the owner; otherwise the referenced user must already exist.

**Use cases:**
- Provisioning a new project from an integration (e.g. after a deal closes in CRM)
- Bulk-creating projects when onboarding a client
- Delegating ownership: the API caller creates the project and immediately assigns a different owner via `project_owner_id`

**Side effects:**
- Business-account captains are auto-invited as commanders/workers (via `BusinessAccountCaptainProjectInviter`).
- Emits `project_owner_assigner` and `project_commander_promote` events (webhooks, notifications).
- If `project_owner_id` does not map to an owner-eligible user, the request fails with `400` (`project_owner_id X is not valid`) — the business rule is enforced by `IProjectCreator`.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` **required** (string)
    - `currency_iso` **required** (string enum: CZK|EUR|USD) — Currency used for budgets and invoicing in this project. Cannot be changed afterwards.
    - `due_date` (string<date>) — Project deadline as a calendar date (`YYYY-MM-DD`). The project deadline has no time-of-day component.
    - `project_owner_id` (integer) — ID of user assigned as owner. Must be an owner-eligible user in the caller's account. If omitted, the authenticated caller becomes the owner.
    - `color` (string enum: #77787a|#15acc0|#367fee|#10aa40|#f2830b|#ca3e99|#9235e4|#e9483a|#e3b51e) — Project color (hex, case-insensitive). A value outside the palette fails with `400`. The legacy `#ffffff` is still accepted and stored as the default gray.
    - `icon` (string enum: folder-simple|star-four|book|nut|spade|club|diamond|heart|shield|cactus|ghost|fire-simple|lightning|moon|rocket-launch|sailboat|yin-yang|lightbulb|first-aid|balloon|gavel|clover|hexagon|map-pin|atom|avocado|butterfly) — Project icon name. A value outside the list fails with `400`.

**Responses:**

- `200` — Project created _(schema: `ProjectMutationResult`)_

---

### `GET /template-projects`

**Get project templates**

`operationId`: `getTemplateProjects`

Paginated list of **project templates** (projects in state 3 — template) the caller can use as a source for new projects via `POST /project/create-from-template/{template_id}`.

**Use cases:**
- Populating a "create from template" picker in a client UI
- Syncing templates to an external project-provisioning tool
- Reporting on which template tags are in use

**Behavior notes:**
- The returned templates can be picked for copying regardless of whether the caller owns them, as long as they have view access.
- `users_ids[]` filters by template **owner**, not by invitees.
- Default order: `date_add asc`.

**Parameters:**

- `order_by` [query] (string enum: name|date_add|date_edited_at)
- `order` [query] (string enum: asc|desc)
- `tags[]` [query] (array<string>)
- `users_ids[]` [query] (array<integer>)
- `created_in_range[date_from]` [query] (string<date>)
- `created_in_range[date_to]` [query] (string<date>)
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

### `GET /user/{user_id}/all-projects`

**Get projects of another user**

`operationId`: `getUserProjects`

Paginated list of projects where the given `user_id` is the **owner**, intersected with what the caller has permission to see.

**Use cases:**
- Viewing teammate's workload before reassigning tasks
- HR / PM views showing all projects a specific person owns
- Filtering projects by owner in cross-functional reporting

**Behavior notes:**
- The caller sees only projects they themselves have access to — if the target user owns projects the caller can't see, they are silently omitted.
- `states_ids[]` combines states (1=active, 2=archived, 3=template). Omitting returns the server default.
- Default order: `date_add desc` (newest first).

**Parameters:**

- `user_id` [path, required] (integer)
- `states_ids[]` [query] (array<integer enum: 1|2|3>) — States: 1=active, 2=archived, 3=template. **Planned:** any other state is silently dropped today (with none left the default active + template applies); it will return `400`.
- `order_by` [query] (string enum: name|date_add|date_edited_at)
- `order` [query] (string enum: asc|desc)
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

## Search

### `POST /search`

**Fulltext search across Freelo (Elasticsearch)**

`operationId`: `search`

Unified fulltext search powered by Elasticsearch. Combines a required text query with a rich set of filters: entity-type scope, structural narrowing (projects / tasklists / tasks / authors / workers), state, subtask flag, due-date range and sorting.

## What you can filter on

| Filter | Type | Effect |
| --- | --- | --- |
| `search_query` | string | Required fulltext query (2–200 chars after trim). Wrap a fragment in **double quotes** for an ordered exact-match phrase, e.g. `"sentry issue 123"`. |
| `entity_type` | string | Narrow to **one** entity category. See **Entity types** table below. |
| `exclude_entity_types` | array of string | Exclude one or more categories. Same value set as `entity_type`. Useful e.g. to search everything *except* comments. |
| `state_ids` | array of string | Restrict by lifecycle state. Defaults to `["active"]` — pass explicit values to also get archived / finished / template results. See **State IDs** table below. |
| `projects_ids` | array of int | Only hits inside (or attached to) these projects. |
| `tasklists_ids` | array of int | Only hits inside (or attached to) these tasklists. |
| `tasks_ids` | array of int | Only hits inside (or attached to) these tasks (e.g. comments / files of a given task). |
| `authors_ids` | array of int | Filter by author/creator (`entityOwner`). |
| `workers_ids` | array of int | Filter by assignee. Meaningful for tasks/subtasks only. |
| `is_subtask` | bool | When `true`, restricts to smart-subtask documents (subtasks, checklist items and comments under a subtask). Default `false`. |
| `due_date.date_from` / `due_date.date_to` | date (`YYYY-MM-DD`) | Restrict by due-date range. At least one of the two must be set when the `due_date` object is provided. |
| `sort` | object | Optional `{ order_by, order }`. Only sort field currently supported is `last_updated`; `order` is `asc` or `desc`. Omitting `sort` returns results by relevance score. |
| `lang` | string | Language used for the Elasticsearch analyzer / stemmer. `cs_cz` (default) or `en_us`. |
| `page` / `limit` | int | Pagination — `page` is zero-based; `limit` default `100`. |

## Entity types (`entity_type` / `exclude_entity_types`)

The seven accepted input values expand to one or more underlying Elasticsearch document types.

| Input value | Matches ES document types |
| --- | --- |
| `task` | `task` (top-level tasks only — excludes smart subtasks) |
| `subtask` | smart subtasks (`task` with `isSmart=true`) **and** `taskcheck` (checklist items) |
| `taskcheck` | `taskcheck` (checklist items only) |
| `project` | `project` |
| `tasklist` | `tasklist` |
| `file` | `file`, `link`, `note` |
| `comment` | `task_comment`, `note_comment`, `file_comment`, `link_comment` |


## State IDs

| Value | Meaning |
| --- | --- |
| `active` | Default — open / in-progress tasks, active projects/tasklists. |
| `finished` | Tasks closed via *Finish*. |
| `archived` | Archived projects / tasklists. |
| `archived_finished` / `archived_unfinished` | Sub-states of archived for finer reporting. |
| `template` | Project / tasklist templates only. |
| `not_template` | Everything except templates. |

State filtering also shapes which **parent entities** are required/forbidden — e.g. `["archived"]` forces results to belong to an archived project/tasklist; `["template"]` restricts to template projects/tasklists.

## Use cases

- Global search bar in the UI
- Content-discovery integrations ("find comments about Sentry issue 123")
- Reporting that starts from a text query ("find all tasks mentioning keyword X in last quarter")
- "Search everywhere except comments" — `exclude_entity_types: ["comment"]`
- "Find checklist items in this project" — `entity_type: "taskcheck"` + `projects_ids`

## Behavior notes (non-obvious)

- `POST` method despite being a read — request body is JSON because filters are too complex for query strings.
- `search_query` is **required** (2–200 chars after trim). Passing only filters without a text query is not supported here — use tag-specific list endpoints (e.g. `/all-tasks`) for filter-only queries.
- ACL-filtered — Elasticsearch returns only documents the caller can read based on project membership.
- Query length over 200 chars → `400` with a user-visible message (`ElasticsearchQueryLengthExceededException`).
- Unknown `entity_type` / `exclude_entity_types` / `lang` value → `400` with a user-visible message listing accepted values.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `search_query` **required** (string) — Fulltext query (2–200 chars after trimming). Double-quoted fragments are matched as ordered exact phrases; the rest as loose terms.
    - `entity_type` (string enum: task|subtask|taskcheck|project|tasklist|file|comment) — Narrow to a single category. See the **Entity types** table in the endpoint description for the underlying ES document types each value maps to. Omit for mixed results.
    - `exclude_entity_types` (array<string enum: task|subtask|taskcheck|project|tasklist|file|comment>) — Exclude one or more categories (same vocabulary as `entity_type`).
    - `state_ids` (array<string enum: active|archived|finished|template|not_template|archived_finished|archived_unfinished>) — Lifecycle states to include. Defaults to `["active"]` if omitted or empty.
    - `projects_ids` (array<integer>) — Restrict to these projects (or to documents attached to them).
    - `tasklists_ids` (array<integer>) — Restrict to these tasklists (or to documents attached to them).
    - `tasks_ids` (array<integer>) — Restrict to these tasks (or to documents attached to them — e.g. comments / files of the listed tasks).
    - `authors_ids` (array<integer>) — Filter by author (entity owner) user IDs.
    - `workers_ids` (array<integer>) — Filter by assignee user IDs. Meaningful for tasks / subtasks.
    - `is_subtask` (boolean) — When `true`, restrict to smart-subtask documents (subtasks, checklist items and their comments).
    - `due_date` (object) — Due-date range. At least one of `date_from` / `date_to` must be set when this object is present.
    - `sort` (object) — Optional sort. Omit for relevance-score ordering.
    - `lang` (string enum: cs_cz|en_us) — Language used by the Elasticsearch analyzer / stemmer.
    - `page` (integer) — Zero-based page index.
    - `limit` (integer) — Page size.

**Responses:**

- `200` — Search results

---

## States

### `GET /states`

**List all state definitions (active/archived/template/deleted…)**

`operationId`: `getAllStates`

Returns the reference list of entity states used across Freelo (projects, tasks, tasklists) — a static enumeration you can use to interpret numeric state IDs in other endpoints.

**Use cases:**
- Translating state IDs returned by list endpoints into human-readable names in a UI
- Building filter pickers that use `state_id` (tasks) or `states_ids[]` (projects)

**Behavior notes:**
- This is a global lookup; response is the same for every caller. Cache aggressively on the client.

**Responses:**

- `200` — Successful response

---

## Subtasks

### `GET /task/{task_id}/subtasks`

**Get subtasks (taskchecks) of a task**

`operationId`: `getSubtasksInTask`

Paginated list of subtasks ("taskchecks") under the given task. Subtasks come in two flavors — **smart taskchecks** (full tasks with their own worker, due date, comments) and **simple taskchecks** (checklist items with just a label). The response represents both uniformly.

**Use cases:**
- Rendering the subtask checklist inside a task view
- Iterating subtasks for completion reporting

**Behavior notes:**
- Active subtasks come first in their user-defined order, finished ones after them.
- Use the `states_ids[]` filter to narrow by active / finished subtasks.
- Subtasks returned are ACL-filtered by the parent task's tasklist rules.
- The order is changed with `PUT /task/{task_id}/subtasks/order` (all at once),
  `PUT /task/{task_id}/position` (a smart subtask, `type: subtask`) or
  `PUT /taskcheck/{taskcheck_id}/position` (a checklist item, `type: taskcheck`).

**Parameters:**

- `task_id` [path, required] (integer)
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `states_ids[]` [query] (array<integer enum: 1|5>) — Only subtasks in these states, `1` = active, `5` = finished. Default is both.

**Responses:**

- `200` — Successful response

---

### `POST /task/{task_id}/subtasks`

**Create subtask (smart or simple, auto-fallback)**

`operationId`: `createSubtask`

Creates a subtask under the given task. The endpoint automatically picks the best representation.

**Behavior notes (non-obvious):**
- The server first attempts to create a **smart taskcheck** — a full-featured subtask with worker, due date, tracking users, etc.
- If the parent task is not eligible for smart taskchecks (e.g. it's a multi-project parent, or a nested smart taskcheck), the code catches `SmartTaskcheckCanNotBeCreatedException` and silently falls back to creating a **simple taskcheck** (a checkbox item with just a name). The body you sent may be partially discarded in that case — extra fields like `worker`, `due_date`, `tracking_users_ids` are ignored for simple taskchecks.
- `tracking_users_ids` is **ACL-filtered** — user IDs without access to the parent task's tasklist are silently removed from the set via `ITrackingUsersIdsPrepender::prependWithAcl()`.
- If you need deterministic smart-taskcheck creation, verify the parent task's eligibility first (e.g. make sure it's not already a taskcheck itself).
- A new subtask goes last among the active subtasks, unless `position` places it elsewhere.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `SubtaskCreateWithPosition`

**Responses:**

- `200` — Subtask created _(schema: `SubtaskCreated`)_
- `400` — Invalid body, e.g. `position` lower than 1 _(schema: `ErrorResponse`)_
- `409` — The parent task is already on the deepest subtask level (subtasks nest at most 2 levels deep) _(schema: `ErrorResponse`)_

---

### `PUT /task/{task_id}/subtasks/order`

**Reorder all subtasks of a task**

`operationId`: `reorderSubtasks`

Sets the order of the task's active subtasks at once.

**Behavior notes:**
- `subtask_ids` must list exactly the active subtasks of the task, by the `id` of
  `GET /task/{task_id}/subtasks?states_ids[]=1` (collect it from all pages), smart subtasks and checklist
  items alike. Finished subtasks are left out and keep their place after the active ones.
- To move a single subtask, use `PUT /task/{task_id}/position` (smart subtask) or
  `PUT /taskcheck/{taskcheck_id}/position` (checklist item).

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `SubtasksOrder`

**Responses:**

- `200` — Order saved _(schema: `SuccessResponse`)_
- `400` — Invalid body, e.g. an empty list or more than 5000 IDs _(schema: `ErrorResponse`)_
- `403` — Two-factor authentication required _(schema: `ErrorResponse`)_
- `404` — Task not found or not accessible _(schema: `ErrorResponse`)_
- `409` — `subtask_ids` contains a duplicate, an ID that is not an active subtask of the task, or misses one _(schema: `ErrorResponse`)_

---

### `PUT /taskcheck/{taskcheck_id}/position`

**Move a checklist item to a position**

`operationId`: `setTaskcheckPosition`

Moves a checklist item (`type: taskcheck` in `GET /task/{task_id}/subtasks`) to the given place among the
active subtasks of its parent, the others shift. For a smart subtask use `PUT /task/{task_id}/position`.
`position` is the order, not the placement in the mind map.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `SubtaskPosition`

**Responses:**

- `200` — Checklist item moved _(schema: `SuccessResponse`)_
- `400` — Invalid body, e.g. `position` lower than 1 _(schema: `ErrorResponse`)_
- `403` — Two-factor authentication required _(schema: `ErrorResponse`)_
- `404` — Checklist item not found, deleted, or its task is not accessible _(schema: `ErrorResponse`)_
- `409` — The checklist item is finished _(schema: `ErrorResponse`)_

---

## Task Labels

### `GET /task-label-colors`

**List the accepted task-label colors**

`operationId`: `getTaskLabelColors`

Returns the fixed palette of colors accepted when creating or assigning task labels.

**Responses:**

- `200` — Successful response

---

### `POST /task-labels`

**Bulk-create task labels in the caller's workspace**

`operationId`: `createTaskLabels`

Creates task-label definitions (not assignments). Use this before `/task-labels/add-to-task/{taskId}` when you want to provision a set of labels upfront.

**Use cases:**
- Seeding a shared label palette during onboarding
- Importing labels from another system

**Behavior notes (non-obvious):**
- This is a **fetch-or-create** — a label whose **name AND color** already exist among the caller's own labels is **re-used**, not duplicated (matching is case-sensitive). The endpoint only creates those that don't already exist. This holds even if the client sends a fresh `uuid` each call.
- The label is scoped to the caller's account and available across their accessible projects via the "task-labels-used" relation.
- If the caller has **no projects at all**, the "used" relation is silently skipped (no `NoProjectsException` bubbles up to the caller).
- The response does not explicitly report which labels were new vs. reused — query `/project-labels/find-available` or the task detail to verify.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `labels` (array<object>)

**Responses:**

- `200` — Labels created

---

### `POST /task-labels/add-to-task/{task_id}`

**Attach labels to task (UUID or name+color)**

`operationId`: `addTaskLabelsToTask`

Assigns one or more task labels to the given task. Labels can be addressed by UUID (existing) or by name/color (fetch-or-create).

**Two input modes per label:**
1. **UUID only** — assigns an existing label by UUID as-is.
2. **Name-based** — provide `name` (required), optionally `color` and `uuid`. If `color` is omitted it defaults to `#77787a` (gray). If `uuid` is omitted it is auto-generated. An existing label is **reused when both name AND color match**; otherwise a new label is created.

**Use cases:**
- Tagging a task with a known label from the palette (UUID mode — reliable, no ambiguity)
- Quick-labeling by name from an integration without pre-creating labels (name mode — fetch-or-create)

**Behavior notes (non-obvious):**
- Name+color matching is **case-sensitive**. `"bug"` and `"Bug"` are different labels.
- Reuse matches against **all** of the caller's labels — including ones the caller owns but has never used on a task — so name mode does not mint a duplicate of an existing unused label.
- If you pass a UUID that doesn't match any existing label, `CannotCreateWithProvidedUuidException` is thrown.
- A UUID is accepted only for a label the caller owns or one used in a project the caller owns or is invited to. In UUID-only mode any other label is silently skipped; in name-based mode its UUID counts as taken and the request returns 400.
- When labels are actually added (vs. already present), a `task_labels_change` event is emitted (→ webhooks, audit log).
- Calling with an empty array short-circuits — no event, no ACL check, 200 response.
- Bad colors return 400 with `Unsupported color (X) provided.` using the server's color enum.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `labels` **required** (array<TaskLabelAddInput>)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /task-labels/find-available`

**Get task labels usable by caller**

`operationId`: `findAvailableTaskLabels`

Returns all task labels usable by the authenticated user — labels attached to tasks across the caller's owned and invited projects in `ACTIVE`, `ARCHIVED`, or `TEMPLATE` state.

**Use cases:**
- Populating a label picker before calling `/task-labels/add-to-task/{task_id}`
- Showing the caller which task labels already exist so they don't create a duplicate via the name+color fetch-or-create modes

**Behavior notes:**
- Sorted by `name` ascending.
- Pass the optional `project_id` query parameter to restrict the result to labels used in that single project. The project must be one the caller owns or is invited to; otherwise `{ "labels": [] }` is returned.
- If the caller has no accessible projects, returns `{ "labels": [] }`.

**Parameters:**

- `project_id` [query] (integer) — Restrict results to labels used in this project (must be accessible to the caller).

**Responses:**

- `200` — Successful response

---

### `POST /task-labels/merge`

**Merge task labels into a single target label**

`operationId`: `mergeTaskLabels`

Merges one or more source labels into a target label in a single server-side operation. Every task that carried a source label ends up carrying the target label instead; the source labels are detached from those tasks.

Use this instead of iterating over tasks and re-adding a label client-side — one call performs the whole merge-and-replace across all the caller's accessible tasks.

**Ownership & scope:**
- Both the target (`to_uuid`) and every source label (`from_uuids`) must be owned by the caller; otherwise the endpoint responds `404` (labels the caller does not own are treated as non-existent).
- The replacement is applied only to tasks in projects where the caller is a commander.

**Behavior notes (non-obvious):**
- The target label's name and color are taken from the existing `to_uuid` label — the client does not send them.
- Source labels are detached from tasks but their definitions are not deleted by this call.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `from_uuids` **required** (array<string<uuid>>) — UUIDs of the labels to merge away (must be owned by the caller).
    - `to_uuid` **required** (string<uuid>) — UUID of the label the source labels are merged into (must be owned by the caller).

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /task-labels/remove-from-task/{task_id}`

**Detach labels from task**

`operationId`: `removeTaskLabelsFromTask`

Removes one or more task labels from the given task. The label definitions themselves are **not** deleted globally — they remain available for reuse.

**Three input modes per label:**
1. **UUID** — removes the label identified by UUID.
2. **Name only** — removes all labels with that name regardless of color (can affect multiple labels).
3. **Name + color** — removes only the label matching **both** name and color.

**Use cases:**
- Cleanup after a relabeling operation
- Removing a mis-assigned label

**Behavior notes (non-obvious):**
- **Name-only mode is aggressive** — it removes every label with that name, even if they have different colors. Use name+color or UUID if you want precision.
- Emits a `task_labels_change` event only if the task's label set actually changed.
- An empty `labels` array short-circuits: no ACL check, no event, 200.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `labels` **required** (array<TaskLabelRemoveInput>)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `PATCH /task-labels/{label_uuid}`

**Rename or recolor a task label**

`operationId`: `editTaskLabel`

Changes the name and color of an existing task label. The change shows on every task that carries the label.

**Use cases:**
- Fixing a typo in a label name
- Keeping label colors consistent with an external system

**Permissions:**
- The owner of the label (the user who created it) can edit it.
- Another user can edit it when the label is used in a project where that user is a commander and also the project owner or a project manager of the owner.
- Otherwise the endpoint responds `403`.

**Behavior notes (non-obvious):**
- Both `name` and `color` are required; send the current value to keep one of them unchanged.
- Available colors are listed by `GET /task-label-colors`.
- Task labels cannot be deleted through the API. To replace a label on tasks, use `POST /task-labels/merge`.
- Unknown body fields are rejected with 400.

**Parameters:**

- `label_uuid` [path, required] (string<uuid>)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `TaskLabelEditRequest`

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_
- `400` — Invalid label UUID or request body _(schema: `ErrorResponse`)_
- `403` — The caller is not allowed to edit the label _(schema: `ErrorResponse`)_
- `404` — Label not found _(schema: `ErrorResponse`)_

---

## Tasklists

### `GET /all-tasklists`

**Get all tasklists (across projects)**

`operationId`: `getAllTasklists`

Paginated list of tasklists visible to the caller, across all accessible projects. Can be filtered to a subset of projects via `projects_ids[]` and to a subset of states via `states[]`.

**Use cases:**
- Cross-project reporting (e.g. "all tasklists touching client X")
- Building a global tasklist picker in tooling
- Dashboards that aggregate progress across a portfolio

**Behavior notes:**
- ACL is applied — tasklists the caller can't see are filtered out, even if `projects_ids[]` includes their project.
- `states[]` restricts the returned tasklist states. When omitted (or containing no valid value) both `active` and `finished` are returned, preserving the original behavior.
- `real_minutes_spent` and `real_cost` depend on the caller: the project owner and commanders get the total of all work reports; other users get the sum of their own work reports and the reports shared with them; users not allowed to see work reports (e.g. guests) get `0`. `budget` is returned only to the project owner and commanders (`null` otherwise).
- Default order: `date_add asc`.

**Parameters:**

- `projects_ids[]` [query] (array<integer>)
- `states[]` [query] (array<string enum: active|finished>) — Restrict to tasklists in the given states. Defaults to both when omitted.
- `order_by` [query] (string enum: name|date_add|date_edited_at)
- `order` [query] (string enum: asc|desc)
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

### `GET /project/{project_id}/tasklist/{tasklist_id}/assignable-workers`

**List users who can be assigned tasks in this tasklist**

`operationId`: `getAssignableWorkers`

Returns the workers who are allowed to be set as `worker` on tasks inside this tasklist — i.e. the intersection of project membership and the tasklist's ACL (if the tasklist is ACL-restricted).

**Use cases:**
- Populating the assignee picker when creating / editing a task
- Validating `worker_id` before calling `POST /tasks` or `POST /task/{id}`

**Behavior notes:**
- If the tasklist is NOT ACL-restricted, the result equals the project's full worker list.
- If the tasklist IS ACL-restricted, only users explicitly granted tasklist ACL (plus the project owner/commander) appear.

**Parameters:**

- `project_id` [path, required] (integer)
- `tasklist_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `array<UserWithEmail>`)_

---

### `POST /project/{project_id}/tasklists`

**Create tasklist in project**

`operationId`: `createTasklist`

Creates a new tasklist inside the given project. The tasklist inherits project-level ACL and becomes visible to all project workers unless the tasklist's own ACL is narrowed later.

**Use cases:**
- Creating a new phase / milestone inside a project
- Bulk-provisioning tasklists from an external system (imported project structure)

**Behavior notes:**
- Requires the caller to be a project manager or higher — otherwise `AclForbiddenException` / `RoleActionForbiddenException`.
- `budget` is optional and uses the stringified-currency format (e.g. "100000" = 1000.00 of the project's currency).

**Parameters:**

- `project_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` **required** (string)
    - `budget` (string) — Currency amount (2 decimal places, no separator)
    - `priority` (integer) — Position (order) of the tasklist within the project, 1 = first. Tasklists currently at this position or below shift down by 1 to make room. Values past the end of the list are clamped to `last + 1`. Omitted puts the tasklist at the top (position 1). Note: despite the name, this is positional ordering — not to be confused with task `priority_enum` (low/medium/high importance).

**Responses:**

- `200` — Tasklist created _(schema: `TasklistWithBudget`)_

---

### `POST /tasklist/create-from-template/{template_id}`

**Copy a tasklist from a project template**

`operationId`: `createTasklistFromTemplate`

Copies a specific tasklist from a **project template** into either a brand-new project or an existing target. Path parameter `template_id` identifies the source project template; body `tasklist_id` identifies which tasklist inside that template to copy.

**Use cases:**
- Re-using a standardized tasklist (e.g. "QA checklist") across projects
- Seeding a new client project with a curated subset of blueprints

**Behavior notes (non-obvious):**
- Body field `tasklist_id` is **required** — it's the source tasklist's ID inside the template project referenced by path `template_id`. Mixing path + body IDs like this is deliberate.
- If `target_project_id` is **not** provided, a new project is created as the target (copying from the template).
- If `target_tasklist_id` is provided together with `target_project_id`, tasks are copied into that existing tasklist instead of a fresh one.
- `preset_date_from` shifts floating due-dates relative to this date (same semantics as project template copy).
- `users_ids` lists which template members to invite into the target — must be a subset of the template's members.

**Parameters:**

- `template_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `tasklist_id` **required** (integer) — ID of the tasklist from template
    - `target_project_id` (integer)
    - `target_tasklist_id` (integer)
    - `preset_date_from` (string<date>)
    - `users_ids` (array<integer>)

**Responses:**

- `200` — Tasklist created
- `404` — `template_id` is not a project template (an active or archived project is rejected too), `tasklist_id` is not an active tasklist with active tasks in that template, or the caller cannot access the template or the target.

---

### `DELETE /tasklist/{tasklist_id}`

**Delete tasklist (soft-delete)**

`operationId`: `deleteTasklist`

Marks the tasklist as deleted. It disappears from project listings together with its tasks, but is retained in the database.

**Use cases:**
- Cancelling a whole batch of externally-provisioned work (the action the tasklist represented was called off)
- Removing a tasklist created by mistake during an import

**Behavior notes:**
- This is a **soft-delete** — the row stays and `POST /tasklist/{tasklist_id}/activate` brings the tasklist and its tasks back.
- Tasks inside are not deleted individually; they stop being listed because their tasklist is deleted. Restoring the tasklist brings them back.
- Side effects: pending events and notifications tied to the tasklist are removed, its public shared links are revoked, and the `tasklist_deleted` webhook fires. **These side effects are permanent** — activating the tasklist again does not bring back the removed events / notifications, nor does it re-issue the revoked public links.
- Idempotent — deleting an already-deleted tasklist returns success.
- Both the tasklist and its project are ACL-checked. If the caller has no access to either, returns 404.

**Parameters:**

- `tasklist_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /tasklist/{tasklist_id}`

**Get tasklist detail**

`operationId`: `getTasklist`

Returns metadata for a single tasklist — name, budget, parent project reference, the default worker (`worker_id`), and the latest `date_edited` / `date_add` audit timestamps.

**Use cases:**
- Opening a tasklist detail view
- Re-fetching metadata after an edit to confirm the state
- Reading budget for reporting purposes
- Reading the default worker set via `POST /tasklist/{tasklist_id}/edit` (`worker_id`)

**Behavior notes:**
- Performs both a tasklist fetch (ACL-checked) and a project fetch (ACL-checked). If the caller has no access to either, returns 404.
- `worker_id` is `null` when no default worker is set, or when the configured default worker is no longer among the tasklist's assignable workers (project membership / tasklist ACL).

**Parameters:**

- `tasklist_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `TasklistDetail`)_

---

### `POST /tasklist/{tasklist_id}/activate`

**Activate tasklist**

`operationId`: `activateTasklist`

Returns the tasklist to the `active` state. Works both as un-archive and as restore from the trash.

**Use cases:**
- Reopening work that was archived prematurely
- Recovering a tasklist deleted by mistake

**Behavior notes:**
- Accepts tasklists in the `finished` and `deleted` states alike — both end up `active`.
- Un-archiving clears `date_finished`.
- This is **not** a full undo of `DELETE /tasklist/{tasklist_id}`. It restores the tasklist and its tasks, but the events and notifications removed by the delete stay gone and the revoked public shared links are not re-issued.
- Idempotent — activating an already-active tasklist returns success.
- Both the tasklist and its project are ACL-checked. If the caller has no access to either, returns 404.

**Parameters:**

- `tasklist_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /tasklist/{tasklist_id}/archive`

**Archive tasklist**

`operationId`: `archiveTasklist`

Moves the tasklist to the `finished` state. It is hidden from the active tasklist listing but stays fully accessible through the archive.

**Use cases:**
- Closing a finished batch of work provisioned from an external system
- Cleaning up the active project view without losing history

**Behavior notes:**
- Sets the tasklist state to `finished` and stamps `date_finished`.
- Tasklists in the `deleted` state are accepted as well and end up `finished` — archiving a deleted tasklist brings it back out of the trash. The permanent side effects of the preceding delete (removed events and notifications, revoked public shared links) are not undone.
- The `tasklist_archived` webhook fires.
- Idempotent — archiving an already-archived tasklist returns success.
- Both the tasklist and its project are ACL-checked. If the caller has no access to either, returns 404.

**Parameters:**

- `tasklist_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /tasklist/{tasklist_id}/edit`

**Edit tasklist**

`operationId`: `editTasklist`

Updates one or more fields of an existing tasklist. Every field is optional — only the keys present in the request body are applied.

**Use cases:**
- Renaming a tasklist, adjusting its budget / time fund
- Reordering tasklists within a project (`priority` field)
- Managing followers (`tracking_users_ids`) and the default worker

**Behavior notes:**
- `budget`: send `null` or `0` to clear it.
- `time_budget_minutes`: send `null` to clear; values must be >= 0.
- `priority`: new position (order) of the tasklist within the project, 1 = first. Other tasklists in the moved-over range shift by ±1 to fill the gap. Values past the end are clamped to the last position. Despite the name, this is positional ordering — not task importance (`priority_enum`).

  **Best-effort semantics:** the priority renumber runs outside the transaction that commits `name`, `budget`, `time_budget_minutes`, `tracking_users_ids` and `worker_id`. A failure of the priority renumber does NOT roll back the other fields. The response contains a `priorityApplied` flag — if `false`, the rest of the edit succeeded but the priority change did not; the client may retry the priority update separately.
- `tracking_users_ids`: send `[]` to clear all followers. IDs of users without access to the tasklist are silently filtered out. Combine with `should_change_existing_tasks: true` to also propagate the change to every existing task.
- `worker_id`: send `null` to clear the default worker.

**Parameters:**

- `tasklist_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` (string)
    - `budget` (string) — Integer amount in minor currency units, encoded as a string (e.g. "100000" for 1000.00). `null` or `"0"` clears the budget. Decimal strings ("100.50") are rejected with HTTP 400.
    - `time_budget_minutes` (integer)
    - `priority` (integer)
    - `tracking_users_ids` (array<integer>)
    - `should_change_existing_tasks` (boolean)
    - `worker_id` (integer)

**Responses:**

- `200` — Tasklist updated

---

### `POST /tasklist/{tasklist_id}/move/{project_id}`

**Move tasklist to another project**

`operationId`: `moveTasklist`

Moves a tasklist with all its tasks into a different project.

**Use cases:**
- Handing a block of work over to another project or team
- Re-organizing projects without recreating the tasklist

**Two-step confirmation:**
The move can be blocked by two situations. Each of them returns `409` with the details, and the move happens only once the client confirms it with a flag in a repeated request. Both flags can also be sent up front.
1. **Multi-project task conflicts** (`conflicting_tasks`). A project can hold only one instance of a multi-project task, so the move is blocked when a task in the tasklist already has another instance in the target project (or when a moved instance's original task or another of its instances lives there). Send `resolve_multi_project_conflicts: true` to detach the conflicting instances: they are deleted from their project and the original task stays. An instance in the target project can be detached only when the caller has access to its tasklist, otherwise the move returns `403`. `user_will_lose_access` tells whether the caller loses access to a conflicting task by the move. Resolving conflicts also accepts that workers lose access (the second situation), so no further `409` follows.
2. **Workers losing access** (`users_losing_access`). Workers whose only access in the source project is to this tasklist would lose it. Send `force_move: true` to accept it. `force_move` alone does not resolve conflicts: while conflicts exist it still returns `409` with `conflicting_tasks`.

Conflicts are checked first, so a request without flags can return `409` twice before the move succeeds.

**Behavior notes:**
- Only a commander of the source project can move a tasklist, unless both projects have the same owner. Otherwise returns `403`.
- `work_reports_action` decides what happens to existing work reports: `move_to_target_project` (default) rebinds them, `keep_on_origin_project` leaves them in the source project.
- `custom_fields_action` controls custom-field values when the target project does not have the same custom fields — destructive options (`delete_*`) lose data; `move_to_comments_*` preserves it as a comment.
- A tasklist can move to a project with a different currency; its currency, budget and zero-cost work reports switch to the target project's currency. Only a tasklist with work reports that have a non-zero cost returns `400`.
- The request body is optional; without it the defaults below apply.

**Parameters:**

- `tasklist_id` [path, required] (integer)
- `project_id` [path, required] (integer)

**Request body:**

_Request body_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `custom_fields_action` (string enum: nothing|delete_what_cant_be_keep|move_to_comments_what_cant_be_keep|delete_all|move_to_comments_all)
    - `work_reports_action` (string enum: move_to_target_project|keep_on_origin_project)
    - `resolve_multi_project_conflicts` (boolean) — Detach the conflicting multi-project task instances reported in `conflicting_tasks`. Also accepts that workers lose access.
    - `force_move` (boolean) — Accept that the workers reported in `users_losing_access` lose access.

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_
- `400` — Invalid body, the target project is the source project, or the projects use different currencies and the tasklist has work reports with a non-zero cost _(schema: `ErrorResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — No access to one of the projects, the caller is not allowed to move the tasklist, or resolving the conflicts would detach a task in a tasklist the caller cannot access _(schema: `ErrorResponse`)_
- `404` — Tasklist or project not found _(schema: `ErrorResponse`)_
- `409` — The move needs a confirmation flag — see the two-step confirmation above _(schema: `TasklistMoveConflictResponse`)_
- `422` — The tasklist could not be moved _(schema: `ErrorResponse`)_

---

## Tasks

### `GET /all-tasks`

**Get all tasks (paginated, filterable)**

`operationId`: `getAllTasks`

Paginated global task search. Combines fulltext search (via Elasticsearch), structural filters (projects, tasklists, worker, state), label filters, and date-range filters.

**Use cases:**
- Primary task search / dashboard filter
- Reporting queries ("all tasks due next week for worker X")
- Cross-project views (e.g. "all open tasks with label blocker")

**Behavior notes (non-obvious):**
- `search_query` is a fulltext match on the **task name only** (via Elasticsearch) — it does **not** search task descriptions, comments or attached files. A term that appears only in a description/comment will not match here; use `POST /search` for full-content search.
- `search_query` matches **top-level tasks only** — smart subtasks and checklist items (task-checks) are excluded from the results. Use `POST /search` with `entity_type: "subtask"` / `"taskcheck"` to reach those.
- `search_query` prefilters the task set before other filters are applied; supplying only `search_query` without any `projects_ids[]` restricts across all visible projects.
- `with_label` is a single-value legacy alias for `with_labels[]` — when both are sent, `with_label` is merged into the array (no preemption). `with_label` is deprecated; prefer `with_labels[]`.
- `state_id` filters by task state (`1` active, `5` finished) — omit to get tasks in all states the caller can see (typically active + finished; depends on ACL). **Planned:** any other value is ignored today (active + finished are returned); it will return `400`.
- `no_due_date=true` returns only tasks without a due date; combining with `due_date_range` is effectively contradictory and the range is ignored.
- `finished_overdue=true` filters for tasks finished **after** their due date — a reporting lens for delivery SLAs.
- `worker_id` / `workers_ids[]` filter by assignee only (not by tracking users). `workers_ids[]` matches tasks assigned to any of the given workers; when both are sent, `worker_id` is added to `workers_ids[]`.
- `my_priorities=1` returns only tasks the authenticated user has added to their priorities.
- `priority_enum` filters by task priority level — `l` (low), `m` (medium) or `h` (high); omit to return tasks of any priority.

**Parameters:**

- `search_query` [query] (string) — Fulltext search query matched against the **task name only** (not descriptions, comments or files) and restricted to **top-level tasks** (subtasks and checklist items are excluded). For full-content or subtask/checklist search use `POST /search`.
- `state_id` [query] (integer enum: 1|5) — State of the tasks: `1` active, `5` finished. **Planned:** any other value is ignored today; it will return `400`.
- `projects_ids[]` [query] (array<integer>) — Filter tasks by project IDs. If empty, tasks from all accessible projects are returned.
- `tasklists_ids[]` [query] (array<integer>) — Filter tasks by tasklist IDs
- `order_by` [query] (string enum: priority|name|date_add|date_edited_at|due_date|worker|tasklist|project|priority_enum) — `priority` is the manual position of the task in its tasklist; `priority_enum` orders by priority high → medium → low (reversed for `desc`). `worker` orders by the assignee's full name, `tasklist` and `project` by the name of the task's tasklist and project. When `due_date`, tasks without a due date are always last; all-day tasks sort at the start of their day (00:00). Tasks without an assignee (`worker`) or without a priority (`priority_enum`) are always last too. Results are tie-broken by task id for stable pagination.
- `order` [query] (string enum: asc|desc)
- `with_labels[]` [query] (array<string>) — Filter tasks that have at least one of the specified labels (case insensitive). Can be combined with with_label.
- `with_label` [query] (string) — Filter tasks by a single label name (case insensitive). If with_labels[] is also provided, this value is merged into that array.
- `without_label` [query] (string) — Exclude tasks that have the specified label (case insensitive)
- `no_due_date` [query] (integer enum: 0|1) — Only tasks with no due date. Pass `1` to enable, `0` to disable — string values like `true`/`false` are not accepted and silently fall back to the default.
- `due_date_range[date_from]` [query] (string<date>) — Filter tasks with due date on or after this date
- `due_date_range[date_to]` [query] (string<date>) — Filter tasks with due date on or before this date
- `finished_overdue` [query] (integer enum: 0|1) — Only tasks finished after due date. Pass `1` to enable, `0` to disable — string values like `true`/`false` are not accepted and silently fall back to the default.
- `finished_date_range[date_from]` [query] (string<date>) — Filter tasks finished on or after this date
- `finished_date_range[date_to]` [query] (string<date>) — Filter tasks finished on or before this date
- `worker_id` [query] (integer) — Filter by worker ID
- `workers_ids[]` [query] (array<integer>) — Filter by worker IDs — returns tasks assigned to any of the given workers. Combined with `worker_id` if both are sent.
- `my_priorities` [query] (integer enum: 0|1) — Only tasks in the authenticated user's priorities ("my priorities"). Pass `1` to enable, `0` to disable — string values like `true`/`false` are not accepted and silently fall back to the default.
- `priority_enum` [query] (string enum: l|m|h) — Filter by task priority level: `l` (low), `m` (medium) or `h` (high). Omit to return tasks of any priority.
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

### `GET /project/{project_id}/tasklist/{tasklist_id}/tasks`

**Get active tasks in a tasklist**

`operationId`: `getTasksInTasklist`

Returns all **active** tasks in the specified tasklist, ordered by the requested criterion. To fetch finished tasks use `GET /tasklist/{tasklist_id}/finished-tasks`.

**Use cases:**
- Rendering the task board for a given tasklist
- Iterating tasks for bulk operations (assign, move, etc.)
- Feeding integrations that mirror the task state

**Behavior notes:**
- Response is a flat (non-paginated) array. For very large tasklists, consider `GET /all-tasks` with filters for pagination.
- ACL-filtered: if the tasklist is ACL-restricted and the caller has no access to it, 404.
- `minutes` and `cost` of each task depend on the caller: the project owner and commanders get the total of all work reports; other users get the sum of their own work reports and the reports shared with them; users not allowed to see work reports (e.g. guests) get `0`. Work on smart subtasks counts towards the parent task.

**Parameters:**

- `project_id` [path, required] (integer)
- `tasklist_id` [path, required] (integer)
- `order_by` [query] (string enum: priority|name|date_add|date_edited_at|due_date) — When `due_date`, tasks without a due date are always last; all-day tasks sort at the start of their day (00:00).
- `order` [query] (string enum: asc|desc)

**Responses:**

- `200` — Successful response _(schema: `array<TaskSummary>`)_

---

### `POST /project/{project_id}/tasklist/{tasklist_id}/tasks`

**Create task in tasklist**

`operationId`: `createTask`

Creates a new task in the given tasklist. The authenticated caller becomes the task's author; `worker` defaults to a value derived from the tasklist's default-worker rules if not supplied.

**Use cases:**
- Creating a ticket from an integration (Sentry → Freelo, Slack → Freelo, etc.)
- Programmatic task provisioning
- Migrating tasks from another system

**Behavior notes:**
- The assignee (`worker`) must be one of the tasklist's `assignable-workers` (see that endpoint). A user outside the ACL scope results in `WorkerHasNoAccessToTasklistException` → 403.
- `tracking_users_ids` defaults to the assignee + author if omitted (via `TaskDataDefaultTrackingUsersFiller`).
- Creates a `task_created` event (→ webhooks, notifications, calendar sync).
- Files in `comment` (`files` or inline `data-freelo-uuid` anchors) are checked before the task is created: a reused, foreign or unknown upload returns **400** and no task is created.
- `comment.files` requires a non-empty `comment.content`; files sent without it return **400** instead of being dropped.
- **Planned:** a `comment` sent as a string instead of an object, or with an empty `content`, is silently dropped today (the task is created without a description); it will return `400`.

**Parameters:**

- `project_id` [path, required] (integer)
- `tasklist_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `TaskCreate`

**Responses:**

- `200` — Task created _(schema: `TaskCreated`)_
- `400`

---

### `DELETE /public-link/task/{task_id}`

**Revoke public share link for a task**

`operationId`: `deletePublicLinkToTask`

Deletes the task's public link, immediately invalidating any previously shared URL.

**Use cases:**
- Rotating a compromised link
- Ending external sharing when a client engagement ends

**Parameters:**

- `task_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /public-link/task/{task_id}`

**Get (or create) a public share link for a task**

`operationId`: `getPublicLinkToTask`

Returns a public, unauthenticated URL that lets anyone with the link view the task. If no public link exists yet, one is **created on-the-fly** and returned.

**Use cases:**
- Sharing a task with a client who has no Freelo account
- Embedding a shareable link in a status update

**Behavior notes (non-obvious):**
- This is a **GET that creates** — first call to this endpoint creates the link; subsequent calls return the same URL. To invalidate, use `DELETE /public-link/task/{task_id}`.
- The URL exposes the task's content read-only to anyone holding it. Rotating is done by DELETE + GET (creates a new URL).

**Parameters:**

- `task_id` [path, required] (integer)

**Responses:**

- `200` — Successful response

---

### `POST /task/create-from-template/{template_id}`

**Create task by copying from a template task**

`operationId`: `createTaskFromTemplate`

Copies a single task out of a project template into a target tasklist. Mirrors the structure of the tasklist / project template copy endpoints.

**Use cases:**
- Adding a standard boilerplate task (e.g. "Kickoff checklist") to an existing project
- Cloning a canonical bug-report template

**Behavior notes (non-obvious):**
- Body field `task_id` is **required** — it identifies the source task inside the template referenced by path `template_id`.
- If `target_tasklist_id` is omitted, the copied task lands in the **same tasklist ID** it had in the template — which only works if `target_project_id` (or an auto-created project) has a tasklist with that ID. Safer to always pass both.
- `preset_date_from` shifts floating due-dates (same as other template endpoints).
- `users_ids` is a list of template members to invite into the destination.
- `name` and `description` override what was copied from the template. They are applied **after** the copy, so omitting them keeps the template values and the template task itself is never modified. `description` replaces the whole description (upsert, no history) — identical semantics to `POST /task/{task_id}/description`.
- The overrides apply to the copied task only; names and descriptions of its subtasks always come from the template. Sending `null` in either field is treated the same as omitting it.
- A malformed request — including an invalid `description.files[].download_url` or a reused, foreign or unknown uploaded file UUID in `description` — is rejected with `400` before anything is copied, so no task is created.
- Because the overrides themselves run after the copy has been committed, the two failures still possible afterwards (the server cannot download a well-formed `description.files[].download_url`, or you lack permission to rename a task in the destination project) return an error **and still leave the created task behind**, carrying the template name and description. There is no idempotency key, so retrying creates a second task — check the destination tasklist first.

**Parameters:**

- `template_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `task_id` **required** (integer) — ID of the task from template
    - `target_project_id` (integer)
    - `target_tasklist_id` (integer)
    - `preset_date_from` (string<date>)
    - `users_ids` (array<integer>)
    - `name` (string) — Overrides the task name copied from the template. Trimmed before use; an empty or whitespace-only value is rejected. Omit (or send null) to keep the template one.
    - `description` (object) — Overrides the task description copied from the template. Same shape as the POST /task/{task_id}/description request body. Omit (or send null) to keep the template description.

**Responses:**

- `200` — Task created
- `400` — `files` that cannot be attached (see the `FileCannotBeAttached` response), or a `files[].download_url` that was refused or could not be downloaded: it must be a publicly reachable http(s) URL on port 80/443; redirects, Freelo's own servers and private or local addresses are not fetched, and the file must not exceed 1945 MiB. The error message states the cause. _(schema: `ErrorResponse`)_
- `404` — `template_id` is not a project template (an active or archived project is rejected too), `task_id` is not an active task in that template, or the caller cannot access the template or the target.

---

### `DELETE /task/{task_id}`

**Delete task (soft-delete)**

`operationId`: `deleteTask`

Soft-deletes a task. It disappears from listings and cannot be reactivated via `/activate` (activation only un-finishes a finished task, it does **not** undelete).

**Use cases:**
- Removing spam / mistaken tasks
- Cleaning up a noisy tasklist

**Behavior notes:**
- Cascades to subtasks (they are also hidden).
- Emits `task_deleted` event — webhooks and notifications fire.
- Requires delete permission (owner / commander / author, per role rules).

**Parameters:**

- `task_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /task/{task_id}`

**Get task detail**

`operationId`: `getTask`

Returns full task detail — metadata, labels, worker, tracking users, due dates, subtasks count, time estimates, custom field values, and spent minutes and cost.

**Use cases:**
- Opening a task in the UI
- Fetching every detail before an edit (for diffing)
- Pulling full context for AI / reporting pipelines

**Behavior notes (non-obvious):**
- For multi-project tasks, the response contains a `multi_project_task` block mapping the task across its projects and may expose a `parent_task_id` if this is a subtask linked to a multi-project parent.
- Spent `minutes` (integer) and `cost.amount` depend on the caller: the project owner and commanders get the total of all work reports; other users get the sum of their own work reports and the reports shared with them; users not allowed to see work reports (e.g. guests) get `0`.
- Labels include labels inherited from a multi-project parent.
- `copied_from_task` references the origin task if the task was created from a template or as a multi-project copy.
- Inline `comments` can be sorted and limited via `comments_order` / `comments_limit`. Comments are first sorted by `date_add` in the requested direction, then the first `comments_limit` are kept — so `comments_order=desc&comments_limit=10` returns the 10 newest comments. When both params are omitted the full comment list is returned in `date_add asc` order (unchanged behavior).

**Parameters:**

- `task_id` [path, required] (integer)
- `comments_order` [query] (string enum: asc|desc) — Sort direction for inline comments by date_add. Defaults to asc (oldest first).
- `comments_limit` [query] (integer) — Max number of inline comments to return after ordering. Omit for all comments; 0 returns none.

**Responses:**

- `200` — Successful response _(schema: `TaskDetail`)_

---

### `POST /task/{task_id}`

**Edit task (partial update)**

`operationId`: `editTask`

Partially updates a task. Only the fields listed below are editable through this endpoint — any other key in the body is **silently ignored** (the facade uses `array_intersect_key` against a fixed whitelist).

**Editable fields:** `name`, `description`, `worker`, `due_date`, `due_date_end`, `labels`, `priority_enum`, `tracking_users_ids`, `add_tracking_users_ids`, `remove_tracking_users_ids`. Optional flags: `notify_author`, and `collision_mode`, which reschedules tasks linked by blocking relations (see below).

**Use cases:**
- Reassigning a task
- Changing priority / due date
- Renaming or relabeling from an integration
- Rewriting the task body without a second call to `POST /task/{task_id}/description`
- Adjusting tracking users (add / remove / replace)

**Behavior notes (non-obvious):**
- **`worker_id` accepted as alias for `worker`:** the facade contains a make.com-compatibility HACK — if the body has `worker_id`, it is copied into `worker`. This is undocumented elsewhere but is the same field. **Planned:** `worker_id: null` (or `0`) is ignored today and the worker stays — use `worker: null` to unassign; it will return `400`.
- **Tracking users have three mutually-exclusive update shapes:**
  - `tracking_users_ids` **replaces** the full set (pass `[]` to clear all).
  - `add_tracking_users_ids` **merges** the given IDs into the current set.
  - `remove_tracking_users_ids` **removes** the given IDs from the current set.
  Mixing `tracking_users_ids` (replace) with add/remove in one call is accepted but the final state is determined by the facade's order of operations — keep it to one shape per call to be deterministic.
- **Labels must reference existing labels or be fully-formed new label DTOs** — the behavior matches the task-labels add-to-task semantics.
- **`description` overwrites the whole description** (upsert, no append, no history) — identical semantics to `POST /task/{task_id}/description`. Omitting the key leaves the current description untouched; the task edit and the description update run in a single transaction.
- **`due_date` and `due_date_end` are replaced as a pair.** Sending either key sets both, and the omitted one is treated as `null`: sending only `due_date` drops the end (single-day deadline), sending only `due_date_end` turns it into a single-day deadline on that date. To change one boundary of a range, send both. Omitting both keys leaves the deadline untouched.
- Description files are checked before anything is changed: a reused, foreign or unknown upload returns **400** and neither the task nor its description is edited. Files already attached to the description may be listed again.
- The endpoint responds with the task's full detail (same shape as `GET /task/{id}`, including the caller-dependent `minutes` and `cost`).
- **`collision_mode` reschedules related tasks the same way Timeline does** in the app. Only blocking relations (`blocks` / `blocked_by`) are followed, recursively; finished tasks never move. Tasks without a due date never move either, and the change does not propagate through them to their own related tasks.
  - `none` (default): only the edited task changes.
  - `keep_gap` keeps the gaps — the start drives predecessors, the end drives successors (in whole days):
    - When the end moves by N days, following tasks move as a whole by N days, recursively — also earlier, with no "today" limit (only predecessors are kept from moving before today).
    - When the start moves by N days, each direct predecessor that has not started yet moves as a whole by N days (never to before today) and the change continues to its own predecessors; a predecessor that has already started (starts today or earlier) keeps its start and only its end moves by N days. A predecessor never ends before it starts.
    - When a predecessor's end moves, its other following tasks move by the same number of days.
  - `use_gap`: related tasks move only when they would collide with the edited task; an existing gap is used up first. Moving later shifts following tasks, moving earlier shifts preceding tasks. Tasks that already overlapped before the change move by the same number of days, so the overlap is kept. When the task had no due date before, collisions in both directions are resolved, like scheduling a task on the Timeline.
  - The edited task always ends with exactly the dates it would get without `collision_mode`. Nothing else moves when its due date is cleared, when only the time of day changes, with `keep_gap` when the task had no due date before, or for tasks in template projects.
  - `keep_gap` / `use_gap` need the Business plan, like the Timeline view: whenever the request contains `due_date` or `due_date_end` (even `null`) together with one of them and the project owner cannot use Business features, it fails with `402` (you are the owner) or `403` and nothing is saved — even if nothing would be rescheduled.
  - The edit is not atomic: the other fields are saved first, then related tasks are rescheduled. If rescheduling fails unexpectedly, the request returns an error but the other changes stay saved, so re-read the task before retrying.
  - Related tasks are rescheduled even in projects you cannot see; `shifted_tasks` lists only those you can. Each rescheduled task fires the usual due date notifications and a `task_edited` webhook; the edited task and the rescheduled tasks share one due date notification, so `notify_author` applies to all of them.
- Note the HTTP method: `POST` is used for edits here (historical REST shape), not `PUT`/`PATCH`.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` (string)
    - `description` (object) — Task description as an object, identical to the POST /task/{task_id}/description request body. Files are downloaded from download_url, attached to the description, and the description file set is reconciled (files no longer present are archived). Inline files follow the content: an anchor kept keeps its file, an anchor removed archives it. Plain attachments are kept without `files` and replaced by the list with `files`.
    - `due_date` (string<date-time>) — Naive ISO8601 timestamp in Europe/Prague timezone (no offset). See "Timestamp Format" in API description. Send `null` (with `due_date_end`) to clear the deadline.
    - `due_date_end` (string<date-time>) — Naive ISO8601 timestamp in Europe/Prague timezone (no offset). See "Timestamp Format" in API description.
    - `collision_mode` (string enum: none|keep_gap|use_gap) — How tasks linked by blocking relations react to the due date change. See behavior notes.
    - `worker` (integer)
    - `priority_enum` (string enum: l|m|h) — Allowed options are l, m, h. Set to null to remove priority.
    - `labels` (array<TaskLabelAddInput>)
    - `tracking_users_ids` (array<integer>) — Set (replace) all tracking users. Pass an empty array to remove all.
    - `add_tracking_users_ids` (array<integer>) — Add tracking users by user ID (merged with existing).
    - `remove_tracking_users_ids` (array<integer>) — Remove tracking users by user ID.
    - `notify_author` (boolean) — When true, the authenticated caller (the action author) is kept in the notification recipients even though they triggered the action. Useful for automations acting under your own token. Only takes effect if you are otherwise a subscriber/worker/tracking user of the target.

**Responses:**

- `200` — Task updated
- `400` — Invalid request body, e.g. unknown `collision_mode`, description files that cannot be attached (see the `FileCannotBeAttached` response), or a `files[].download_url` that was refused or could not be downloaded: it must be a publicly reachable http(s) URL on port 80/443; redirects, Freelo's own servers and private or local addresses are not fetched, and the file must not exceed 1945 MiB. The error message states the cause. _(schema: `ErrorResponse`)_
- `402` — `collision_mode` `keep_gap` / `use_gap` with a due date change, you own the project and its plan does not include Business features
- `403` — No permission to edit the task or its due dates, or `collision_mode` `keep_gap` / `use_gap` with a due date change in a project whose owner does not have Business features

---

### `POST /task/{task_id}/activate`

**Reopen a finished task**

`operationId`: `activateTask`

Moves a task from the **finished** state back to **active**. Use to reverse a `finish` operation.

**Use cases:**
- Reopening a task that was closed prematurely
- Reverting an incorrect "finish" action triggered by an integration

**Behavior notes (non-obvious):**
- Only works on finished tasks. On an active task, returns 200 without changes. On a **deleted** task, returns 404 (this endpoint does **not** un-delete — it's not symmetric with the project activate endpoint).
- Emits `task_activated` event / webhooks.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `notify_author` (boolean) — When true, the authenticated caller (the action author) is kept in the notification recipients even though they triggered the action. Useful for automations acting under your own token. Only takes effect if you are otherwise a subscriber/worker/tracking user of the target.

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /task/{task_id}/description`

**Get task description**

`operationId`: `getTaskDescription`

Returns the task's description — the first "pinned" comment that serves as the canonical rich-text body of the task.

**Use cases:**
- Loading the long-form body in a task detail view
- Extracting the description for reporting or AI summarization

**Behavior notes:**
- If the task has no description yet, the response is still 200 but fields may be empty / null — use the edit endpoint to create one.

**Parameters:**

- `task_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `Comment`)_

---

### `POST /task/{task_id}/description`

**Create or overwrite task description (upsert)**

`operationId`: `editTaskDescription`

Creates the task description if none exists, or **overwrites** the existing one — there is no "append" or "history" behavior. File attachments given in `files` are attached to the description comment.

**Use cases:**
- Filling a task body from a ticketing integration
- Editing the task's main description in a UI
- Attaching files that belong to the task body (not to a separate comment)

**Behavior notes (non-obvious):**
- Upsert semantics: first call creates, subsequent call **replaces** the content entirely. Any previous content is lost — not stored in history.
- Inline files follow `content` whether or not `files` is sent: a file whose anchor stays (as read back, or as a new `data-freelo-uuid` anchor) is kept or attached, a file whose anchor is removed is archived. Plain attachments are kept without `files`; with `files` they are replaced by exactly that list (`[]` removes them all).
- `files` expects already-uploaded file UUIDs (see `POST /file/upload`). Files already attached to the description may be listed again; any other UUID must be your own fresh upload — a reused, foreign or unknown UUID returns **400** and the description is left unchanged.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `content` **required** (string)
    - `files` (array<FileUpload>)
    - `notify_author` (boolean) — On the **first** call (the one that creates the description), keeps the authenticated caller's existing unread notifications on the task instead of clearing them because they wrote the description. It never creates a notification — the description itself is not announced to its own author. On later calls (the description already exists) it has the usual meaning: the caller is kept among the recipients of the description-edit notification.

**Responses:**

- `200` — Description updated _(schema: `Comment`)_
- `400` — Description files that cannot be attached (see the `FileCannotBeAttached` response), or a `files[].download_url` that was refused or could not be downloaded: it must be a publicly reachable http(s) URL on port 80/443; redirects, Freelo's own servers and private or local addresses are not fetched, and the file must not exceed 1945 MiB. The error message states the cause. _(schema: `ErrorResponse`)_

---

### `POST /task/{task_id}/finish`

**Mark task as finished**

`operationId`: `finishTask`

Closes a task — moves it to the **finished** state.

**Use cases:**
- Closing a task via an integration (e.g. Zapier "when ticket closed → finish Freelo task")
- Bulk-closing tasks after a release

**Behavior notes:**
- Any running timetracking **on this specific task** is stopped as part of the finish flow.
- Emits `task_finished` event / webhooks.
- Requires the caller to be the assignee, author, or a project manager (Role rules). Otherwise `RoleActionForbiddenException` → 403.
- A task blocked by an unfinished task (a `blocked_by` relation, see `GET /task/{task_id}/relations`) cannot be finished: 403 with the message `Task {task_id} is blocked by a relation.` Finish the blocking task or delete the relation first.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `notify_author` (boolean) — When true, the authenticated caller (the action author) is kept in the notification recipients even though they triggered the action. Useful for automations acting under your own token. Only takes effect if you are otherwise a subscriber/worker/tracking user of the target.

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_
- `403` — The caller may not finish the task, or the task is blocked by an unfinished task. _(schema: `ErrorResponse`)_

---

### `POST /task/{task_id}/move/{tasklist_id}`

**Move task to another tasklist (optionally cross-project)**

`operationId`: `moveTask`

Moves a task into a different tasklist. Target tasklist may belong to the same or a different project.

**Use cases:**
- Re-phasing a task (moving from "Backlog" to "In progress" tasklist)
- Escalating a task between projects (e.g. support → engineering)
- Re-organizing multi-project tasks

**Behavior notes (non-obvious):**
- For **multi-project tasks**, the optional body field `multi_project_task.source_tasklist_id` picks which project-instance to move. When omitted (or set to the primary task's own tasklist), the cross-project move flow runs and applies `work_reports_action` / `custom_fields_action` rules. When it points to a **child task's** tasklist, only that child is moved within its own project, and `work_reports_action` / `custom_fields_action` are **ignored**.
- `work_reports_action` decides what happens to existing work reports on cross-project moves: `move_to_target_project` (default) rebinds them, `keep_on_origin_project` leaves them tied to the origin.
- `custom_fields_action` controls custom-field-value handling when the target project does not have the same custom fields — destructive options (`delete_*`) lose data; `move_to_comments_*` preserves it as a comment.
- Required field on multi-project: if the caller has no ACL on the source tasklist's project, 403.
- A **subtask** cannot be moved on its own: it always stays in its parent's tasklist and moves with it. Passing a subtask's ID with any other tasklist returns 400; move the parent task instead. Passing the parent's own tasklist is a no-op.

**Parameters:**

- `task_id` [path, required] (integer)
- `tasklist_id` [path, required] (integer)

**Request body:**

_Request body_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `work_reports_action` (string enum: move_to_target_project|keep_on_origin_project)
    - `custom_fields_action` (string enum: nothing|delete_what_cant_be_keep|move_to_comments_what_cant_be_keep|delete_all|move_to_comments_all)
    - `multi_project_task` (object) — Optional multi-project task context for moving a specific project instance
    - `notify_author` (boolean) — When true, the authenticated caller (the action author) is kept in the notification recipients even though they triggered the action. Useful for automations acting under your own token. Only takes effect if you already follow the task or the target tasklist — following the task is enough, and if the move takes it out of your reach you get the "moved away" variant that does not name the destination. Ignored when `multi_project_task.source_tasklist_id` points at a child task's tasklist — that flow moves the child within its own project and emits no move notification.

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_
- `400` — The task is a subtask and the target tasklist is not its parent's tasklist _(schema: `ErrorResponse`)_

---

### `PUT /task/{task_id}/position`

**Move a task or a smart subtask to a position**

`operationId`: `setTaskPosition`

Moves the task to the given place among its active siblings, the others shift.

**Behavior notes:**
- A task in a to-do list moves among the to-do list's active top-level tasks. This is not an index in
  `GET /project/{project_id}/tasklist/{tasklist_id}/tasks`, which lists subtasks too.
- A smart subtask (`type: subtask` in `GET /task/{task_id}/subtasks`, addressed by its `task_id`) moves
  among the active subtasks of its parent; `tasklist_id` is ignored.
- A checklist item has no task ID of its own here (404); use `PUT /taskcheck/{taskcheck_id}/position`.
- A multi-project task sits in several to-do lists. Send the ID of the original task (the one task
  listings return) and pick the to-do list with `tasklist_id`; without it, the first to-do list you can
  see is used. The ID of a copy returns 404.
- `position` is the order, not the placement in the mind map.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `TaskPosition`

**Responses:**

- `200` — Task moved _(schema: `SuccessResponse`)_
- `400` — Invalid body, e.g. `position` lower than 1 _(schema: `ErrorResponse`)_
- `402` — The plan of the project owner has expired _(schema: `ErrorResponse`)_
- `403` — Two-factor authentication required, or no access to the to-do list _(schema: `ErrorResponse`)_
- `404` — Task not found, deleted, not accessible, a checklist item, or `tasklist_id` is not a to-do list of the task _(schema: `ErrorResponse`)_
- `409` — The task is not active _(schema: `ErrorResponse`)_

---

### `POST /task/{task_id}/projects`

**Assign task to an additional project (make it multi-project)**

`operationId`: `assignTaskToProject`

Promotes a single-project task into a multi-project task (UVVP) by creating a **child task** in another project, linked to the same logical parent.

**Use cases:**
- Sharing a ticket across departments (e.g. one ticket visible in Sales and Engineering projects)
- Cross-team visibility for long-running initiatives

**Behavior notes:**
- Target project is **derived from the `tasklist_id`** — you pass the tasklist, not the project. The target tasklist must belong to a project the caller has access to, otherwise 403.
- The parent and child are separate task entities: comments, workers and other content are not automatically mirrored between them, so subsequent operations on one do not necessarily affect the other.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `tasklist_id` **required** (integer) — Target tasklist ID (the project is derived from it)

**Responses:**

- `200` — Task assigned to project
- `403` — Forbidden
- `404` — Task or tasklist not found

---

### `DELETE /task/{task_id}/projects/{project_id}`

**Remove task from a secondary project**

`operationId`: `removeTaskFromProject`

Reverses a prior "assign to project" call by deleting the child task that belonged to the specified secondary project. The primary task continues to exist.

**Use cases:**
- Revoking cross-team visibility once a handoff is done
- Cleanup after an accidental multi-project assignment

**Behavior notes:**
- Attempting to remove a task from its **primary** project (the one where it was originally created) is not allowed — that requires `DELETE /task/{task_id}` instead. The endpoint returns 403 `AclException` in that case.
- Returns 404 if the task is not present in the given project at all.

**Parameters:**

- `task_id` [path, required] (integer)
- `project_id` [path, required] (integer)

**Responses:**

- `200` — Task removed from project _(schema: `SuccessResponse`)_
- `403` — Forbidden
- `404` — Task or project not found

---

### `DELETE /task/{task_id}/recurrence`

**Cancel task recurrence**

`operationId`: `deleteTaskRecurrence`

Cancels the recurrence of the whole series (see `PUT`); tasks already created stay. A task without
recurrence is left as is and the call succeeds.

**Responses:**

- `200` — Recurrence cancelled, or there was none _(schema: `SuccessResponse`)_
- `404` — Task not found, or the original task of its series is not accessible or was deleted _(schema: `ErrorResponse`)_

---

### `PUT /task/{task_id}/recurrence`

**Set task recurrence**

`operationId`: `setTaskRecurrence`

Sets the recurrence of the task, or replaces the current one with the whole new setting. A key that is
omitted gets its default; it does not keep the stored value. The current setting is in `recurrence` of
`GET /task/{task_id}`, in the same shape, so it can be sent back with changes.

**Behavior notes:**
- The recurrence belongs to the series: the original task and every task created from it. Called on a
  created task, it changes the recurrence of the whole series.
- A new task (or the reopened one, `only_reactivate_task: true`) is created at midnight of a matching day,
  and only once the previous task of the series is finished.
- Weekly without `days_of_week` repeats on the weekday of `date_start`.
- A series whose original task was deleted (`state: disabled`) cannot be changed here (404).
- A subtask cannot be recurrent under a recurrent parent and vice versa (409).

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `TaskRecurrenceInput`

**Responses:**

- `200` — Recurrence set _(schema: `TaskRecurrence`)_
- `400` — Invalid setting, or a key required by `type`, `end_type` or `monthly_yearly_type` is missing _(schema: `ErrorResponse`)_
- `404` — Task not found, or the original task of its series is not accessible or was deleted _(schema: `ErrorResponse`)_
- `409` — Another recurrent task on the same subtask branch (`error: recurrency_depth_conflict`) _(schema: `ErrorResponse`)_

---

### `GET /task/{task_id}/relations`

**Get task relations**

`operationId`: `getTaskRelations`

Returns all relations for a task (types: `blocked_by`, `blocks`, `related_to`, `duplicate_of`).
Relations to tasks the caller cannot access are filtered out.

Relation type visibility depends on the project owner's plan: `related_to` and `duplicate_of`
require team features; `blocked_by` and `blocks` additionally require business features.
On lower plans the corresponding buckets are returned empty.

Multi-project child task IDs are not queryable here — a direct child ID returns 404.

**Parameters:**

- `task_id` [path, required] (integer)

**Responses:**

- `200` — Task relations
- `403` — Returned when the project owner's plan has no team features, so relations may not be read at all. The task detail (`GET /task/{task_id}`) stays readable in that case and reports an empty `relations` array instead.
- `404` — Returned when the task does not exist, when the caller has no access to the task or its project, or when the requested ID is a multi-project child. Access is indistinguishable from not-found by design.

---

### `POST /task/{task_id}/relations`

**Create task relation**

`operationId`: `createTaskRelation`

Creates a relation between `task_id` and `related_task_id`. The `type` is always interpreted
**from the point of view of `task_id`**, so `blocks` and `blocked_by` describe the same relation
seen from opposite sides.

`related_to` and `duplicate_of` are **symmetric** — both tasks report the same type, so
`duplicate_of` does not record which of the two tasks is the duplicate.

**400 is returned when:**
- `type` is not one of the listed values
- the same pair of tasks is already related
- `related_task_id` is the task itself
- a blocking relation would close a cycle

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `type` **required** (string enum: blocked_by|blocks|related_to|duplicate_of) — Relation type from the point of view of `task_id`. `related_to` and `duplicate_of` are symmetric.
    - `related_task_id` **required** (integer) — The task on the other side of the relation.

**Responses:**

- `200` — Created relation _(schema: `TaskRelation`)_
- `400` — Invalid relation type, duplicate relation, self-relation or cycle detected
- `403` — Returned when the project owner's plan does not allow the requested relation type — `related_to` and `duplicate_of` require team features, `blocked_by` and `blocks` additionally require business features.
- `404` — Returned when either task does not exist, when the caller has no access to it, or when either ID is a multi-project child.

---

### `DELETE /task/{task_id}/relations/{relation_uuid}`

**Delete task relation**

`operationId`: `deleteTaskRelation`

Deletes a relation of `task_id`. The relation may be deleted from either side — passing the
task on either end of the relation works.

**Parameters:**

- `task_id` [path, required] (integer)
- `relation_uuid` [path, required] (string<uuid>) — UUID of the relation, as returned in the `uuid` attribute of a relation.

**Responses:**

- `200` — Relation deleted _(schema: `SuccessResponse`)_
- `400` — `relation_uuid` is not a valid UUID
- `403` — Returned when the project owner's plan does not allow the relation type — `related_to` and `duplicate_of` require team features, `blocked_by` and `blocks` additionally require business features.
- `404` — Returned when the task does not exist, when the caller has no access to it, when no relation with `relation_uuid` exists, or when that relation is not attached to `task_id`.

---

### `DELETE /task/{task_id}/reminder`

**Clear caller's task reminder**

`operationId`: `deleteTaskReminder`

Removes the calling user's personal reminder for the given task.

**Behavior notes:**
- Only the caller's own reminder is deleted — reminders set by other users are unaffected.
- Idempotent: calling with no reminder present returns 200.

**Parameters:**

- `task_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /task/{task_id}/reminder`

**Set reminder on task (for caller)**

`operationId`: `createTaskReminder`

Schedules a **personal** reminder for the calling user on a specific task. The reminder fires a notification to the caller at `remind_at`.

**Use cases:**
- "Ping me about this task at 9 AM tomorrow"
- Snoozing a task for later follow-up

**Behavior notes (non-obvious):**
- Reminders are **per-user** — this endpoint sets a reminder for the caller only. Other tracking users are not affected.
- Calling this endpoint on a task that already has a reminder by the caller **overwrites** the existing `remind_at` (upsert behavior).
- `remind_at` is expected in ISO 8601; the server normalizes it internally.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `remind_at` **required** (string<date-time>) — Naive ISO8601 timestamp in Europe/Prague timezone (no offset). See "Timestamp Format" in API description.

**Responses:**

- `200` — Reminder created

---

### `DELETE /task/{task_id}/total-time-estimate`

**Remove the task's total time estimate**

`operationId`: `deleteTotalTimeEstimate`

Clears the total time estimate for the task.

**Behavior notes:**
- Per-user estimates are **not** removed by this call — delete them separately.
- Idempotent: calling on a task without an estimate returns 200.

**Parameters:**

- `task_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /task/{task_id}/total-time-estimate`

**Create or update the task's total time estimate (upsert)**

`operationId`: `setTotalTimeEstimate`

Sets the total expected effort for a task (aggregated across the team). If a total estimate already exists, it is **updated**; otherwise a new one is created.

**Use cases:**
- Capturing the team-wide effort budget for capacity planning
- Refreshing an estimate after re-scoping

**Behavior notes:**
- Upsert semantics (`TimeEstimateFacade::createOrUpdate`). Calling this endpoint multiple times is safe.
- Per-user estimates are managed separately via `/task/{id}/users-time-estimates/{user_id}` — the total is not automatically derived from per-user sums.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `minutes` **required** (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /task/{task_id}/tracking-users`

**Get task followers**

`operationId`: `getTaskTrackingUsers`

Returns the users following the task. Followers get notified about changes and new comments on the task.

For a multi-project task only followers from projects you have access to are returned.

**Parameters:**

- `task_id` [path, required] (integer)

**Responses:**

- `200` — Users following the task, ordered by name
- `404` — Returned when the task does not exist or the caller has no access to it.

---

### `POST /task/{task_id}/tracking-users/add`

**Add task followers**

`operationId`: `addTaskTrackingUsers`

Adds users to the followers of the task. Existing followers are kept.

**Behavior notes:**
- Users who have no access to the task's tasklist are silently skipped. Check the returned
  `tracking_users` to see which users actually follow the task.
- Users who already follow the task are left unchanged.
- Newly added followers receive a notification.
- For a multi-project task the returned `tracking_users` lists only followers from projects you have access to.
- To replace the whole list at once, use `tracking_users_ids` in Edit task (`POST /task/{task_id}`).

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `users_ids` **required** (array<integer>) — IDs of users to start following the task.

**Responses:**

- `200` — Users following the task after the change
- `400` — `users_ids` is missing, empty, has more than 100 items, or contains a value that is not a positive integer
- `404` — Returned when the task does not exist or the caller has no access to it.

---

### `POST /task/{task_id}/tracking-users/remove`

**Remove task followers**

`operationId`: `removeTaskTrackingUsers`

Removes users from the followers of the task. IDs of users who do not follow the task are ignored.

For a multi-project task, followers from projects you have no access to cannot be removed and are not listed
in the returned `tracking_users`.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `users_ids` **required** (array<integer>) — IDs of users to stop following the task.

**Responses:**

- `200` — Users following the task after the change
- `400` — `users_ids` is missing, empty, has more than 100 items, or contains a value that is not a positive integer
- `404` — Returned when the task does not exist or the caller has no access to it.

---

### `DELETE /task/{task_id}/users-time-estimates/{user_id}`

**Remove per-user time estimate**

`operationId`: `deleteUserTimeEstimate`

Clears the per-user time estimate of the given user on this task.

**Behavior notes:**
- The task's total estimate is unaffected.
- Idempotent: calling on a missing estimate returns 200.

**Parameters:**

- `task_id` [path, required] (integer)
- `user_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /task/{task_id}/users-time-estimates/{user_id}`

**Set per-user time estimate on a task (upsert)**

`operationId`: `setUserTimeEstimate`

Upserts a **per-user** time estimate — how much effort the given `user_id` is expected to spend on this task.

**Use cases:**
- Project-manager capacity planning (assigning hours to each teammate)
- Feeding a billing estimate where each worker has a different rate

**Behavior notes:**
- Upsert semantics (`TimeEstimateUserFacade::createOrUpdate`).
- Does **not** automatically update the total time estimate — manage totals separately via `/task/{id}/total-time-estimate`.
- The `user_id` must be an assignable worker of the task's tasklist; otherwise 403 / 404 depending on ACL.

**Parameters:**

- `task_id` [path, required] (integer)
- `user_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `minutes` **required** (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `DELETE /taskcheck/{taskcheck_id}`

**Delete a simple checklist item**

`operationId`: `deleteTaskcheck`

Soft-deletes a simple checklist item (a `tasks_checks` row with no smart-task counterpart). A smart taskcheck id returns 404 — use `DELETE /task/{task_id}` for those.

**Parameters:**

- `taskcheck_id` [path, required] (integer) — ID of the taskcheck (`tasks_checks.id`)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /taskcheck/{taskcheck_id}`

**Edit a simple checklist item**

`operationId`: `editTaskcheck`

Updates a simple checklist item (a `tasks_checks` row with no smart-task counterpart). Only `name` and `worker` are editable; sending `priority_enum`, `priority`, `due_date` or `due_date_end` returns 400. A smart taskcheck id (one whose checklist item has its own `tasks.id`) returns 404 — use `POST /task/{task_id}` for those.

**Parameters:**

- `taskcheck_id` [path, required] (integer) — ID of the taskcheck (`tasks_checks.id`)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `name` (string)
    - `worker` (integer) — User id of the worker to assign. Pass `null` to clear.
    - `notify_author` (boolean) — When true, the authenticated caller (the action author) is kept in the notification recipients even though they triggered the action. Useful for automations acting under your own token. Only takes effect if you are otherwise a subscriber/worker/tracking user of the target.

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /taskcheck/{taskcheck_id}/activate`

**Reopen a finished simple checklist item**

`operationId`: `activateTaskcheck`

Moves a simple checklist item from the **finished** state back to **active**. A smart taskcheck id returns 404 — use `POST /task/{task_id}/activate` for those.

**Parameters:**

- `taskcheck_id` [path, required] (integer) — ID of the taskcheck (`tasks_checks.id`)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /taskcheck/{taskcheck_id}/finish`

**Mark a simple checklist item as finished**

`operationId`: `finishTaskcheck`

Moves a simple checklist item to the **finished** state. A smart taskcheck id returns 404 — use `POST /task/{task_id}/finish` for those.

**Parameters:**

- `taskcheck_id` [path, required] (integer) — ID of the taskcheck (`tasks_checks.id`)

**Request body:**

_Request body_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `notify_author` (boolean) — When true, the authenticated caller (the action author) is kept in the notification recipients even though they triggered the action. Useful for automations acting under your own token. Only takes effect if you are otherwise a subscriber/worker/tracking user of the target.

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `GET /tasklist/{tasklist_id}/finished-tasks`

**Get finished tasks in a tasklist**

`operationId`: `getFinishedTasks`

Paginated list of **finished** (closed) tasks inside a given tasklist. Optionally narrow by a fulltext search of the task name.

**Use cases:**
- Archive / history view of what's been completed in a tasklist
- Retrospective reports on delivered scope
- Finding a specific closed task by name for reactivation

**Behavior notes:**
- `search_query` is an Elasticsearch-backed fulltext match on the task name; when omitted, all finished tasks in the tasklist are returned (paginated).
- Active tasks are **not** included — use `/project/{pid}/tasklist/{tid}/tasks` for those.
- `minutes` and `cost` of each task depend on the caller: the project owner and commanders get the total of all work reports; other users get the sum of their own work reports and the reports shared with them; users not allowed to see work reports (e.g. guests) get `0`. Work on smart subtasks counts towards the parent task.

**Parameters:**

- `tasklist_id` [path, required] (integer)
- `search_query` [query] (string)
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

### `POST /tasks/relations`

**Find task relations in bulk**

`operationId`: `findTaskRelationsBulk`

Returns relations for a list of tasks. Each item in the response contains the task ID
and its relations (types: `blocked_by`, `blocks`, `related_to`, `duplicate_of`).

Tasks the caller cannot access (missing project ACL, insufficient plan, or the ID being
a multi-project child) are silently omitted from the response — the endpoint never
reports per-task 403/404. This mirrors the single-task GET which returns 404 for the
same cases.

Plan-gated types: `related_to` and `duplicate_of` require team features;
`blocked_by` / `blocks` additionally require business features. On lower plans the
corresponding items are simply missing from the per-task relation list.

Duplicate task_ids are deduplicated internally; the response contains at most one
entry per task.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `task_ids` **required** (array<integer>) — List of task IDs (1–100 items).

**Responses:**

- `200` — Relations grouped by task ID
- `400` — Invalid request body

---

## Time Tracking

### `POST /timetracking/edit`

**Edit the running time tracking session**

`operationId`: `editTimeTracking`

Updates the caller's currently running session — typically used to switch the tracked task or change the note mid-flight without losing elapsed time.

**Use cases:**
- Switching context (another task) without stopping + starting
- Fixing a wrong `note` entered at start
- Reassigning general (no-task) tracking to a task

**Behavior notes:**
- There is no session ID — the endpoint always targets the caller's single active session.
- Returns HTTP **409 Conflict** with `"Timetracking is not running."` if no session is active.
- Setting `task_id=null` disassociates the session from any task (continues as general work).
- All body fields are partial — only fields present in the payload are updated; omitted fields keep their current value.
- Passing `date_reported` rewrites the session's start time (e.g. to backdate a forgotten timer). Elapsed duration on `/timetracking/stop` is computed from this value to "now".

**Request body:**

_Request body_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `task_id` (integer) — ID of the task to reassign the session to. Can be used to switch tasks on an active session.
    - `note` (string) — Updated note for the time tracking session.
    - `date_reported` (string<date-time>) — New start timestamp for the running session (ISO 8601, e.g. `2026-05-07T09:00:00+02:00`). Used to correct or backdate the timer's start time. The work report produced by `/timetracking/stop` will compute its duration from this value.

**Responses:**

- `200` — Time tracking session updated
- `409` — No time tracking is currently running for this user _(schema: `ErrorResponse`)_

---

### `POST /timetracking/start`

**Start a time tracking session**

`operationId`: `startTimeTracking`

Starts a new timer ("work running") for the authenticated caller. Each user may have **at most one** active session at any time.

**Use cases:**
- User begins working on a task
- Integration starts timer when a ticket moves to "in progress"

**Behavior notes (non-obvious):**
- Only one running session per user — attempting to start while one is already running returns HTTP **409 Conflict** with message `"Timetracking is already running."`. Call `/timetracking/stop` first (or `/timetracking/edit` to reassign the current session).
- All body fields are **optional**. `task_id` is nullable — you can track general work not tied to a specific task.
- `date_reported` defaults to "now" (server time) if not provided. Passing an explicit `date_reported` backdates the session's start time.
- Returns the UUID of the newly created running-work record.

**Request body:**

_Request body_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `task_id` (integer) — ID of the task to track time for. Optional — if not provided, time tracking starts without a task assignment.
    - `note` (string) — Optional note for the time tracking session.

**Responses:**

- `200` — Time tracking started successfully
- `409` — Time tracking is already running for this user _(schema: `ErrorResponse`)_

---

### `GET /timetracking/status`

**Get current time tracking status**

`operationId`: `getTimeTrackingStatus`

Returns the caller's currently running session with task context, note, labels, billability, and cost info.

**Use cases:**
- Polling whether the user is currently tracking time
- Rendering a "you are tracking X since HH:MM" indicator
- Verifying state before issuing a `/timetracking/edit` / `/stop`

**Behavior notes (non-obvious):**
- **Returns HTTP 204 No Content** when no session is active — **not 404 and not a 200 with empty body**. Callers must treat 204 as a valid "nothing running" state.
- `cost`, `is_cost_fixed`, `is_billable`, `project_setting` reflect what would land in a work report if stopped right now.

**Responses:**

- `200` — Active time tracking session details.
- `204` — No time tracking session is currently running.

---

### `POST /timetracking/stop`

**Stop the running time tracking session**

`operationId`: `stopTimeTracking`

Stops the caller's currently running timer and converts it into a finalized **work report**. Returns the resulting work report.

**Use cases:**
- User ends work on a task
- Integration stops timer on ticket closure

**Behavior notes:**
- No request body. The endpoint always targets the caller's own active session (one per user).
- Returns HTTP **409 Conflict** with `"Timetracking is not running."` when no session is active.
- The produced work report inherits the task, note, and `date_reported` set at start / edit time. Minutes are computed from the start time to now.

**Responses:**

- `200` — Time tracking stopped and work report created _(schema: `WorkReport`)_
- `409` — No time tracking is currently running for this user _(schema: `ErrorResponse`)_

---

## Users

### `DELETE /user/{user_id}/out-of-office`

**Disable user's out-of-office**

`operationId`: `disableOutOfOffice`

Clears the user's OOO window. Idempotent — calling on a user who is not OOO returns 200.

**Use cases:**
- Ending OOO early when the user returns sooner than planned
- Cleanup flows after a scheduled OOO has elapsed

**Behavior notes:**
- Same ACL as POST on this path (coworker + verified e-mail domain for another user, otherwise `400`; unknown `user_id` → `404`).

**Parameters:**

- `user_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_
- `400` — The target is another user who is not the caller's coworker, or whose e-mail domain the caller has not verified _(schema: `ErrorResponse`)_
- `404` — User not found _(schema: `ErrorResponse`)_

---

### `GET /user/{user_id}/out-of-office`

**Get out-of-office status of a user**

`operationId`: `getOutOfOffice`

Returns the stored out-of-office (OOO) window for the given user — normally ongoing or future — or `null` if none is set. Only one window per user is stored. Elapsed windows are removed by a daily cleanup job, so a window that has just ended may still be returned until it runs.

**Use cases:**
- Showing OOO badge next to assignees
- Letting automations re-route assignments while the user is away

**Behavior notes:**
- The caller may always read their own OOO. Another user's OOO is readable when the target is the caller's coworker (shares an active project the caller owns or is invited to) — the same people whose absence the app shows. Otherwise `400` (a not-a-coworker message). Reading does **not** require a verified e-mail domain; only writing does. A non-existent `user_id` returns `404`.
- Dates are returned in UTC with a `Z` suffix — an exception to the general "Timestamp Format".

**Parameters:**

- `user_id` [path, required] (integer)

**Responses:**

- `200` — Successful response
- `400` — The target is another user who is not the caller's coworker _(schema: `ErrorResponse`)_
- `404` — User not found _(schema: `ErrorResponse`)_

---

### `POST /user/{user_id}/out-of-office`

**Enable / overwrite user's out-of-office**

`operationId`: `enableOutOfOffice`

Sets or overwrites the out-of-office window for the given user.

**Use cases:**
- Self-service: user sets their own vacation
- HR / PM sets a coworker's OOO on their behalf (requires a verified e-mail domain, see below)

**Behavior notes:**
- ACL: the caller may always set their own OOO. For another user, both must hold: (1) the target is the caller's coworker (shares an active project the caller owns or is invited to), and (2) the caller has verified the target user's e-mail domain (domain verification, a Business feature). Otherwise `400` (`Domain '…' is not verified`, or a not-a-coworker message). This is stricter than GET, which needs the coworker relation only. Unknown `user_id` → `404`.
- Calling this on a user who already has an OOO **overwrites** the existing window (not appended).
- `date_to` must be `>= date_from`, otherwise 400.
- Accepts ISO 8601 with an offset or `Z` (the instant is preserved) or a naive value, read as Europe/Prague. GET returns the window in UTC.

**Parameters:**

- `user_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `out_of_office` **required** (object)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_
- `400` — The target is another user who is not the caller's coworker, or whose e-mail domain the caller has not verified; or invalid dates (`date_to` before `date_from`, unparsable value) _(schema: `ErrorResponse`)_
- `404` — User not found _(schema: `ErrorResponse`)_

---

### `GET /users`

**Get all coworkers visible to caller**

`operationId`: `getAllUsers`

Paginated list of users the authenticated caller shares at least one **active** project with — effectively their current "coworkers book".

**Use cases:**
- Populating an assignee picker outside of a project context
- Building a company-wide people directory scoped to the caller's network
- Resolving email → user ID for offline users

**Behavior notes:**
- Returns only **active sharing connections**: users who are currently workers or owners of at least one of the caller's active projects (workers' user accounts must also be in active state).
- Archived / deleted / template projects are **not** considered when computing the result set.
- Historical co-workers (people the caller used to share a project with but no longer does) are **not** returned. For a full historical view of past collaborators, use the Freelo web application.

**Parameters:**

- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response

---

### `POST /users/manage-workers`

**Invite users (by email or ID) to one or more projects**

`operationId`: `inviteUsersToProjects`

Invites existing users (by `users_ids`) and/or external people (by `emails`) to one or more projects. Emails for users who don't exist yet trigger user creation.

**Use cases:**
- Onboarding a batch of new teammates to a shared project
- Granting access to an existing teammate in additional projects
- Programmatic project invitations from an HR / CRM integration

**Behavior notes (non-obvious):**
- Exactly one of `emails` or `users_ids` must be non-empty. Sending both empty → `400` with message "At least one of the following fields must be filled: emails, users_ids".
- When `users_ids` is non-empty, `projects_ids` **must** also be non-empty (you can't invite an existing user to "nothing"). For email-only invitations, `projects_ids` is still required logically because invites target projects.
- Emails that do not match any existing user trigger **user creation** — the new users are returned in `newly_created_users`. This is the primary way to provision external collaborators.
- `acl_tasklists` scopes the invitation to a subset of tasklists in the target projects (ACL workers). Omit to grant full project access.
- Every tasklist in `acl_tasklists` must belong to one of `projects_ids` where the caller is a project manager. A tasklist that does not exist, is deleted or belongs to another project → `400` with message "Tasklist with ID {id} is not in any of projects_ids." and nobody is invited.
- `acl_tasklists` is not applied to users whose tasklist access cannot be narrowed (the project owner, project managers, business account captains) — they keep full project access.
- `acl_tasklists` is applied per project: a project from `projects_ids` with none of its tasklists listed gives full access to that project. For a user who already works in a project, the listed tasklists replace their current tasklist access there.
- The endpoint enforces `api_only_invite=true` internally — plan-limit side effects match the same flow as email-based invites from the UI. Exceeding the account's user-seat plan throws `PlanExceededException` (429/403 depending on context).
- The `removed_users_from_projects` key in the response is populated only when some ACL adjustment implicitly removed workers (e.g. narrowing tasklist ACLs). It is not used for "deletion" requests.

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `projects_ids` **required** (array<integer>) — **Planned:** IDs sent as integer-valued strings (`"123"`) are cast to integers today; they will return `400`.
    - `emails` (array<string<email>>)
    - `users_ids` (array<integer>) — **Planned:** IDs sent as integer-valued strings (`"123"`) are cast to integers today; they will return `400`.
    - `acl_tasklists` (array<integer>) — Tasklist IDs the invited users get access to. Each must belong to one of `projects_ids` where the caller is a project manager. Omit for full project access. **Planned:** IDs sent as integer-valued strings (`"123"`) are cast to integers today; they will return `400`.

**Responses:**

- `200` — Users invited
- `400` — Invalid body or a tasklist in `acl_tasklists` outside the caller's `projects_ids` _(schema: `ErrorResponse`)_

---

### `GET /users/me`

**Authentication health check**

`operationId`: `getUsersMe`

Verifies that the provided credentials are valid.
Returns 200 with the authenticated user's information.
Returns 401 when credentials are invalid or missing.

**Responses:**

- `200` — Authentication is valid
- `401` — Invalid or missing credentials

---

### `GET /users/project-manager-of`

**List users who made me their project manager**

`operationId`: `getProjectManagerOf`

Returns the list of users (project owners) who have promoted the authenticated caller to be **their** project manager. Use to discover on whose behalf the caller may act across projects.

**Use cases:**
- UI "Acting on behalf of" selector for PMs managing multiple clients
- Scoping automations to users the caller has delegated authority for

**Responses:**

- `200` — Successful response _(schema: `array<UserBasic>`)_

---

## Work Reports

### `POST /task/{task_id}/work-reports`

**Log a work report on a task**

`operationId`: `createWorkReport`

Creates a finalized work report (time entry) directly on a task — bypassing the timetracking flow. Useful for retroactively logging work.

**Use cases:**
- Logging hours after the fact (Monday morning timesheet entry)
- Importing time data from external timesheet systems
- Manual adjustments on behalf of another worker

**Behavior notes:**
- `worker_id` defaults to the caller if omitted. To log time for a different user, the caller must be the project's owner / commander / have reporting rights; otherwise `WorkerHasNoAccessToTasklistException` → 400.
- A task the caller cannot access returns `404`, the same as for a missing task.
- `date_reported` defaults to today if omitted; pass an explicit date to backdate.
- `cost` uses the string currency-amount format (e.g. `"100025"` = 1000.25). If omitted, the server derives it from the worker's hourly rate × minutes.
- 400 `WorkReportCanNotBeCreatedException` fires if the combination (project state, tasklist ACL) disallows logging time.

**Parameters:**

- `task_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `date_reported` (string) — Start timestamp of the work session. Accepts either a full ISO 8601 datetime (`2026-05-08T08:00:00+02:00`) or a date-only string (`2026-05-08`). Datetime form records the exact start moment; date-only defaults to start of day.
    - `worker_id` (integer) — User whose time is logged. Defaults to the caller. Returned as `worker`.
    - `minutes` **required** (integer)
    - `cost` (string) — Currency amount (2 decimal places × 100)
    - `note` (string)

**Responses:**

- `200` — Work report created _(schema: `WorkReport`)_

---

### `GET /work-reports`

**Get work reports (paginated, filterable)**

`operationId`: `getWorkReports`

Returns work reports — finalized time entries — filtered by project, user, task, label, or date.

**Use cases:**
- Time-sheet exports
- Billing calculations
- Utilization reporting per user

**Behavior notes (non-obvious):**
- `cost` is always in the currency of the report's project (`cost.currency`). Nothing is converted and reports are not filtered by currency. When summing across projects, group by `cost.currency`.
- `with_own_taskless=1` **automatically scopes the query to the caller's own user** — i.e. it implicitly adds caller to `users_ids[]`. If you need all users' taskless reports, you need elevated permissions and a different endpoint (not exposed here).
- `tasks_labels[]` accepts label UUIDs, not names or IDs.
- Reports from projects where the caller is not allowed to see work reports (e.g. as a guest) are left out. If that applies to every project in scope (`projects_ids[]`, or all the caller's projects when omitted), the response is `403`, also with `with_own_taskless=1`.
- `date_edited_from` returns reports with `date_edited >= value` — useful for incremental sync.
- `worker` is the user whose time the report represents (the `worker_id` sent to `POST /task/{task_id}/work-reports`), `author` is the user who logged it, as in the other work report endpoints. Until 2026-11 this endpoint returned the two swapped.

**Parameters:**

- `projects_ids[]` [query] (array<integer>)
- `users_ids[]` [query] (array<integer>) — Filters by the user whose time the report represents — the `author` field in this response.
- `tasks_ids[]` [query] (array<integer>)
- `tasks_labels[]` [query] (array<string<uuid>>) — UUIDs for task labels
- `date_reported_range[date_from]` [query] (string<date>)
- `date_reported_range[date_to]` [query] (string<date>)
- `date_add_range[date_from]` [query] (string<date>)
- `date_add_range[date_to]` [query] (string<date>)
- `date_edited_from` [query] (string<date>)
- `with_own_taskless` [query] (integer enum: 0|1) — Include the authenticated user's work reports without an associated task. Automatically filters by the authenticated user. Pass `1` to enable, `0` to disable. **Planned:** any other value (`true`, `false`, …) is read as `0` today; it will return `400`. Mutually exclusive with `users_ids[]`.
- `p` [query] (integer) — Page number (starting from 0). Alias of `page` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.
- `page` [query] (integer) — Page number (starting from 0). Alias of `p` — `p` takes precedence when both are provided. **Planned:** a value that is not an integer is cast today: the leading integer is used (`1,order_by=date_add` and `1.5` are page 1, the rest is ignored), text with no leading number is page 0; it will return `400`. Join query parameters with `&`.

**Responses:**

- `200` — Successful response
- `403` — The caller is not allowed to see work reports in any project in scope (e.g. a guest) _(schema: `ErrorResponse`)_

---

### `DELETE /work-reports/{work_report_id}`

**Delete a work report**

`operationId`: `deleteWorkReport`

Permanently removes a work report.

**Use cases:**
- Correcting duplicate entries
- Removing a report logged by mistake

**Behavior notes:**
- ACL: only the report author or project admin (owner / commander) can delete. Other users get `404`, the same as for a missing report (hiding existence).

**Parameters:**

- `work_report_id` [path, required] (integer)

**Responses:**

- `200` — Successful response _(schema: `SuccessResponse`)_

---

### `POST /work-reports/{work_report_id}`

**Edit an existing work report**

`operationId`: `editWorkReport`

Updates minutes, cost, date, note, or re-targets the report at a different task.

**Use cases:**
- Fixing a mistyped duration
- Reassigning a work report to the correct task
- Adjusting billable cost manually

**Behavior notes:**
- `task_id` can be changed to **re-parent** the report to a different task — ACL is re-checked against the new task.
- ACL rules: the report author and the project owner/commander can edit; other users get `NotFoundException` (hiding existence), also for an empty body.
- Omitted fields keep their stored value. `minutes` must be an integer or an integer-valued
  string; any other value is rejected with `400`, it is never silently stored as `0`.

**Parameters:**

- `work_report_id` [path, required] (integer)

**Request body:**

_Request body (required)_

- Content-Type: `application/json`
- Schema: `object`
- Properties:
    - `minutes` (integer)
    - `cost` (string)
    - `date_reported` (string) — Start timestamp of the work session. Accepts either a full ISO 8601 datetime (`2026-05-08T08:00:00+02:00`) or a date-only string (`2026-05-08`). Datetime form records the exact start moment; date-only defaults to start of day.
    - `note` (string) — Note for the work report. Pass `null` to clear an existing note. Empty string is rejected.
    - `task_id` (integer) — ID of the task this work report belongs to. Pass `null` to detach the report from its current task.

**Responses:**

- `200` — Work report updated _(schema: `WorkReport`)_

---
