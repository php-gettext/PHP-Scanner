# Change Log
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [2.1.1] - 2026-12-21
### Fixed
- Extract comments in front of ternary operators [#24], [#26].
- Keep argument comments from leaking to the next translation [#25]

## [2.1.0] - 2026-11-23
### Added
- Support for PHP 7.2 [#21].
- Support more cases of comments association [#20].

### Fixed
- Improved tests and test on PHP 8.5 and 8.6 [#22], [#23].

## [2.0.1] - 2024-11-29
### Fixed
- Support for Php 8.4 [#18].

## [2.0.0] - 2024-03-10
### Changed
- Upgraded `nikic/php-parser` to 5.x [#16].
- Bump the minimum PHP version from 7.2 to 7.4 [#16].

## [1.3.1] - 2022-03-18
### Fixed
- Support for concatenated strings [#14].

## [1.3.0] - 2021-04-01
### Added
- The translations with sprintf expressions have the `php-format` flag [#12]

## [1.2.2] - 2021-01-12
### Fixed
- Support for PHP 8 [#11]

## [1.2.1] - 2020-05-28
### Added
- Support for static calls [#9]

## [1.2.0] - 2020-05-23
### Added
- Function scanner extracts not only functions calls but also class methods calls.

### Fixed
- Support for `gettext/gettext v5.5.0`
- Extract comments prepending variable assignments [#8]

## [1.1.1] - 2019-11-25
### Fixed
- Extract comments of functions prepended with echo, print or return [#6]
- Tested extracted comments from code

## [1.1.0] - 2019-11-19
### Added
- In v1.0, non-scalar arguments (others than string, int and float) were discarded. Now the arrays are included too [#5]

## [1.0.1] - 2019-11-11
### Fixed
- Anonimous function produce fatal errors [#1]

## [1.0.0] - 2019-11-05
First version

[#1]: https://github.com/php-gettext/PHP-Scanner/issues/1
[#5]: https://github.com/php-gettext/PHP-Scanner/issues/5
[#6]: https://github.com/php-gettext/PHP-Scanner/issues/6
[#8]: https://github.com/php-gettext/PHP-Scanner/issues/8
[#9]: https://github.com/php-gettext/PHP-Scanner/issues/9
[#11]: https://github.com/php-gettext/PHP-Scanner/issues/11
[#12]: https://github.com/php-gettext/PHP-Scanner/issues/12
[#14]: https://github.com/php-gettext/PHP-Scanner/issues/14
[#16]: https://github.com/php-gettext/PHP-Scanner/issues/16
[#18]: https://github.com/php-gettext/PHP-Scanner/issues/18
[#20]: https://github.com/php-gettext/PHP-Scanner/issues/20
[#21]: https://github.com/php-gettext/PHP-Scanner/issues/21
[#22]: https://github.com/php-gettext/PHP-Scanner/issues/22
[#23]: https://github.com/php-gettext/PHP-Scanner/issues/23
[#24]: https://github.com/php-gettext/PHP-Scanner/issues/24
[#25]: https://github.com/php-gettext/PHP-Scanner/issues/25
[#26]: https://github.com/php-gettext/PHP-Scanner/issues/26

[2.1.1]: https://github.com/php-gettext/PHP-Scanner/compare/v2.1.0...v2.1.1
[2.1.0]: https://github.com/php-gettext/PHP-Scanner/compare/v2.0.1...v2.1.0
[2.0.1]: https://github.com/php-gettext/PHP-Scanner/compare/v2.0.0...v2.0.1
[2.0.0]: https://github.com/php-gettext/PHP-Scanner/compare/v1.3.1...v2.0.0
[1.3.1]: https://github.com/php-gettext/PHP-Scanner/compare/v1.3.0...v1.3.1
[1.3.0]: https://github.com/php-gettext/PHP-Scanner/compare/v1.2.2...v1.3.0
[1.2.2]: https://github.com/php-gettext/PHP-Scanner/compare/v1.2.1...v1.2.2
[1.2.1]: https://github.com/php-gettext/PHP-Scanner/compare/v1.2.0...v1.2.1
[1.2.0]: https://github.com/php-gettext/PHP-Scanner/compare/v1.1.1...v1.2.0
[1.1.1]: https://github.com/php-gettext/PHP-Scanner/compare/v1.1.0...v1.1.1
[1.1.0]: https://github.com/php-gettext/PHP-Scanner/compare/v1.0.1...v1.1.0
[1.0.1]: https://github.com/php-gettext/PHP-Scanner/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/php-gettext/PHP-Scanner/releases/tag/v1.0.0
