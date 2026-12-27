# Ibexa Migration Bundle for Ibexa 6 (Cohesivo)

This bundle makes it easy to programmatically deploy changes to Ibexa
database structure and contents, using migration definition files that are
versioned alongside your code.

Ibexa 6 was renamed to Cohesivo. This bundle is intended for the
open-source edition, which does not ship an ibexa/migration bundle, and
provides the migration functionality for it.

It descends from
[mrk-te/ibexa-migration-bundle2](https://github.com/mrk-te/ibexa-migration-bundle2)
(the Ibexa 5 line), which itself descends from
[kaliop/ezmigrationbundle](https://github.com/kaliop-uk/ezmigrationbundle)
via [tanoconsulting/ibexa-migration-bundle](https://github.com/tanoconsulting/ibexa-migration-bundle).
It is inspired by the DoctrineMigrationsBundle.

*Many thanks to [Wizhippo](https://github.com/wizhippo) for having started
this version, and kindly donated the code!*

## Requirements

* PHP `^8.5`
* Ibexa 6.0 (Cohesivo)
* Symfony `^8.1`
* Doctrine DBAL `^4.0`

For Ibexa 5, use
[mrk-te/ibexa-migration-bundle2](https://github.com/mrk-te/ibexa-migration-bundle2).
For Ibexa 4, head on to
[tanoconsulting/ibexa-migration-bundle](https://github.com/tanoconsulting/ibexa-migration-bundle).

## Installation

```bash
composer require 'vardumper/ibexa-migration-bundle'
```

Then make sure the bundle is active, generally by editing
`config/bundles.php`:

```php
vardumper\IbexaMigrationBundle\VardumperIbexaMigrationBundle::class => ['all' => true],
```

### Flex recipe

A [Symfony Flex](https://symfony.com/doc/current/setup/flex.html) recipe
is maintained in this repository under `vardumper/ibexa-migration-bundle/4.0/`
and published to a `flex/main` endpoint branch by CI. To use it, register
the endpoint in your project's `composer.json`:

```json
"extra": {
    "symfony": {
        "endpoint": "https://api.github.com/repos/vardumper/ibexa-migration-bundle/contents/index.json?ref=flex/main"
    }
}
```

The recipe enables the bundle for all environments and copies
`Resources/config/ibexa_migration.yaml` into `config/packages/`.

### Checking that the bundle is installed correctly

Running `php bin/console` should list the following new commands:

```
kaliop
  kaliop:migration:generate
  kaliop:migration:mass_migrate
  kaliop:migration:migrate
  kaliop:migration:migration
  kaliop:migration:resume
  kaliop:migration:status
```

## Getting started

### Generating a new, empty migration definition file

```bash
php bin/console kaliop:migration:generate --format=yml
```

This creates a skeleton file in `src/KaliopMigrations/` (the directory is
created if it does not exist), named `YYYYMMDDHHMMSS_placeholder.yml`.
You are encouraged to rename the `placeholder` part to something more
meaningful, but keep the timestamp and underscore, as well as the extension.

Pass a bundle name to generate the file inside that bundle instead:

```bash
php bin/console kaliop:migration:generate --format=yml MyBundle my_migration
```

To generate a migration for an existing entity (content, content type,
role, section, …), use `--type`, `--match-type` and `--match-value`:

```bash
php bin/console kaliop:migration:generate --type=content --match-type=content_id --match-value=10,14 --lang=all
php bin/console kaliop:migration:generate --type=role --mode=update --match-type=identifier --match-value=Anonymous
```

Run `php bin/console kaliop:migration:generate --list-types` to see all
available types and their match conditions.

### Listing all migrations and their status

```bash
php bin/console kaliop:migration:status
```

The list of already applied migrations is stored in the database, in a
table named `kaliop_migrations`. The bundle creates the table
automatically if needed. A second table, `kaliop_migrations_contexts`,
stores per-migration execution context. Both names can be changed via the
Symfony parameters `kaliop_migration_bundle.table_name` and
`kaliop_migration_bundle.context_table_name` (see
[Configuration](#configuration)).

### Applying migrations

```bash
php bin/console kaliop:migration:migrate
```

To apply a single migration file, pass its path:

```bash
php bin/console kaliop:migration:migrate --path=src/MyBundle/KaliopMigrations/20240101000000_my_migration.yml
```

Passing a directory executes all migration definitions contained in it.

Useful options:

* `--force` (`-f`) — re-execute migrations already DONE, SKIPPED or FAILED.
  Use with great care!
* `--ignore-failures` (`-i`) — keep executing even if one migration fails.
  By default execution stops at the first failure.
* `--no-transactions` (`-u`) — do not wrap each migration in a repository
  transaction. Unsafe, but needed for some legacy slot handlers.
* `--separate-process` (`-p`) — run each migration in its own PHP process.
  Safer if migrations leak memory, a tad slower.
* `--set-reference` — inject references into the migration, e.g.
  `--set-reference content_id_ref:42`.

Note: migrations execute as the admin user with ID 14 by default. Without
that user account in the database, specify another admin account with the
`-a` / `--admin-login` flag.

### Parallel execution

`kaliop:migration:mass_migrate` executes available migration definitions
using parallelism (default concurrency 2, adjustable with `-r`).

### Resuming suspended migrations

`kaliop:migration:resume` restarts migrations that were suspended during a
previous run (see the `snooze` / `suspend` DSL steps).

### Manually managing migrations

`kaliop:migration:migration` inspects and edits the migrations table
directly:

```bash
php bin/console kaliop:migration:migration --info migration_name
php bin/console kaliop:migration:migration --delete migration_name
php bin/console kaliop:migration:migration --fail migration_name
php bin/console kaliop:migration:migration --add /path/to/migration_definition.yml
```

The easiest way to re-execute a migration in `failed` status is to remove
it from the migrations table with `--delete`, then run `migrate` again.

## Editing migration files

Each migration definition consists of a series of steps, where each step
defines an action. A simple example creating a `folder` content:

```yaml
-
    mode: create
    type: content
    content_type: folder
    parent_location: 2
    attributes:
        name: hello world
```

In a YAML migration, you can execute the following types of actions:

* creation, update and deletion of [Contents](Resources/doc/DSL/Contents.yml)
* creation, update and deletion of [ContentTypes](Resources/doc/DSL/ContentTypes.yml)
* creation, update and deletion of [ContentTypeGroups](Resources/doc/DSL/ContentTypeGroups.yml)
* deletion of [Content Versions](Resources/doc/DSL/ContentVersions.yml)
* creation and deletion of [Languages](Resources/doc/DSL/Languages.yml)
* creation, update and deletion of [Locations](Resources/doc/DSL/Locations.yml)
* creation, update and deletion of [ObjectStates](Resources/doc/DSL/ObjectStatesAndGroups.yml)
* creation, update and deletion of [ObjectStateGroups](Resources/doc/DSL/ObjectStatesAndGroups.yml)
* creation, update and deletion of [Roles](Resources/doc/DSL/RolesAndPolicies.yml)
* creation, update and deletion of [Sections](Resources/doc/DSL/Sections.yml)
* creation and deletion of [Tags](Resources/doc/DSL/Tags.yml) (from the Netgen Tags Bundle)
* creation and deletion of [URL aliases](Resources/doc/DSL/UrlAliases.yml) and [wildcards](Resources/doc/DSL/UrlWildcards.yml)
* creation, update and deletion of [Users](Resources/doc/DSL/UsersAndGroups.yml)
* creation, update and deletion of [UserGroups](Resources/doc/DSL/UsersAndGroups.yml)
* purging and recovering Contents from the [Trash](Resources/doc/DSL/Trash.yml)
* creation, appending, copy, renaming and deletion of [files](Resources/doc/DSL/Files.yml)
* execution of [SQL queries](Resources/doc/DSL/SQL.yml)
* execution of [command-line scripts](Resources/doc/DSL/Processes.yml)
* execution of methods of Symfony services](Resources/doc/DSL/Services.yml)
* execution of [php functions and static methods](Resources/doc/DSL/PHP.yml)
* execution of [http calls](Resources/doc/DSL/HTTP.yml)
* sending of [email](Resources/doc/DSL/Mails.yml)
* looping over [arrays](Resources/doc/DSL/Loops.yml) and executing one of the above actions on each element
* canceling, snoozing or suspending the [migration itself](Resources/doc/DSL/Migrations.yml)
* generating and saving new [migration definitions](Resources/doc/DSL/MigrationDefinitions.yml)

More details on all supported migration-language features are in the
[DSL Language description](Resources/doc/DSL/README.md). Cookbook examples
for common tasks live in [Resources/doc/Cookbook/](Resources/doc/Cookbook/).

## Custom migrations

For more specific needs, you can also use two other types of migrations:
SQL migrations and PHP migrations.

### SQL migrations

```bash
php bin/console kaliop:migration:generate create-new-table --format=sql
```

This creates a file such as
`src/KaliopMigrations/20240101000000_mysql_create-new-table.sql`.

*NB* if you rename an SQL file, keep in mind that the database type it
applies to is the part of the filename between the first and second
underscore characters. Executing a `mysql` migration on a PostgreSQL
install will fail. Create a specific SQL migration for each database type
you need.

*NB* you can also save SQL statements in a YAML migration file. This gives
you access to more options, such as setting and resolving references, and
YAML files do not need the database type in their name.

*NB* if the SQL statement (or statements) is too long, the migration might
fail or be only partially applied, in some cases (such as with MySQL)
without even reporting an error. If you need to execute multiple, long
queries, split them into many `.sql` migrations, or into one `.yml`
migration with SQL steps.

### PHP migrations

```bash
php bin/console kaliop:migration:generate AMigrationClass --format=php
```

This creates `src/KaliopMigrations/20240101000000_AMigrationClass.php`.
The class must implement
`vardumper\IbexaMigrationBundle\API\MigrationInterface`; the Symfony
container is passed to the migration class so it can access all services
and parameters it needs.

*NB* if you rename a PHP file, keep in mind that the filename and the name
of the class it contains are tied — the standard autoloading mechanism of
the application does not apply when loading migration definitions. This is
also why PHP migration classes must not use namespaces.

*NB* it is also possible to run any method of any existing Symfony service
just by declaring it as a migration step in a YAML migration. See the
[relevant DSL](Resources/doc/DSL/Services.yml) for details.

## Transactions and rolling back changes

By default the bundle runs each migration in a database transaction. If a
step fails, all previous steps are rolled back and the database is left in
its original state. To execute migration steps in separate transactions,
create a separate migration file for each step, or use the `-u`
(`--no-transactions`) flag.

Unlike the Doctrine Migrations Bundle, this bundle does not support
rolling back changes. Given the nature of the Ibexa API, rolling back
changes to Content is not an easy feat. We recommend always taking a
database snapshot before applying migrations, and use it in case you need
to roll back your changes. Another approach consists in writing a separate
migration to undo the changes.

## Configuration

The bundle has no configuration tree; behaviour is tuned through Symfony
parameters defined in `Resources/config/services.yml`. Override them in
your own `services.yaml`:

```yaml
parameters:
    kaliop_migration_bundle.version_directory: 'KaliopMigrations'  # default
    kaliop_migration_bundle.table_name: 'kaliop_migrations'        # default
    kaliop_migration_bundle.context_table_name: 'kaliop_migrations_contexts'  # default
    kaliop_migration_bundle.query_limit: 2147483647                # default
```

`version_directory` is the directory (relative to a bundle's root, or to
`src/` when no bundle is given) where generated migration definitions are
placed.

## Customizing the migration logic via Event Listeners

An easy way to hook up custom logic to the execution of migrations —
without implementing your own customized action executors — is to use
Event Listeners.

Two events are fired *for each step* during execution of migrations:

* `ibexa_migration.before_execution` — listeners receive a `BeforeStepExecutionEvent`
* `ibexa_migration.step_executed` — listeners receive a `StepExecutedEvent`

An event is fired when a migration fails because a step throws a specific
migration abort exception:

* `ibexa_migration.migration_aborted` — listeners receive a `MigrationAbortedEvent`

An event is fired when a migration is being generated using the
`kaliop:migration:generate` command, allowing to alter the data that will
be serialized as migration steps:

* `ibexa_migration.migration_generated` — listeners receive a `MigrationGeneratedEvent`

Declare tagged services, for example:

```yaml
my.step_executed_listener:
    class: App\Helper\StepExecutedListener
    tags:
        - { name: kernel.event_listener, event: ibexa_migration.step_executed, method: onStepExecuted }
```

```php
use vardumper\IbexaMigrationBundle\API\Event\StepExecutedEvent;

class StepExecutedListener
{
    public function onStepExecuted(StepExecutedEvent $event)
    {
        // do something...
    }
}
```

Event Subscribers are supported as an alternative to Event Listeners, as
is standard with Symfony projects.

## Extending the bundle

The bundle has been designed to be easily extended in many ways, such as:

* adding support for custom/complex field types
* adding support for completely new actions in the YML definitions
* adding support for a new file format for storing migration definitions
* adding support for new resolvers for custom references in migration definitions
* taking over the way that migration definitions are loaded from the filesystem or stored in the database

For the first four options, all you need to do is create a service and give
it an appropriate tag (the class implementing the service should of course
implement an appropriate interface). To find out the names of the tags you
need to implement, as well as for all the other services which you can
override, take a look at the
[services.yml file](Resources/config/services.yml).

It is also possible to define custom event listeners/subscribers to expand
migration execution logic. See the dedicated paragraph above for more
details.

## Known issues and limitations

* Unlike the Doctrine Migrations Bundle, this bundle does not support
  rollback of changes. Read above for the reason why.

* If you use the Doctrine Migrations Bundle to manage your schema, you will
  get spurious SQL created to handle the database tables belonging to this
  bundle. The best workaround is to use the `filter-expression` parameter
  on the command line when running `doctrine:migrations:diff` and friends,
  with a value of `kaliop_migrations_*`.

* Fatal errors when running a migration can manifest themselves when using
  the Solr search engine bundle. In this case the problem is compounded by
  the fact that, even if a node or object is sent to Solr from within a
  database transaction, the Solr search index might be configured to only
  commit received data within a short time delay. Known workarounds:

    * separate your migration steps into separate migrations
    * run the migrations each in its own transaction (and process) by using the `-p` flag to the `migrate` command
    * add `sleep` migration steps to migrations 2 .. N
    * configure Solr to always commit changes to the index immediately (e.g. disable `commitWithin`)

* When using Solr in multi-core configurations and getting a
  `java.lang.NegativeArraySizeException` error, set a lower value than the
  default 2147483647 for parameter `kaliop_migration_bundle.query_limit`.

* If you get fatal errors without any error message when running a
  migration which involves a lot of content changes, such as altering a
  content type with many contents, you might be running out of memory for
  your PHP process. Known workarounds:

    * increase the maximum amount of memory allowed for the PHP script by running it with `-d memory_limit=-1`
    * execute the migration command using a Symfony environment with reduced logging and kernel debug disabled: the default configuration for the `dev` environment is known to leak memory
    * transform the migration, where possible, into one which loads and modifies contents one by one in a loop, instead of modifying them all in a single action. See an example of using loops [here](Resources/doc/Cookbook/move_all_children_of_a_location.yml).

* When updating a Role, you have to specify in the migration *all* the
  policies for it. Any existing policies that are not in the YAML file
  will be removed. To make it easy to create a migration for updating a
  role, use the `kaliop:migration:generate` command with the
  `--type=role` flag.

* Take care when creating content types: the Ibexa API, used internally by
  the migration bundle, will let you use dash characters in content type
  identifiers, even if the resulting content types will then be unusable:

  ```yaml
  type: ezstring
  name: Topbar-hover-color
  identifier: topbar-hover-color
  ```

## Frequently asked questions

### How can I update a specific content which has a different Id on dev, test and prod environments?

Use the `reference/set` migration step to define a reference for the
desired content Id, and use a Symfony parameter to store a different value
for each Symfony environment:

```yaml
-
    type: reference
    mode: set
    identifier: content_id_ref
    value: '%a.parameter.name%'

-
    type: content
    mode: update
    match:
        content_id: "reference:content_id_ref"
    etc: ...
```

Note that there are many more solutions for this issue, such as making
sure your target Contents and Locations have the same Remote_id in all
environments, or passing values for references as options to the `migrate`
command line.

### How to update an existing Role to change its policies?

When using a migration to update a Role, you must define ALL its policies.
Any not defined will be removed. The safest and simplest way to make sure
you do not forget any of the existing policies is to first generate an
update migration that has the complete specification of the role as it
currently is defined, and then edit manually:

```bash
php bin/console kaliop:migration:generate --type=role --mode=update --match-type=identifier --match-value=Anonymous
```

### When dumping a Content into a YAML migration via the `generate` command, the list of attributes is empty

This is most likely due to using a bad language configuration.

### Are there examples of implementing common tasks which require complex migrations?

Yes, please take a look in folder
[Resources/doc/Cookbook/](Resources/doc/Cookbook/).

### Can I run an external tool (command-line script) as part of a migration?

Sure. Take a look at the
[relevant DSL](Resources/doc/DSL/Processes.yml) and
[cookbook example](Resources/doc/Cookbook/generate_screenshot_of_video.yml)
for details.

## Running tests

The bundle uses PHPUnit 12 to run functional tests. The tests boot a real
Ibexa kernel and do *not* mock interaction with the database — they
create/modify/delete many types of data in it. Run them inside an Ibexa 6
installation (for example a DDEV install), using a dedicated database:

```bash
export KERNEL_CLASS=App\Kernel
export APP_ENV=behat
bin/phpunit -c vendor/vardumper/ibexa-migration-bundle/phpunit.xml.dist
```

## Our Backward Compatibility Promise

This bundle adheres to Semantic Versioning principles.

However, backward compatibility comes in many different flavors. In fact,
almost every change can potentially break an application. For example, if
we add a new method to a class, this will break an application which
extended that class and added the same method, but with a different method
signature.

This section is dedicated to explain in detail which guidelines inform the
choice of incrementing the major/minor/patch number for every new release
of the bundle.

### For developers _using_ the bundle

Adherence to Semantic versioning is implemented via the following:

* existing migrations will continue to work across all minor and patch version increases
* new migration steps and new supported elements for existing migration steps might be introduced in minor versions, but not in patch versions
* any migration steps or step element targeted for removal will first be deprecated for at least one minor version. When that happens, said element will be immediately removed from the DSL documentation, and `@deprecated` or `BC` comments added to the codebase next to where it is handled
* the syntax for CLI commands will continue to work across all minor and patch version increases
* new options for existing CLI commands, and new commands, might be introduced in minor versions, but not in patch versions
* the textual output of existing CLI commands might be altered in any version — please do not rely on it having a fixed format to parse it
* events emitted by the bundle will continue to work across all minor and patch version increases
* new events might be introduced in minor versions, but not in patch versions

### For developers _extending_ or _modifying_ the bundle

Things are a bit more sketchy in terms of the internals of the bundle, i.e.
PHP classes and Symfony services. Although great care is taken to avoid
breaking user code which extends existing classes or redefines existing
services, this is not always possible.

* any change which might have a potential impact on developers
  _extending_ or _modifying_ the bundle should not happen in patch
  versions, but it might happen in minor versions. Any such change will
  only be made if there is a compelling reason to do so (i.e. mostly
  because it is required to fix a bug or to make possible implementation
  of important new functionality) and be documented in the CHANGELOG.

[![License](https://poser.pugx.org/vardumper/ibexa-migration-bundle/license)](https://packagist.org/packages/vardumper/ibexa-migration-bundle)
[![Latest Stable Version](https://poser.pugx.org/vardumper/ibexa-migration-bundle/v/stable)](https://packagist.org/packages/vardumper/ibexa-migration-bundle)
[![Total Downloads](https://poser.pugx.org/vardumper/ibexa-migration-bundle/downloads)](https://packagist.org/packages/vardumper/ibexa-migration-bundle)
