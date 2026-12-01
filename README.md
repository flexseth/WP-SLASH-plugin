# SLASH Plugin Architecture

Slash – Singletons, Loaders, Actions, Screens, Handlers

A classic, procedural-friendly alternative to strict MVC for organizing medium-to-large WordPress plugins.

SLASH separates a plugin's lifecycle and execution flow into five distinct responsibilities so that code only runs when needed.


## Key Concepts

- Singletons: manage shared instances
- Loaders: handle hooks and actions
- Actions: define plugin behavior
- Screens: manage admin pages
- Handlers: process requests

### Singletons

A single global main class instance (or a wrapper function like my_plugin()) acts as the central hub for the plugin. It holds shared properties—such as plugin paths, URLs, version numbers, and sub-component references—preventing global variable pollution while keeping state accessible.


### Loaders

Dedicated loader files or methods conditionally include only the files required for the current request. For example, admin-specific classes are only loaded when is_admin() is true, keeping front-end execution fast and lightweight.


### Actions

Centralized hook registration binds WordPress actions and filters to your plugin's functions or methods. Separating hook registration from business logic makes it easier for third-party developers to unhook (remove_action / remove_filter) or extend your plugin.


### Screens

View and UI logic are isolated into screen-specific files or classes (such as custom wp-admin settings pages, meta boxes, or front-end templates). Screens focus on rendering HTML and enqueueing screen-specific scripts and styles rather than processing data.


### Handlers

Dedicated processing functions or classes catch form submissions, AJAX requests, REST endpoints, and user-triggered events. Handlers verify nonces, check user capabilities, sanitize input, save data, and handle redirects before any screen HTML is rendered.


## Plugin Directory Structure

A plugin organized using the SLASH pattern generally mirrors these responsibilities in its folder layout:

```text
my-plugin/
├── my-plugin.php          # Plugin header & Singleton bootstrap
└── includes/
    ├── actions.php        # Centralized add_action / add_filter calls
    ├── loader.php         # Conditional file includes (admin vs. frontend)
    ├── functions.php      # Core helper functions & template tags
    ├── admin/
    │   ├── screens.php    # Admin menu & settings page rendering
    │   └── handlers.php   # Admin form saving & nonce/capability checks
    └── frontend/
        ├── screens.php    # Shortcodes, blocks, or front-end views
        └── handlers.php   # Front-end form/AJAX processing
```

## When to Use SLASH vs. Modern Alternatives

Good for plugins that need clear separation of concerns without full MVC.
Also works well for procedural codebases.

- Best suited for procedural or hybrid plugins. SLASH shines when you want clean separation of concerns without adopting heavy object-oriented boilerplate, dependency injection containers, or Composer autoloaders.
- Trade-offs with Singletons. Modern WordPress development often favors dependency injection or service containers over Singletons because Singletons tightly couple state and make isolated unit testing harder.
- Modern starting points. If you are starting a new plugin today, the official WordPress Plugin Handbook recommends tools like `wp scaffold plugin` via WP-CLI or `@wordpress/create-block` for block-centric plugins.


## Sample Plugin

See `sample-slash-plugin` for an example.


## Benefits of the SLASH architecture approach

**Code organization and clarity**

- Separates plugin responsibilities into clearer areas.
- Encourages a consistent structure and naming across the codebase.
- Makes code easier to read and navigate.

**Maintainability and growth**

- Makes the plugin easier to maintain and refactor.
- Provides a structure that can accommodate new features as the plugin grows.
- Can make it easier for new developers to understand the codebase.

**Reuse and component boundaries**

- Reduces duplicated logic and encourages code reuse.
- Isolates responsibilities, which can help limit unintended side effects and conflicts between components.

**Testing and debugging**

- Makes individual components easier to test.
- Can simplify debugging by helping narrow down where an issue originates.

**Runtime considerations**

- May avoid unnecessary work when responsibilities are separated and code only runs where needed. Performance depends on how the architecture is implemented.
