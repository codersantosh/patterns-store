# WordPress Pattern Marketplace

## Technical Details:

- Purchase individual patterns, group them in pattern kits, or get access to the entire collection.

### Pricing:

- **Single Pattern:** $5 to $9 per year
- **Pattern Kits:** $19 per year

### Pattern Plans:

1. **Personal Plan:**

   - Price: $9 per year, $29 lifetime
   - License: 1 site (since users can copy-paste patterns from our site, it is not controllable)

2. **Professional Plan:**

   - Price: $19 per year, $49 lifetime
   - License: 5 sites (since users can copy-paste patterns from our site, it is not controllable)

3. **Business Plan:**

   - Price: $39 per year, $99 lifetime
   - License: 25 sites (since users can copy-paste patterns from our site, it is not controllable)

4. **Agency Plan:**

   - Price: $99 per year, $199 lifetime
   - License: Unlimited sites (since users can copy-paste patterns from our site, it is not controllable)

### Pattern Kits Plans:

1. **Personal Plan:**

   - Price: $19 per year, $69 lifetime
   - License: 1 site (since users can copy-paste patterns from our site, it is not controllable)

2. **Professional Plan:**

   - Price: $49 per year, $119 lifetime
   - License: 5 sites (since users can copy-paste patterns from our site, it is not controllable)

3. **Business Plan:**

   - Price: $99 per year, $149 lifetime
   - License: 25 sites (since users can copy-paste patterns from our site, it is not controllable)

4. **Agency Plan:**

   - Price: $149 per year, $249 lifetime
   - License: Unlimited sites (since users can copy-paste patterns from our site, it is not controllable)

### Bundle Plans:

Choose from our bundle plans - Personal, Professional, Business, and Agency. All bundles have almost the same features with key differences.

1. **Personal Plan:**

   - Price: $69 per year, $179 lifetime
   - License: 1 site (since users can copy-paste patterns from our site, it is not controllable)
   - Includes 5 premium kits

2. **Professional Plan:**

   - Price: $199 per year, $239 lifetime
   - License: 5 sites (since users can copy-paste patterns from our site, it is not controllable)
   - Includes 15 premium kits

3. **Business Plan:**

   - Price: $299 per year, $549 lifetime
   - License: 25 sites (since users can copy-paste patterns from our site, it is not controllable)
   - Includes 25 premium kits

4. **Agency Plan:**
   - Price: $599 per year, $1199 lifetime
   - License: Unlimited sites (since users can copy-paste patterns from our site, it is not controllable)
   - Includes all premium kits

## How to Purchase:

1. Choose the desired plan.
2. Make the payment securely through our platform.
3. Access patterns and kits instantly.

## Additional Notes:

- Users have the flexibility to copy and paste patterns from our site; however, we encourage respecting intellectual property rights.
- We appreciate user feedback to continually improve our patterns and services.

Thank you for choosing WordPress Pattern Marketplace!

## Development Process:

1. **Install EDD:**
2. **Single Pattern:**

   **_Our(Developer) End:_**

   - All download with parent is considered a single pattern
   - It should have parent as Pattern kits. Disable pattern kits from settings if you dont want pattern kits. Now the plugin won't support patterns kits and every single post is pattern.
   - If a user has access, Post Content(basically it will be pattern design), will be available for the user to copy and paste the pattern just like core patterns(https://wordpress.org/patterns/), and also be available in the Gutenberg editor as like core patterns.
   - This plugin lets say 'pattern-directory' will installed in our end along with EDD, we will use EDD for checkout/purchase/order management and other things which is already available in Freemius. Any suggestion using these with Freemius?

   **_User End:_**

- User have to install a plugin on their end and through API they will have access to the patterns on their WordPress website, on the other hand, they will have access to free or their purchased patterns on our website for copy-pasting

3. **Pattern Kits:**

   - By default, any top-level parent post acts as a "Pattern Kit."
   - Pattern kits also have a zip file to import which works like a demo importer.

4. **Handle recurring and software licencing via add-ons**

   - Enable variable pricing
   - Recurring Payments Settings
   - Software Licensing Settings:
     Software licensing is not controllable since copy-paste is available but can be informed in the license and controlled in the client WordPress site via api.

5. **User dashboard design**

   - like templateberg

6. **Add required plugin**
   - must add WordPress plugin same as a slug on WordPress dot org.
   - it is just for information in single pattern page for now.

<!-- TODO -->

- patterns_store_has_pattern_access
