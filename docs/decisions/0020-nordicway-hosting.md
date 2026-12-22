# 0020: Urban Fox is hosted on Nordicway, on Polina's own account

Decided 22 December 2026 with Petya ([#26](https://github.com/petyaferreira/urbanfox/pull/26)).

## Decision

Production runs on a Nordicway PLUS+ account that Polina buys and pays for as a private person. She connects Petya's own Nordicway account as the developer, so no passwords are shared. Polina also registers `urbanfox.bg` herself. Staging may run on Petya's own Nordicway account until Polina's is ready.

## Why

- Petya's other sites, built on the same template, already run on Nordicway, so the deploy over SSH and PHP 8.4 ([0011](0011-php-84-everywhere.md)) are known to work there.
- About €47 a year from the second year, against about €150 at the Bulgarian hosts compared (ICDSoft, SuperHosting.bg). Bulgarian-language support was the main thing the extra cost bought, and Petya handles the host.
- The site belongs to Polina: on her own account it needs no move if she changes developer, and the invoices and renewals are hers.

## Do not propose

A Bulgarian or other host, or hosting the live site on Petya's account, without asking Petya.

## Revisit when

Urban Fox becomes a company (the account and domain may move to it), the site outgrows the PLUS+ plan, or Nordicway stops offering SSH or a supported PHP version.
