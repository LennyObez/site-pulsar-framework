# pulsar-framework.com

Official website for the Pulsar Framework. It serves as the main interface between the project and its community. The site is built on Pulsar itself, making it both a production website and a working example of what the framework can do. Content is managed through the Pulsar CMS extension.

## What this is

- The official marketing, documentation, and community hub for Pulsar
- A working showcase of the framework and its CMS extension in production
- A multilingual site in four languages: English, French, Dutch, and German

## Sections

| Section | Purpose |
|---------|---------|
| Homepage | Framework positioning, differentiators, code showcase, ecosystem overview |
| Features | Technical deep dive into compliance, observability, extensions, performance, security |
| Why Pulsar | Comparison and positioning for evaluators |
| Documentation | 54+ pages with versioning, multilingual support, and full-text search |
| Blog | Releases, tutorials, architecture, compliance, and community articles |
| Forum | Community discussion, Q&A, bug reports, feature requests, showcase |
| Showcase | Sites and applications built with Pulsar |
| About | Origin story, philosophy, team, governance |
| Sponsors | Sponsor tiers, GitHub Sponsors, Open Collective |
| Legal | Privacy policy, terms of use, cookie policy, imprint |

## Tech stack

- **Framework**: Pulsar Framework (PHP 8.5+)
- **CMS**: Pulsar CMS extension
- **Database**: PostgreSQL 14.22
- **Templating**: Pulsar templates (`.pulsar.php`)
- **i18n**: Pulsar i18n (domain-based catalogs, ICU MessageFormat)
- **Frontend**: Pulsar Design System, CSS custom properties, vanilla JS/TS
- **Build**: Vite
- **Hosting**: AWS (Route 53, CloudFront, EC2)
- **Server**: Nginx + PHP-FPM via Plesk
- **CI/CD**: GitHub Actions

## Project structure

```
pulsar-framework.com/
├── app/
│   ├── Controllers/
│   │   ├── Public/
│   │   ├── Docs/
│   │   ├── Forum/
│   │   ├── Blog/
│   │   ├── Account/
│   │   ├── Api/V1/
│   │   └── Auth/
│   ├── Middleware/
│   ├── Entities/
│   ├── Repositories/
│   ├── Services/
│   ├── Providers/
│   └── Jobs/
├── extensions/
│   ├── ext-docs/
│   ├── ext-blog/
│   ├── ext-newsletter/
│   └── ext-showcase/
├── public/
│   ├── index.php
│   └── assets/
├── resources/
│   ├── lang/
│   │   ├── en/
│   │   ├── fr/
│   │   ├── nl/
│   │   └── de/
│   ├── views/
│   │   ├── layouts/
│   │   ├── components/
│   │   └── pages/
│   ├── css/
│   └── js/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── storage/
└── tests/
    ├── Feature/
    ├── Unit/
    └── Lighthouse/
```

## Client extensions

| Extension | Purpose |
|-----------|---------|
| ext-docs | Documentation versioning layer, sidebar navigation, search integration |
| ext-blog | Blog content type with taxonomy, RSS/Atom feeds |
| ext-newsletter | Subscriber management, campaign dispatch, double opt-in |
| ext-showcase | Showcase content type with industry filtering |

## Internationalization

The site supports four languages: English, French, Dutch, and German. This covers international reach plus Belgium's three official languages. All content is stored with per-locale fields in the CMS, and translations use domain-based catalogs with ICU MessageFormat through Pulsar's built-in i18n system. Forum content is written in the author's language and is not translated.

## Contributing

Bug reports, feature suggestions, and security disclosures are welcome. See [CONTRIBUTING.md](.github/CONTRIBUTING.md).

## Security

If you find a vulnerability, please report it privately. See [SECURITY.md](.github/SECURITY.md).

## License

This project uses a source-available license that allows personal and educational use while restricting commercial use and redistribution. See [LICENSE](LICENSE) for the full terms.
