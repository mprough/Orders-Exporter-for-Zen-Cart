# User guide

## Opening Orders Exporter

Sign in to Zen Cart Admin and open **Tools > Orders Exporter**.

Select **Download export** beside the required export choice. The browser downloads a tab-delimited `.txt` file. Open it with Excel, LibreOffice Calc, OpenOffice Calc, or another application that supports tab-delimited data.

In LibreOffice Calc, choose UTF-8, Tab as the only separator, no text delimiter and Text for every column. This preserves leading zeroes, product codes and dates exactly. Leave formula evaluation off. If Excel opens the whole row in one cell, import through Data > From Text/CSV and select Tab and text columns.

The file name includes the export type and creation time, for example:

```text
orders-full-20260902-1030.txt
```

## Export choices

### All orders, full export

Includes every order status. Each exported row contains order and customer fields, one ordered product, and its attribute information when present.

### All orders except Delivered, full export

Uses the same fields as the full export but omits orders whose status ID is 3.

### Products except Delivered, without attributes

Exports one row per ordered product, omits attribute columns, includes the order total, and omits orders whose status ID is 3.

### Products except Delivered, attributes only

Exports only ordered products that have attributes and omits orders whose status ID is 3. A product with several attributes can produce several rows.

## Exported columns

The full, full-except-Delivered, and attributes-only exports use these columns in this order:

```text
v_date_purchased
v_orders_status_name
v_orders_id
v_customers_id
v_customers_name
v_customers_company
v_customers_street_address
v_customers_suburb
v_customers_city
v_customers_postcode
v_customers_country
v_customers_telephone
v_customers_email_address
v_products_model
v_products_name
v_products_options
v_products_options_values
ENDOFROW
```

The without-attributes export omits `v_products_options` and `v_products_options_values`. It adds `v_total_cost` after `v_products_name`, followed by `ENDOFROW`.

`ENDOFROW` is retained for compatibility with workflows built around earlier releases.

## Large exports

The download begins immediately and is generated in batches. Keep the browser window open until the download finishes.

The plugin:

- Retrieves a limited number of rows in each query.
- Streams completed rows to the browser instead of collecting the entire file in memory.
- Continues from the last ordered-product and attribute IDs instead of repeatedly scanning an increasing SQL offset.
- Stops work if the browser disconnects.

The batch size is configured under **Configuration > Orders Exporter**. The default of 500 is appropriate for most stores.

## Spreadsheet safety

Text beginning with `=`, `+`, `-`, or `@` is prefixed with an apostrophe. This prevents customer-entered or product-entered text from being treated as a spreadsheet formula when the file is opened.

Carriage returns, line breaks, and tabs inside values are replaced with spaces so they do not break the tab-delimited layout.

## Troubleshooting

### The menu item is missing

- Confirm that v3.0.9 shows as installed under **Modules > Plugin Manager**.
- Confirm that `admin/includes/classes/observers/auto.orders_exporter_admin.php`, `admin/includes/extra_datafiles/orders_exporter.php`, `admin/includes/functions/extra_functions/orders_exporter_menu.php`, and `admin/includes/languages/english/lang.orders_exporter_menu.php` exist inside v3.0.9.
- Open any Admin page once so the admin observer can repair an absent page registration.
- Confirm that the admin profile can access `ordersExporter` under **Admin Access Management**.
- If a runtime file is missing, replace the incomplete plugin directory and run the Plugin Manager upgrade. Refreshing the browser cannot replace a missing PHP file.

### The export stops before finishing

- For a memory limit, try a batch size of 250 or 100. For timeouts, check the server logs first. Smaller batches require more queries.
- Check the store's `logs` directory for a new Zen Cart debug log.
- Check the web server and PHP error logs for execution-time, proxy-timeout, or connection errors.
- Very large downloads can still be limited by the hosting provider, reverse proxy, or browser connection even though PHP memory use is controlled.

### A status name is blank or missing

The order is included with a blank status label. Confirm that the order status has a name in the language currently selected in Admin.

### “Except Delivered” includes or excludes the wrong orders

For compatibility with the original plugin, these choices treat order status ID 3 as Delivered. Confirm the store's status IDs under **Localization > Order Status**.
