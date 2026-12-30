# Changelog

## [0.3.0](https://github.com/devuri/zipit/compare/v0.2.11...v0.3.0) (2026-12-30)


### ⚠ BREAKING CHANGES

* markdown files in configured directories are no longer included by default. Set 'includeMarkdown' => true or pass --include-markdown to restore the previous behaviour.

### Features

* skip markdown files by default in zipit and copy ([8903370](https://github.com/devuri/zipit/commit/8903370f56ee6957035be01cc00e835b6c02768c))


### Miscellaneous Chores

* codefix ([2ab2423](https://github.com/devuri/zipit/commit/2ab24233ae76210fbce4c905ff7cc86c8c88faac))
* new bin fle ([19a54eb](https://github.com/devuri/zipit/commit/19a54eb9b28d5d31319c06ab1fe78b2250be10c3))

## [0.2.11](https://github.com/devuri/zipit/compare/v0.2.10...v0.2.11) (2026-11-19)


### Bug Fixes

* better archiveRoot implmentation ([fc41dd1](https://github.com/devuri/zipit/commit/fc41dd1ce9335a4c0f86612d4a114722ea943d0f))


### Miscellaneous Chores

* new zipit ([f3576e0](https://github.com/devuri/zipit/commit/f3576e012041df86137055dd8c69bf46c2e6e11b))

## [0.2.10](https://github.com/devuri/zipit/compare/v0.2.9...v0.2.10) (2026-11-18)


### Bug Fixes

* **zipit:** add archive root support and improve build reliability ([b0fd4d0](https://github.com/devuri/zipit/commit/b0fd4d009b34c326139c7e4d6e205da05815268b))
* **zipit:** add archive root support and improve build reliability ([63439f2](https://github.com/devuri/zipit/commit/63439f22b0b801fa73da783bbf3d160bea0c12de))

## [0.2.9](https://github.com/devuri/zipit/compare/v0.2.8...v0.2.9) (2026-04-20)


### Bug Fixes

* bin/zipit update ([5052053](https://github.com/devuri/zipit/commit/5052053c8d12248821a24dbd52e31f32cb9d2b94))
* bin/zipit update ([ee12b01](https://github.com/devuri/zipit/commit/ee12b019138eafe4e3cf8c463cb9ce5a30a293f9))

## [0.2.8](https://github.com/devuri/zipit/compare/v0.2.7...v0.2.8) (2026-04-20)


### Bug Fixes

* Supports two entry formats ([4fbe6f9](https://github.com/devuri/zipit/commit/4fbe6f96b8aa3f48546c9eb7b3a164976dfc5641))
* Supports two entry formats ([731623d](https://github.com/devuri/zipit/commit/731623d5d46d1c8cf8971aaf1c5f34ac8e22faa0))

## [0.2.7](https://github.com/devuri/zipit/compare/v0.2.6...v0.2.7) (2026-04-20)


### Bug Fixes

* bug fix on path ([0ddfb40](https://github.com/devuri/zipit/commit/0ddfb403a2eb244b0122e85d75645dc6013268bc))
* bug fix on path ([030600c](https://github.com/devuri/zipit/commit/030600c296147c2e8c05c8e3cbebac8f4c213608))

## [0.2.6](https://github.com/devuri/zipit/compare/v0.2.5...v0.2.6) (2026-04-20)


### Bug Fixes

* save bin dir ([4ac76c0](https://github.com/devuri/zipit/commit/4ac76c0cb0d8b18b96b354ea17eef694aaac630a))
* save bin dir ([689def4](https://github.com/devuri/zipit/commit/689def47bfbc9ef7a8136486025b5fd873cff7d4))

## [0.2.5](https://github.com/devuri/zipit/compare/v0.2.4...v0.2.5) (2025-02-15)


### Bug Fixes

* fix copy command ([839aad9](https://github.com/devuri/zipit/commit/839aad9b421a67511a14556797cf99eb6989b652))


### Miscellaneous Chores

* compile ([9e6fd9c](https://github.com/devuri/zipit/commit/9e6fd9c2e4370e5751779d1591c5fa74af658a5c))
* compiled ([1e85c0d](https://github.com/devuri/zipit/commit/1e85c0d4b8105c30b49903fbf9a8ef2f4d178a80))
* fix not needed, removed $outputDir ([32f0fcb](https://github.com/devuri/zipit/commit/32f0fcbc121e6432c344ac96a34394231ac397b2))

## [0.2.4](https://github.com/devuri/zipit/compare/v0.2.3...v0.2.4) (2025-02-15)


### Features

* now can use stand-alone phar file `zipit` ([7d87282](https://github.com/devuri/zipit/commit/7d872823126e19d1476df2c4af1a76e5a6e71d54))

## [0.2.3](https://github.com/devuri/zipit/compare/v0.2.2...v0.2.3) (2025-01-28)


### Bug Fixes

* update no longer requires output arg or excludes in config array ([454711f](https://github.com/devuri/zipit/commit/454711f462f608b229be18eb4cd1c2868f7d9406))

## [0.2.2](https://github.com/devuri/zipit/compare/v0.2.1...v0.2.2) (2024-11-01)


### Bug Fixes

* option to specify output file name and path in the configuration file. ([bb2674c](https://github.com/devuri/zipit/commit/bb2674c5565e54d63c945088179a97963584fca0))

## [0.2.1](https://github.com/devuri/zipit/compare/v0.2.0...v0.2.1) (2024-11-01)


### Bug Fixes

* ensure that running vendor/bin/zipit works without need for `zipit` ([aa35efd](https://github.com/devuri/zipit/commit/aa35efd38d5dd85d161d3de59166977979ba566f))
* include cli `$_composer_autoload_path` ([08740e8](https://github.com/devuri/zipit/commit/08740e85c4a39fd69eef27489384a1e2c5eed6e1))

## [0.2.0](https://github.com/devuri/zipit/compare/v0.1.1...v0.2.0) (2024-11-01)


### ⚠ BREAKING CHANGES

* initial

### Features

* initial ([a651a2e](https://github.com/devuri/zipit/commit/a651a2ebdd4de26dbbe9ed134ef60da371ce58aa))

## [0.1.1](https://github.com/devuri/zipit/compare/v0.1.0...v0.1.1) (2024-11-01)


### Features

* init ([ab92fc2](https://github.com/devuri/zipit/commit/ab92fc2af972789b672af0253a470c538625673b))
