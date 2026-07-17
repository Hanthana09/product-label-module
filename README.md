# BS_ProductLabel

A Magento 2 (Hyvä-compatible) module that renders configurable product badges/labels — driven by an EAV attribute option — on the PDP and PLP, plus an automatic "discount %" badge. Label data is pre-generated into a static JSON file per website/store and fetched client-side by Alpine.js, so no per-request PHP label lookup is needed on the storefront.

Vendor namespace: `BS`. Author: Namal Dissanayake (B&S International).

## How it works

1. **Admin defines labels** (Stores → *Product Label* → *Labels*) — each label row maps one EAV attribute **option** (e.g. an option of the "New", "Sale", "Eco" select/multiselect attribute) to:
   - `bg_color` / `text_color` — badge colors (color-picker field, `Block/ColorPicker.php`)
   - `position` — where it shows on the PDP: `0` main image (top‑left), `1` above title, `2` before price
   - `position_plp` — where it shows on the PLP: `1` left‑top, `2` right‑top, `4` right‑bottom
   - `sort_order` — order among multiple labels in the same slot
   - `website_id` — scopes the label to a website
2. **Which attribute holds the label options** is configured once in *Stores → Configuration → Product Label → General → Attribute code* (`Helper/Data::getAttrCode()`). The product's value(s) for that attribute (single or comma-separated option IDs) determine which labels apply.
3. **JSON generation** (`Model/LabelJsonGenerator`) reads all label rows for a website, resolves each option's store-scoped label text from `eav_attribute_option_value`, and writes one file per store to:
   ```
   pub/media/product_label/{websiteId}/{storeId}/label.json
   ```
   Keyed by `option_id`, e.g. `{"123": {"bg_color":"#fff","text_color":"#000","position":1,"position_plp":2,"sort_order":10,"label_id":5,"label_text":"Sale"}}`.
   Generation is triggered manually from the admin **Label Generate** grid (*Do Generate* action → `Controller/Adminhtml/JsonStatus/DoGenerate`), which records the resulting file path/timestamp in `bs_productlabel_jsonstatus`.
4. **Storefront rendering** — `Block/Pdp/Init` exposes a JS config (`getJsonConfig()`: JSON URL, the product's selected option id(s), a child-product label map for configurables, discount settings) to three PDP templates injected via layout XML, and to a PLP/global Alpine store loaded once per page (`view/frontend/templates/plp/init.phtml`, wired in `default.xml`). Each `x-data="hyvaProductLabels(...)"` component fetches `label.json` (cached on `window.hyvaLabelsCache`), resolves the applicable labels, groups them by position, and reacts live to Hyvä's `configurable-selection-changed` and `update-prices-{productId}` events so labels/discount badges update as swatches or prices change without a page reload.

## Discount badge

Independent of the option-based labels, a "-N%" badge can be shown automatically when a product has a special/final price below its regular price:
- Toggle: *Enable Discount label*
- *Discount label hide below (%)* — suppress the badge if the discount is smaller than this threshold
- *Discount label exclude brands (ids)* — comma-separated brand attribute values to exclude
- *Discount Label Position* — same three PDP slots as regular labels
- *Discount label Background Color*

Computed server-side for first paint (`Init::getInitialDiscountPercent()` / `Block/Discount`) and recomputed client-side from live price events in `hyva-product-labels.js`.

## Structure

| Path | Purpose |
|---|---|
| `Api/`, `Model/LabelRepository.php`, `Model/Label.php` | Standard Magento repository/CRUD for the `Label` entity |
| `Api/JsonStatusRepositoryInterface.php`, `Model/JsonStatus*.php` | Tracks each generated `label.json` (store, file path, timestamp) |
| `Model/LabelJsonGenerator.php` | Builds and writes `label.json` per website/store |
| `Controller/Adminhtml/Label/*` | CRUD grid + form controllers for managing labels |
| `Controller/Adminhtml/JsonStatus/*` | Grid + `DoGenerate` action to (re)build the JSON files |
| `Block/Pdp/Init.php` | Main storefront view-model: attribute resolution, discount calc, JSON config for Alpine |
| `Block/Discount.php`, `Block/ColorPicker.php` | Discount-badge helper block and admin color-picker field renderer |
| `Ui/Component/Create/Form/Label/*` | Option sources for the label form (attribute options, PDP/PLP position dropdowns) |
| `Ui/Component/Form/Website/Options.php` | Website dropdown source |
| `view/frontend/web/js/hyva-product-labels.js` | Alpine component used by the PDP templates |
| `view/frontend/templates/pdp/*.phtml` | The three PDP badge slots (image, above title, before price) |
| `view/frontend/templates/plp/init.phtml` | Global Alpine store (loads `label.json` once) + `productLabelItem()` component for PLP cards |
| `etc/db_schema.xml` | `bs_productlabel_label`, `bs_productlabel_jsonstatus` tables |

> `view/frontend/templates/plp/labels.phtml` and `view/frontend/templates/script.phtml` are not referenced by any layout XML (the PLP wiring lives in `plp/init.phtml`/`default.xml` instead) — leftover/draft templates, not part of the active flow.

## Admin configuration

*Stores → Configuration → Product Label → General*: Enable, Enable Discount label, Discount label hide below (%), Discount label exclude brands (ids), Discount Label Position, Discount label Background Color, Attribute code.

*Stores → Product Label*: **Labels** grid (manage label ↔ attribute-option mappings) and **Label Generate** grid (regenerate `label.json` per website).

## Requirements / notes

- Depends on `Magento_Catalog` (declared in `module.xml`).
- The admin menu/config tab (`BS_Base::menu` / `bstab`) and ACL parent are provided by a separate `BS_Base` module, which must be present for the admin menu entries to render correctly.
- The attribute referenced by *Attribute code* must be a `select`/`multiselect` EAV product attribute; its option IDs are what label rows and the product's stored value are matched against.
- After changing labels, colors, or the source attribute's options, regenerate `label.json` via the **Label Generate** grid so the storefront picks up the changes (the JSON is static and not rebuilt automatically on save).