# category-digest

Embed recent articles from a chosen category.

## Install and try

Copy this repository into `wp-content/plugins/wp-category-digest` on a WordPress test site (PHP 7.4+). Activate it in Plugins.

Insert [category_digest category="news" limit="3"]. It shows links to at most 12 published, unprotected posts from the selected category.

## Check

From the WordPress installation root, run:

```sh
wp plugin activate wp-category-digest
wp eval-file wp-content/plugins/wp-category-digest/checks/smoke.php
```

The smoke check exercises the plugin in a loaded WordPress environment. Deactivate from Plugins to disable the feature.
