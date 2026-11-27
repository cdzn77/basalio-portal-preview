# License and provenance

New PHP, CSS, templates and documentation: copyright 2026 Basalio contributors, licensed under GPL-2.0-or-later. See LICENSE for the GPL version 2 text; recipients may use a later GPL version under this grant.

The workspace concept, dashboard organization and client-project workflow draw on [Freelancer Client Portal](https://github.com/cdzn77/freelancer-client-portal), revision `450c8346439a413ec134024856433db01751ca18`. The native WordPress backend is newly written. Its original MIT notice is retained below.

The Basalio palette uses the owner's existing brand colors. The two Basalio installation ZIPs use local font stacks and original CSS geometry; they contain no bundled font, stock image, Supabase code or vendor plugin. The outer review bundle includes the separate, unmodified vendor ZIPs listed below. WordPress is a separately installed dependency.

## Freelancer Client Portal notice

MIT License

Copyright (c) 2026 Freelancer Client Portal contributors

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.


# Optional plugin packages: third-party notices

Snapshot checked November 27, 2026. The release includes the following original WordPress.org ZIPs as separate optional packages. Their code, branding and licenses remain the work of their respective authors. Basalio does not relicense these packages, claim their authorship, or imply endorsement. Preserve every included copyright and license notice when redistributing them. Provider accounts, paid extensions and service fees are separate from the included software.

| Package and original source | Version | License evidence in the inspected ZIP |
| --- | --- | --- |
| [FluentSMTP](https://downloads.wordpress.org/plugin/fluent-smtp.2.4.5.zip) | 2.4.5 | Main plugin header states GPL2; readme states GPLv2 or later. Preserve both notices. |
| [WooCommerce](https://downloads.wordpress.org/plugin/woocommerce.11.3.1.zip) | 11.3.1 | GPLv3; included `license.txt`. |
| [WooCommerce Stripe Payment Gateway](https://downloads.wordpress.org/plugin/woocommerce-gateway-stripe.11.2.0.zip) | 11.2.0 | GPLv3 in the plugin header and readme. |
| [Easy Invoice](https://downloads.wordpress.org/plugin/easy-invoice.2.4.10.zip) | 2.4.10 | GPLv2 or later in the plugin header. |
| [Devlapse Time Logging](https://downloads.wordpress.org/plugin/devlapse-time-logging.1.0.0.zip) | 1.0.0 | GPL-2.0-or-later in the plugin header; included `LICENSE`. |
| [WP Webhooks](https://downloads.wordpress.org/plugin/wp-webhooks.3.5.1.zip) | 3.5.1 | Conflicting upstream metadata: plugin header states GPL2; readme, `LICENSE` and `license.txt` state GPLv3. Original notices are retained without resolving or changing this discrepancy. |
| [Contact Form 7](https://downloads.wordpress.org/plugin/contact-form-7.6.2.6.zip) | 6.2.6 | GPLv2 or later; included `license.txt`. |
| [Flamingo](https://downloads.wordpress.org/plugin/flamingo.2.6.4.zip) | 2.6.4 | GPLv2 or later; included `license.txt`. |

Dependencies inside these packages may carry additional license and attribution notices. Those remain in each original archive. The Basalio companion plugin and theme have their own license notices.

The ZIP filenames and SHA-256 values below identify the official package bytes inspected for this release. Checksums establish file identity, not safety or compatibility. They do not cover a modified or later upstream release.

```text
f495ffcf3c61c4f2b0e20af1092bae256e2a666b9453c8402eb621bc4e444f00  fluent-smtp.2.4.5.zip
1502600c738840f7f9ebfa2f11e1aaff087221a5fc5a2006c51be2d874ae2a09  woocommerce.11.3.1.zip
98703e4529bd0fe3238a1b3707a357f5611147c29c3b7525ca1e84ef52b4a4cf  woocommerce-gateway-stripe.11.2.0.zip
25c46dcf291b1f0e0d506ebc9b9d6d02a84240b9cd689b64e280326d95a886b2  easy-invoice.2.4.10.zip
c7554559a2f8b4bcfb280519e27c0843f97a6b7b37cb84e8052947bf6edd8a6b  devlapse-time-logging.1.0.0.zip
3bf5345a1dfc6c100ea51393df5810ce32f6883192dc21869959e01398e5bc09  wp-webhooks.3.5.1.zip
888061ac9498860ea6576ef1f82548e2ecbf55bb8dfaa0631f16149605d1247a  contact-form-7.6.2.6.zip
5b589e6ee143bf42cb01542b7aa65364c0e3aa59877ee6a9a514858738a1600e  flamingo.2.6.4.zip
```

WooCommerce's packaged readme names stable tag 11.3.0, while its main plugin header and official package identify 11.3.1. The Stripe gateway's packaged readme names stable tag 11.1.1, while its main header and official package identify 11.2.0. The versioned URLs and plugin headers were used for this inventory; the archives were preserved as supplied upstream.

SignFuz and EquaSign are not included. No signing-service credentials, production customer records, local test fixtures or databases are part of these optional packages.
