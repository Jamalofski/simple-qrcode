# Changelog

Changes of `jamalofski/simple-qrcode` and, up to 4.2.0, of `simplesoftwareio/simple-qrcode`. In each version, behavior changes, which can need a change in your code, come first. Upstream links point to [SimpleSoftwareIO/simple-qrcode](https://github.com/SimpleSoftwareIO/simple-qrcode).

## 4.6.0 (2026-12-13)

SMS QR codes now work on Android, and the helpers throw rather than return a QR code that phones cannot use. No existing signature changes.

### Behavior changes
Some helpers encode a different text, which matters if you compare it as a string, in tests for instance:

| Helper | 4.5 | 4.6 |
| --- | --- | --- |
| `SMS()` | `sms:+48 123 456 789&body=A&B #7?` | `sms:+48123456789?&body=A%26B%20%237%3F` |
| `phoneNumber()` | `tel:+44 (0)20 7946 0000` | `tel:+442079460000` |
| `wiFi()` | `WIFI:T:WPA;S:home;P:secret;` | `WIFI:T:WPA;S:home;P:secret;;` |

- `SMS()` percent-encodes the message: if you encoded it yourself, remove your encoding. The encoded message is longer, so a long one can now be too long for a QR code.
- `phoneNumber()` and `SMS()` remove the spaces, `/` and the `(0)` after a country code from the number, and write `#` as `%23`. Dashes, dots, parentheses, letters, `,` pauses and `;ext=` are kept.

Some calls now throw where they returned a QR code that phones cannot use:
- `geo()` throws an `InvalidArgumentException` for a coordinate that is missing, not a number, or out of range (latitude from -90 to 90, longitude from -180 to 180).
- `phoneNumber()` and `SMS()` throw an `InvalidArgumentException` for a number with nothing to dial; `SMS()` without a number still leaves the recipient out.
- `merge()` and `mergeString()` throw an `InvalidArgumentException` for a percentage of 0 or less, or over 1, as do `ImageMerge` and `SvgImageMerge`.
- `generate()` throws a `WriterException` when `clearUnderLogo()` clears so much that no reader could decode the code. The message gives the fix, `errorCorrection('H')` first.

### Fixed
- SMS QR codes work on Android: readers there, ZXing among them, took `&body=...` for part of the number, and the message did not open ([upstream #222](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/222)). iPhones read both forms.
- Phone numbers are dialed in full: some readers stopped at the first space, and a `#` was dropped with everything after it.
- `SMS()` takes a message in any language, emoji included, without `encoding('UTF-8')`.
- `geo()` writes coordinates under 0.0001 in decimal notation, which map applications read: `geo:51.4779,-0.00001` instead of `geo:51.4779,-1.0E-5`.

### Documentation
- The table of common prefixes shows the `sms:` and Wi-Fi formats the helpers write.
- The `phoneNumber()` and `SMS()` sections say how the number is written, and the `merge()` section gives the range of the percentage.

### Thanks
[pawell67](https://github.com/pawell67), who wrote most of this release ([#1](https://github.com/Jamalofski/simple-qrcode/pull/1), [#2](https://github.com/Jamalofski/simple-qrcode/pull/2), [#3](https://github.com/Jamalofski/simple-qrcode/pull/3), [#4](https://github.com/Jamalofski/simple-qrcode/pull/4), [#5](https://github.com/Jamalofski/simple-qrcode/pull/5), [#6](https://github.com/Jamalofski/simple-qrcode/pull/6)).

## 4.5.3 (2026-11-22)

Bitcoin amounts and hidden Wi-Fi networks are written in a form that wallets and phones read, and errors say what went wrong.

### Fixed
- `BTC()` writes amounts in decimal, to the satoshi: `0.00001`, where it wrote `1.0E-5`, which wallets do not read.
- `wiFi()` writes a boolean `hidden` as `H:true` or `H:false`, which readers understand, where it wrote `H:1` or `H:`.
- `merge()` throws an `InvalidArgumentException` that names a file it cannot read, or says the content is not an image, where it gave a PHP warning and failed further on.
- A call to a helper that does not exist throws a `BadMethodCallException` that names it; it had no message.

### Documentation
- The `merge()` and `mergeString()` examples work as written: they passed no text to `generate()`.
- iPhones read Wi-Fi QR codes from the Camera app since iOS 11: the documentation said they could not.
- The French documentation is up to date; the older translations point to the English one.
- The PHPDoc is fixed for IDEs and static analysis, and the source passes PHPStan level 8: your own analysis no longer expects null from `generate('...')` or the helpers.

## 4.5.2 (2026-11-20)

No code change: tested on PHP 8.6 with Laravel 12 and 13; Laravel 11 does not support it. 4.5.1 already installs on PHP 8.6.

### Documentation
- The README lists PHP 8.2 to 8.6.

## 4.5.1 (2026-11-17)

Content too long for a QR code gives a clear error, and `merge()` finds a logo path without a leading slash.

### Changed
- Content too long for a QR code throws a `WriterException` that gives its size, its error correction level and the largest capacity at each level, where bacon only said "Data too big" ([upstream #282](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/282)).

### Fixed
- `merge()` finds a logo path without a leading slash, such as `public/logo.png` in the examples of the documentation: it looked for `<base path>public/logo.png`.

### Documentation
- `SECURITY.md` lists 4.5.x as the supported version.

## 4.5.0 (2026-11-14)

This version clears the modules under a logo, draws your own module and eye styles, encodes calendar events, and makes small `png` images sharp with `imagick`. No existing signature changes.

### Behavior changes
- With `imagick` and `bacon/bacon-qr-code` 3.1 or later, square modules and eyes are drawn without antialiasing in `png` and `webp`, so small images are sharp ([upstream #209](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/209), [#263](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/263)). The pixels change, which matters only if you compare images.
- `Generator` gains the public methods `clearUnderLogo()`, `customStyle()` and `customEye()`: a subclass that already defines one must match its signature.

### Added
- `clearUnderLogo()` removes the modules under a merged logo instead of covering them, with an optional margin, in `png`, `webp` and `svg` ([upstream #192](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/192)).
- `customStyle()` and `customEye()` draw the modules and the eyes with your own `bacon/bacon-qr-code` classes; in `png` and `webp`, they need `imagick` ([upstream #250](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/250), [#258](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/258)).
- `calendar()` encodes a calendar event (iCalendar `VEVENT`), all-day events included ([upstream #116](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/116)).

### Changed
- The archive Composer installs holds only `src`, `composer.json`, the license, the readme and the changelog.

### Fixed
- `style()` accepts a size of 1, and rejects a size of 0 for `dot` and `round` as soon as it is called, where bacon failed later in `generate()` ([upstream #291](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/291)).

### Documentation
- The e-mail example casts the QrCode to a string, which `embedData()` requires ([upstream #284](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/284), [#297](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/297)).
- An `svg` QrCode resizes with CSS, through its `viewBox` ([upstream #230](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/230)).

### Thanks
[adrum](https://github.com/adrum) ([#258](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/258)), [muarachmann](https://github.com/muarachmann) ([#202](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/202)) and [DonCamillo11](https://github.com/DonCamillo11) ([#291](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/291)), whose upstream pull requests proposed the custom styles and eyes, the calendar event and the bounds of `style()`; and [bilogic](https://github.com/bilogic), who described how to clear the modules under a logo ([upstream #192](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/192)).

## 4.4.0 (2026-11-13)

No existing signature changes.

### Behavior changes
- Without `errorCorrection()`, a merged logo raises the error correction from `L` to `H`. At `L`, most codes did not read behind a logo: 1 test code in 5 with a logo of 20%, none with 30%; all of them at `H`.
- `merge()` and `mergeString()` now apply to `svg`, where they were ignored ([upstream #166](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/166)): the logo is embedded as a data URI, any raster image PHP recognizes or an svg image. Content that is not an image throws an `InvalidArgumentException`. `eps` still ignores them.
- `wiFi()` escapes `\`, `;`, `,`, `"` and `:` in the SSID, the password and the encryption with a backslash, as phone readers expect: a password containing `;` gave a QR code that could not connect. If you escaped these characters yourself, remove your escaping.
- `Generator` gains public methods (`colorFromHex`, `backgroundColorFromHex`, `eyeColorFromHex`, `gradientFromHex`, `externalEye`, `internalEye`, `quality`, `compression`): a subclass that already defines one of them must match its new signature.

### Added
- `webp` format, lossless by default and usually smaller than `png`; `quality()` makes it lossy ([upstream #306](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/306)). It is rendered like a `png`, then converted by GD, which needs WebP support: it takes the `png` options, merged logos included, except `compression()`.
- `compression()` sets the zlib level of a `png`, from 0 to 9, merged logo included. A `png` is lossless: the level changes the size of the file, not the image.
- Hex colors: `colorFromHex()`, `backgroundColorFromHex()`, `eyeColorFromHex()` and `gradientFromHex()` take `#rgb`, `#rgba`, `#rrggbb` or `#rrggbbaa`. `color()` and the other methods keep their signatures.
- Eyes: `rounded` and `pointy` styles; `externalEye()` and `internalEye()` style the ring and the center of the eyes over `eye()`, and `externalEye('circle')` draws a round ring ([upstream #250](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/250), [#302](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/302)). `eye('circle')` keeps its square ring, as before.
- `EPC()`: the EPC QR code of a SEPA credit transfer (GiroCode), following the EPC069-12 guidelines, version 002. The IBAN checksum, the field lengths and the 331-byte limit are checked, and a BIC is required outside the European Economic Area; spaces in the IBAN are removed, non-breaking ones included. Error correction `M` and a character set matching the encoding.

### Changed
- A `webp`, or a `png` with a logo, is written 12 to 30% faster (GD, 1000 px): the intermediate `png` is no longer compressed at the highest level, then decoded.
- `composer.json`: the `ext-imagick` suggestion no longer says it is needed for `png`, which GD renders since 4.3.0.

### Documentation
- Use outside Laravel and in Symfony. A `Generator` keeps its settings, so a Symfony service must not be shared: a shared one served a `png` on the `svg` route of a test application.
- Unless an eye style is set, the `dot` style draws the eyes with dots, and some readers, ZXing among them, cannot find them ([upstream #204](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/204)): use `eye('square')` or `eye('circle')` with it.
- `png` gradients fail on ImageMagick 7.1.2-19 to 7.1.2-21 and 6.9.13-44 to 6.9.13-46, a regression of the CVE-2026-33901 fix that ImageMagick fixed in 7.1.2-22 and 6.9.13-47.

### Thanks
[fredbradley](https://github.com/fredbradley), [dxhung89](https://github.com/dxhung89), [IggsGrey](https://github.com/IggsGrey) and [RF1705](https://github.com/RF1705), co-authors of the hex colors, the png compression, the eye styles and the EPC QR code, from their upstream pull requests ([#276](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/276), [#288](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/288), [#307](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/307), [#283](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/283)).

## 4.3.0 (2026-11-13)

First release of the maintained fork, published as `jamalofski/simple-qrcode`. It declares `replace` for `simplesoftwareio/simple-qrcode`: same namespace, same facade, same API.

### Behavior changes
- Requires PHP 8.2 or later and `bacon/bacon-qr-code` ^3, so it installs next to `laravel/fortify` and the official Laravel starter kits. Tested on PHP 8.2 to 8.5 and Laravel 11 to 13.
- The `svg` output keeps the same shapes, but bacon 3 writes some path segments in a different order: this matters only if you compare raw svg strings.

### Added
- The `QrCode` facade and the generator declare their methods in PHPDoc, for IDE completion of chained calls.

### Fixed
- `png` works without `imagick`: it is rendered with GD (bacon `GDLibRenderer`) when `imagick` is missing. Options GD cannot draw (dot and round styles, circle eyes, gradients) throw a clear `RuntimeException` instead of failing in `imagick`.
- Merged logos keep a transparent background transparent (it turned opaque black).
- `email()` and `BTC()` encode spaces as `%20` instead of `+` (RFC 6068, BIP 21): iOS Mail showed the `+` signs.
- `generate()` declares `$filename` as nullable (PHP 8.4 deprecation).
- With bacon 3, the round style renders in `eps` ([upstream #290](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/290)) and a gradient with a margin no longer cuts the eyes off in `png` ([upstream #211](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/211)). Both were confirmed while preparing 4.4.0.

### Documentation
- Links to the original project website removed: the domain no longer belongs to the project.

### Thanks
[matteo-palazzo](https://github.com/matteo-palazzo) and [Roywcm](https://github.com/Roywcm), whose upstream pull requests ([#268](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/268), [#252](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/252)) fixed the logo transparency.

## 4.2.0 (2021-02-08)

Summary of the upstream release notes.

### Added
- PHP 8.0 support ([upstream #215](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/215)).

### Fixed
- Some images did not look right once merged over a QrCode ([upstream #201](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/201)).

## 4.1.0 (2020-10-06)

Summary of the upstream release notes.

### Behavior changes
- With Laravel, `generate()` returns an `Illuminate\Support\HtmlString` instead of a string ([upstream #195](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/195)). This break should not have gone into a minor version ([upstream #205](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/205)).

### Added
- German translation ([upstream #196](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/196)); Brazilian Portuguese translation updated ([upstream #191](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/191)).

### Fixed
- Non-square images keep their aspect ratio when merged ([upstream #199](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/199)).

## 4.0.0 (2020-10-03)

Summary of the upstream release notes.

### Fixed
- The `bacon/bacon-qr-code` dependency ([upstream #175](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/175)) and the Laravel facade ([upstream #178](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/178)) load correctly.
- An SMS QrCode always includes its message ([upstream #169](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/169)).
- `DeferrableProvider` can be found ([upstream #177](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/177)).
- An alpha channel of `0` is applied ([upstream #172](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/172)).

## 3.0.0 (2020-06-02)

Summary of the upstream release notes.

### Behavior changes
- Requires PHP 7.2 or later.
- Requires `bacon/bacon-qr-code` 2 ([upstream #150](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/150)); `illuminate/support` is no longer required ([upstream #101](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/101)).

### Added
- `square`, `dot` and `round` styles, `square` and `circle` eyes, eye colors and gradients ([upstream #69](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/69)).
- Alpha channels for the foreground and background colors ([upstream #38](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/38)).

### Fixed
- A white square showed in `svg` QrCodes.
- The size was lost when methods were chained ([upstream #132](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/132)).

## 2.0.0 (2017-11-26)

### Added
- Laravel package auto-discovery ([upstream #82](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/82)).

### Fixed
- The merged image was not reset correctly ([upstream #93](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/93)).

### Thanks
[mazedlx](https://github.com/mazedlx), for the auto-discovery.

## 1.5.1 (2016-12-06)

### Fixed
- A QrCode generated within a loop came out wrong.

## 1.5.0 (2016-10-18)

### Added
- French translation.
- Bitcoin helper.

### Thanks
[francisek](https://github.com/francisek) and [Varpie](https://github.com/Varpie), for the French translation.

## 1.4.6 (2016-10-12)

### Added
- Portuguese translation.

### Thanks
[felipewmartins](https://github.com/felipewmartins), for the translation.

## 1.4.5 (2016-10-11)

### Added
- Spanish and Hindi translations.

### Thanks
[gtarraga](https://github.com/gtarraga) and [himanshu81494](https://github.com/himanshu81494), for the Spanish and Hindi translations.

## 1.4.4 (2016-10-10)

### Added
- Italian translation.

### Thanks
[simocosimo](https://github.com/simocosimo), for the translation.

## 1.4.3 (2016-04-24)

### Documentation
- The documentation moved to a new format.
- Typos fixed in the Russian translation.

## 1.4.2 (2016-04-16)

### Added
- Russian and Chinese translations.

### Thanks
Victoria and [blusewang](https://github.com/blusewang), for the Russian and Chinese translations.

## 1.4.1 (2016-03-17)

### Changed
- Better quality for QrCodes with a merged logo.

### Thanks
[tuupke](https://github.com/tuupke).

## 1.4.0 (2016-03-03)

### Added
- `mergeString()` merges an image given as a string.

### Thanks
[tuupke](https://github.com/tuupke).

## 1.3.3 (2016-01-31)

### Added
- `merge()` takes absolute paths.

## 1.3.2 (2015-12-22)

### Changed
- `singleton` in place of `bindShared`, for Laravel 5.2.

### Thanks
[lhdev](https://github.com/lhdev).

## 1.3.1 (2015-09-18)

### Fixed
- `merge()` did not work as expected with `size()`.

## 1.3.0 (2015-06-25)

### Added
- `merge()`.

### Documentation
- A typo fixed in the readme.

## 1.2.0 (2015-02-28)

### Added
- Full support for Laravel 5.
- Helpers: e-mail, geo, phone number, SMS and Wi-Fi.

## 1.1.1 (2014-11-15)

### Changed
- Dependencies updated.

### Fixed
- Issues in the composer file.
- Laravel information missing from the service provider.

## 1.1.0 (2014-09-26)

### Added
- The character encoding can be changed.
