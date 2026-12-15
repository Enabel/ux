# Changelog

## [v2.13.0](https://github.com/Enabel/ux/tree/v2.13.0) (2026-12-15)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.12.0...v2.13.0)

**Merged pull requests:**

- ✨ Add `Sort::sortDirection()`, which returns the `SortDirection` enum doctrine/orm 3.8 expects in `QueryBuilder::orderBy()`, where a string direction is deprecated. **New dependency:** `symfony/polyfill-php86`, which defines the enum below PHP 8.6 [\#53](https://github.com/Enabel/ux/pull/53) ([damienlagae](https://github.com/damienlagae))

## [v2.12.0](https://github.com/Enabel/ux/tree/v2.12.0) (2026-12-14)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.11.3...v2.12.0)

**Merged pull requests:**

- ✨ Add empty `head` and `body_end` blocks to the ErrorPage component, to let an application load a small widget (CSS and JavaScript in `<head>`, markup before `</body>`) on its error pages. **New block names:** the rendered page is unchanged unless a block is filled; whatever it outputs must not be able to fail at render time, the error page does not depend on the asset pipeline [\#52](https://github.com/Enabel/ux/pull/52) ([damienlagae](https://github.com/damienlagae))

## [v2.11.3](https://github.com/Enabel/ux/tree/v2.11.3) (2026-11-30)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.11.2...v2.11.3)

**Merged pull requests:**

- 🐛 Register the bundle assets with AssetMapper on Symfony 8.2, where the "Could not find an asset mapper path that points to the "modal" controller" error broke every page using a bundle controller [\#49](https://github.com/Enabel/ux/pull/49) ([damienlagae](https://github.com/damienlagae))

## [v2.11.2](https://github.com/Enabel/ux/tree/v2.11.2) (2026-11-24)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.11.1...v2.11.2)

**Merged pull requests:**

- 🐛 Post action-less modal forms to the URL the modal was loaded from instead of the document URL, and close the modal on browser back [\#47](https://github.com/Enabel/ux/pull/47) ([upsun-dispatch](https://github.com/apps/upsun-dispatch))

## [v2.11.1](https://github.com/Enabel/ux/tree/v2.11.1) (2026-11-18)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.11.0...v2.11.1)

**Security:**

- 🔒 Enforce access control on the modal background sub-request ([GHSA-v88g-6xxx-7x9g](https://github.com/Enabel/ux/security/advisories/GHSA-v88g-6xxx-7x9g))

## [v2.11.0](https://github.com/Enabel/ux/tree/v2.11.0) (2026-11-03)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.10.0...v2.11.0)

**Merged pull requests:**

- ✨ Add a `document_title` block around the `title` block of the base layout, so a layout between the base and the pages can frame the title a page sets. **New block name:** a block named `document_title` already defined by an application in a template extending the base layout would now be rendered inside `<title>` [\#44](https://github.com/Enabel/ux/pull/44) ([damienlagae](https://github.com/damienlagae))

## [v2.10.0](https://github.com/Enabel/ux/tree/v2.10.0) (2026-10-30)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.9.0...v2.10.0)

**Merged pull requests:**

- ✨ Add the Table, TableHeader and FilterBar components and the admin helpers (Sort, Pager, CsrfGuard, Flash) [\#42](https://github.com/Enabel/ux/pull/42) ([damienlagae](https://github.com/damienlagae))

## [v2.9.0](https://github.com/Enabel/ux/tree/v2.9.0) (2026-10-28)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.8.0...v2.9.0)

**Merged pull requests:**

- 🐛 Declare the theme stylesheets in the importmap instead of the bare package [\#39](https://github.com/Enabel/ux/pull/39) ([damienlagae](https://github.com/damienlagae))
- ⬆️ Require Symfony 8 [\#38](https://github.com/Enabel/ux/pull/38) ([damienlagae](https://github.com/damienlagae))
- ⬆️ Require PHP 8.4 and test on PHP 8.5 [\#37](https://github.com/Enabel/ux/pull/37) ([damienlagae](https://github.com/damienlagae))
- ⬆️ Update dependency phpunit/phpunit to v13 [\#33](https://github.com/Enabel/ux/pull/33) ([renovate](https://github.com/apps/renovate))

## [v2.8.0](https://github.com/Enabel/ux/tree/v2.8.0) (2026-10-26)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.7.0...v2.8.0)

**Merged pull requests:**

- 💄 Admin design: dark themed sidebar, SidebarSection component (a labelled group wrapping its SidebarItem), AdminLayout description and translated flash messages. **Markup change:** Sidebar/SidebarItem no longer use the Bootstrap `nav`/`nav-link`/`nav-item` classes; styling comes from `enabel-ux-admin.css` (served through AssetMapper, required) and its `--enabel-ux-sidebar-*` custom properties [\#36](https://github.com/Enabel/ux/pull/36) ([damienlagae](https://github.com/damienlagae))

## [v2.7.0](https://github.com/Enabel/ux/tree/v2.7.0) (2026-10-26)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.6.0...v2.7.0)

**Merged pull requests:**

- ✨ Add the admin components: Sidebar, SidebarItem, AdminLayout and ConfirmAction [\#35](https://github.com/Enabel/ux/pull/35) ([damienlagae](https://github.com/damienlagae))

## [v2.6.0](https://github.com/Enabel/ux/tree/v2.6.0) (2026-10-13)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.5.0...v2.6.0)

**Merged pull requests:**

- 🔥 Stop loading Bootstrap and the theme from a CDN in the layout, allow enabel-bootstrap-theme 4 [\#30](https://github.com/Enabel/ux/pull/30) ([damienlagae](https://github.com/damienlagae))

## [v2.5.0](https://github.com/Enabel/ux/tree/v2.5.0) (2026-07-31)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.4.1...v2.5.0)

**Merged pull requests:**

- ✨ Add labelFormat and header options to LocaleSwitcher [\#29](https://github.com/Enabel/ux/pull/29) ([damienlagae](https://github.com/damienlagae))

## [v2.4.1](https://github.com/Enabel/ux/tree/v2.4.1) (2026-07-31)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.4.0...v2.4.1)

**Merged pull requests:**

- 🐛 Restore brand colours and cropping on the ErrorPage default symbol [\#28](https://github.com/Enabel/ux/pull/28) ([damienlagae](https://github.com/damienlagae))
- ⬆️ Upgrade PHPUnit to 12 & test Symfony 7.4/8.1 in CI [\#27](https://github.com/Enabel/ux/pull/27) ([damienlagae](https://github.com/damienlagae))

## [v2.4.0](https://github.com/Enabel/ux/tree/v2.4.0) (2026-06-10)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.3.0...v2.4.0)

**Merged pull requests:**

- ✨ Add Symfony UX 3.x compatibility [\#26](https://github.com/Enabel/ux/pull/26) ([damienlagae](https://github.com/damienlagae))

## [v2.3.0](https://github.com/Enabel/ux/tree/v2.3.0) (2026-05-28)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.2.0...v2.3.0)

**Closed issues:**

- Add a LoginCard layout component \(centered card on a solid background\) [\#19](https://github.com/Enabel/ux/issues/19)
- Add an ErrorPage component \(replace abandoned enabel/layout-bundle error base\) [\#18](https://github.com/Enabel/ux/issues/18)
- Add an EmailLayout component \(replace abandoned enabel/layout-bundle email base\) [\#17](https://github.com/Enabel/ux/issues/17)
- Add an ImpersonateBanner component \(paired with \#15\) [\#16](https://github.com/Enabel/ux/issues/16)
- Add an ImpersonateDropdown navigation component [\#15](https://github.com/Enabel/ux/issues/15)

**Merged pull requests:**

- ✨ Add ImpersonateDropdown navigation component [\#25](https://github.com/Enabel/ux/pull/25) ([damienlagae](https://github.com/damienlagae))
- ✨ Add ImpersonateBanner navigation component [\#24](https://github.com/Enabel/ux/pull/24) ([damienlagae](https://github.com/damienlagae))
- ✨ Add LoginCard layout component [\#23](https://github.com/Enabel/ux/pull/23) ([damienlagae](https://github.com/damienlagae))
- ✨ Ship ErrorPage default symbol & logo as data: URIs [\#22](https://github.com/Enabel/ux/pull/22) ([damienlagae](https://github.com/damienlagae))
- ✨ Add EmailLayout layout component [\#21](https://github.com/Enabel/ux/pull/21) ([damienlagae](https://github.com/damienlagae))
- ✨ Add ErrorPage layout component [\#20](https://github.com/Enabel/ux/pull/20) ([damienlagae](https://github.com/damienlagae))

## [v2.2.0](https://github.com/Enabel/ux/tree/v2.2.0) (2026-04-27)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.1.0...v2.2.0)

**Merged pull requests:**

- ✨ Add Toast notification component [\#14](https://github.com/Enabel/ux/pull/14) ([damienlagae](https://github.com/damienlagae))

## [v2.1.0](https://github.com/Enabel/ux/tree/v2.1.0) (2026-04-27)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.0.3...v2.1.0)

**Merged pull requests:**

- ✨ Add UserMenu navigation component [\#13](https://github.com/Enabel/ux/pull/13) ([damienlagae](https://github.com/damienlagae))

## [v2.0.3](https://github.com/Enabel/ux/tree/v2.0.3) (2026-04-01)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.0.2...v2.0.3)

## [v2.0.2](https://github.com/Enabel/ux/tree/v2.0.2) (2026-02-18)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.0.1...v2.0.2)

## [v2.0.1](https://github.com/Enabel/ux/tree/v2.0.1) (2025-11-19)

[Full Changelog](https://github.com/Enabel/ux/compare/v2.0.0...v2.0.1)

## [v2.0.0](https://github.com/Enabel/ux/tree/v2.0.0) (2025-11-13)

[Full Changelog](https://github.com/Enabel/ux/compare/v1.2.0...v2.0.0)

**Closed issues:**

- Add a Widget component [\#9](https://github.com/Enabel/ux/issues/9)
- Add a Callout component [\#8](https://github.com/Enabel/ux/issues/8)
- Add a Timeline component [\#7](https://github.com/Enabel/ux/issues/7)

**Merged pull requests:**

- Add Timeline component with Enabel Bootstrap Theme integration and Symfony UX Icons [\#12](https://github.com/Enabel/ux/pull/12) ([Copilot](https://github.com/apps/copilot-swe-agent))
- Add Widget component with Enabel Bootstrap Theme integration and comprehensive documentation [\#11](https://github.com/Enabel/ux/pull/11) ([Copilot](https://github.com/apps/copilot-swe-agent))
- Add Callout component with Symfony UX Icons integration [\#10](https://github.com/Enabel/ux/pull/10) ([Copilot](https://github.com/apps/copilot-swe-agent))
- ✨ Add layout [\#6](https://github.com/Enabel/ux/pull/6) ([damienlagae](https://github.com/damienlagae))
- ✨ Add some composant [\#5](https://github.com/Enabel/ux/pull/5) ([damienlagae](https://github.com/damienlagae))
- Add doc, CI, test [\#4](https://github.com/Enabel/ux/pull/4) ([damienlagae](https://github.com/damienlagae))

## [v1.2.0](https://github.com/Enabel/ux/tree/v1.2.0) (2025-09-04)

[Full Changelog](https://github.com/Enabel/ux/compare/v1.1.1...v1.2.0)

**Merged pull requests:**

- Feat/asset mapper auto discovery [\#3](https://github.com/Enabel/ux/pull/3) ([gerryvdm](https://github.com/gerryvdm))

## [v1.1.1](https://github.com/Enabel/ux/tree/v1.1.1) (2025-07-10)

[Full Changelog](https://github.com/Enabel/ux/compare/v1.1.0...v1.1.1)

**Merged pull requests:**

- Feat/asset mapper compat [\#2](https://github.com/Enabel/ux/pull/2) ([gerryvdm](https://github.com/gerryvdm))

## [v1.1.0](https://github.com/Enabel/ux/tree/v1.1.0) (2025-04-03)

[Full Changelog](https://github.com/Enabel/ux/compare/v1.0.3...v1.1.0)

**Merged pull requests:**

- Add a way to trigger a callback event [\#1](https://github.com/Enabel/ux/pull/1) ([gerryvdm](https://github.com/gerryvdm))

## [v1.0.3](https://github.com/Enabel/ux/tree/v1.0.3) (2024-10-22)

[Full Changelog](https://github.com/Enabel/ux/compare/v1.0.2...v1.0.3)

## [v1.0.2](https://github.com/Enabel/ux/tree/v1.0.2) (2024-10-15)

[Full Changelog](https://github.com/Enabel/ux/compare/v1.0.1...v1.0.2)

## [v1.0.1](https://github.com/Enabel/ux/tree/v1.0.1) (2024-10-10)

[Full Changelog](https://github.com/Enabel/ux/compare/v1.0.0...v1.0.1)

## [v1.0.0](https://github.com/Enabel/ux/tree/v1.0.0) (2024-10-10)

[Full Changelog](https://github.com/Enabel/ux/compare/b916c974ed6c4dc810794a179d15af4ca1835d9b...v1.0.0)



\* *This Changelog was automatically generated by [github_changelog_generator](https://github.com/github-changelog-generator/github-changelog-generator)*
