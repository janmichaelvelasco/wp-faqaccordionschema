npm install

update code on the /src folder.

npm build

  - will create a build folder consisting of compiled css and js. php filles will be copied.

enable the plugin on your wp dashboard. 

1️⃣ Create a Field Group attached to your block (FAQ Accordion):

Repeater field: faq_items

Text sub-field: question

WYSIWYG or Textarea sub-field: answer

2️⃣ Set the field group’s location rule to “Block is equal to FAQ Accordion”.

| Script Name        | Description                                                                                                               |
| ------------------ | ------------------------------------------------------------------------------------------------------------------------- |
| **`build`**        | Compiles JS and CSS using `@wordpress/scripts` and copies PHP files using `--webpack-copy-php`.                           |
| **`watch`**        | Same as `build` but runs in watch mode, automatically rebuilding on file changes.                                         |
| **`build:plugin`** | Creates a clean `dist/plugin` directory excluding `node_modules`, `src`, and config files. Then zips it for distribution. |
| **`release`**      | Runs `build` and then `build:plugin` to generate production-ready plugin files in one step.                               |


