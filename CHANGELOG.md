# Changelog

Changes of `jamalofski/simple-qrcode` and, up to 4.2.0, of `simplesoftwareio/simple-qrcode`. In each version, behavior changes, which can need a change in your code, come first. Upstream links point to [SimpleSoftwareIO/simple-qrcode](https://github.com/SimpleSoftwareIO/simple-qrcode).

## 4.6.0 (unreleased)

No existing signature changes.

### Behavior changes
- `SMS()` writes `sms:<number>?&body=<message>`, the message percent-encoded (RFC 3986), as `email()` and `BTC()` encode theirs. It wrote `sms:<number>&body=<message>` as it is: Android readers, ZXing among them, took `&body=...` for part of the number, so the text message did not open ([upstream #222](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/222)), and scanners cut the message at `&` or `#` and misread `?`, `%` and `+`. iPhones read both forms. `SMS('+48123456789', 'Kod: A&B #7?')` gave `sms:+48123456789&body=Kod: A&B #7?`; it now gives `sms:+48123456789?&body=Kod%3A%20A%26B%20%237%3F`. If you encoded the message yourself, remove your encoding. Every byte other than an ASCII letter or digit and `-._~` becomes three characters: the QR code gets denser, and a long message can now be too long for it.
- `phoneNumber()` and `SMS()` remove the spaces of the number, no-break ones included, its `/` and the `(0)` after a country code, and write `#` as `%23` and other dashes as `-`: RFC 3966 allows no space in a `tel:` URI, and some readers stopped at the first one; a bare `#` started the fragment of the URI, which readers drop. `phoneNumber('+48 123 456 789')` gave `tel:+48 123 456 789`; it now gives `tel:+48123456789`, and `phoneNumber('+44 (0)20 7946 0000')` gives `tel:+442079460000`. The rest of the number is kept: `-`, `.` and parentheses, the letters of a vanity number, `,` pauses and `;ext=` extensions work as before. A number with nothing to dial, empty or missing, throws an `InvalidArgumentException`; `SMS()` with no number, `null` or `''` still leaves the recipient out.
- `geo()` throws an `InvalidArgumentException` when a coordinate is missing, is not a number or a numeric string, is not finite, or is out of range: a latitude between -90 and 90, a longitude between -180 and 180. Such values went into the QR code as they were, which map applications do not read.
- `wiFi()` ends the string with `;;`, as in the [ZXing format](https://github.com/zxing/zxing/wiki/Barcode-Contents#wi-fi-network-config-android-ios-11): `WIFI:T:WPA;S:mynetwork;P:mypass;` is now `WIFI:T:WPA;S:mynetwork;P:mypass;;`. ZXing and Android read both, so this matters only if you compare the raw string. The SSID and the password are still written as they are, without double quotes around values that look like hex: Android adds its own quotes, and reads a password of 64 hex digits as the raw WPA key.
- `merge()` and `mergeString()` throw an `InvalidArgumentException` when they are called with a percentage that is not over 0 and at most 1, NaN included: 0 merged no logo while raising the error correction to `H`, a negative percentage drew no logo in `png` and `webp` and an `<image>` of negative width in `svg`, and NaN gave a PHP warning in `png` and a width of `nan` in `svg`. A percentage over 1 threw when the QrCode was generated, with a message that said it had to be less than 1 although 1 is accepted; it now throws in `merge()`. `ImageMerge` and `SvgImageMerge` reject the same percentages with the same message.
- `clearUnderLogo()` makes `generate()` throw a `WriterException` when the cleared area damages more codewords of a block than the error correction repairs: the QR code it returned could not be decoded by any reader. This happens on short content, where the modules are large, with a large image or margin. The message gives the fixes, `errorCorrection('H')` first when the level is lower. Codes that could be read are generated as before.

### Fixed
- `SMS()` takes a message outside ISO-8859-1, in Polish or with an emoji, at the default encoding: the encoded message is ASCII, where the raw one threw a `WriterException` without `encoding('UTF-8')`.
- `geo()` writes a coordinate under 0.0001 in decimal notation: `geo(51.4779, -0.00001)` gave `geo:51.4779,-1.0E-5`, which is not a valid geo URI (RFC 5870); it now gives `geo:51.4779,-0.00001`. The other coordinates are written as before, with the 14 significant digits PHP gives a float, and a numeric string already in decimal notation is kept as it is.

### Documentation
- The `merge()` documentation gives the range of the percentage.
- The table of common prefixes shows the `sms:` format the helper writes, `sms:555-555-5555?&body=...`; it showed `sms:555-555-5555:...`.
- The table of common prefixes shows the Wi-Fi format the helper writes, `WIFI:T:WPA;S:...;P:...;H:true;;`; it showed `wifi:WEP/WPA;SSID;PSK;Hidden(True/False)`, which no reader understands.
- The `phoneNumber()` and `SMS()` sections say how the number is written.

### Thanks
[pawell67](https://github.com/pawell67), who wrote the encoding of the SMS message, the check of `clearUnderLogo()`, the decimal coordinates of `geo()`, the check of the merge percentage, the cleanup of phone numbers and the end of the Wi-Fi string ([#1](https://github.com/Jamalofski/simple-qrcode/pull/1), [#2](https://github.com/Jamalofski/simple-qrcode/pull/2), [#3](https://github.com/Jamalofski/simple-qrcode/pull/3), [#4](https://github.com/Jamalofski/simple-qrcode/pull/4), [#5](https://github.com/Jamalofski/simple-qrcode/pull/5), [#6](https://github.com/Jamalofski/simple-qrcode/pull/6)).

## 4.5.3 (2026-11-22)

### Fixed
- `BTC()` writes amounts in decimal, to the satoshi: under 0.0001 BTC they came out as `1.0E-5`, which wallets do not read, and some others as `0.30000000000000004`.
- `wiFi()` writes a boolean `hidden` as `H:true` or `H:false`: it came out as `H:1` or `H:`, which readers do not understand. The strings `'true'` and `'false'` work as before.
- `merge()` throws an `InvalidArgumentException` that names a file it cannot read, and, in `png` and `webp`, one that says so for content that is not an image (text, an empty string, an svg logo). Both gave a PHP warning, then failed further on.
- A call to a helper that does not exist names it in the `BadMethodCallException`, which had no message.

### Documentation
- The `merge()` and `mergeString()` examples pass a text to `generate()`, in every language: copied as they were, they failed with an `ArgumentCountError`.
- iPhones read Wi-Fi QR codes from the Camera app since iOS 11: the documentation said Apple devices could not.
- The French documentation is up to date; the other translations, which predate version 4, open with a notice that points to the English one.
- The PHPDoc is corrected and completed for IDEs and static analysis, which now checks the source at PHPStan level 8. `generate()` declares that it returns null only with a file, so the analysis of your own code no longer expects null from `generate('...')` or from the helpers.

## 4.5.2 (2026-11-20)

No code change: PHP 8.6, released on 2026-11-19, is tested with Laravel 12 and 13, `png` with and without `imagick`. Laravel 11 does not support it, as with PHP 8.5. `composer.json` already allowed PHP 8.6, so 4.5.1 installs on it too.

### Documentation
- The README lists PHP 8.2 to 8.6.

## 4.5.1 (2026-11-17)

### Changed
- A content too long for a QR code throws a `WriterException` that says so: its size in bytes, the error correction it was encoded at, a merged logo raising it to `H`, and the capacity of the largest QR code at each level ([upstream #282](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/282)). It was bacon's bare "Data too big", which stays available as the previous exception.

### Fixed
- `merge()` reads a path relative to the base path of the application without a leading slash, such as `public/logo.png`: it looked for `<base path>public/logo.png`. The examples of the documentation had no leading slash. A path with one gives the same file as before.

### Documentation
- `SECURITY.md` lists 4.5.x as the supported version; it still listed 4.3.x.

## 4.5.0 (2026-11-14)

No existing signature changes.

### Behavior changes
- With `imagick`, `png` and `webp` images whose modules and eyes are squares, the default, are drawn without antialiasing, so small images are sharp: antialiasing blurred the edges of modules that do not fall on whole pixels ([upstream #209](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/209), [#263](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/263)). The pixels change, which matters only if you compare images. This needs `bacon/bacon-qr-code` 3.1 or later; GD was already sharp.
- `Generator` gains public methods (`clearUnderLogo`, `customStyle`, `customEye`): a subclass that already defines one of them must match its new signature.

### Added
- `clearUnderLogo()` removes the modules under a merged logo instead of covering them: the logo sits on the background, on an area cut along the modules, with an optional margin in modules around it ([upstream #192](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/192)). The eyes and the format information stay. In `png`, `webp` and `svg`; `eps` ignores the logo.
- `customStyle()` and `customEye()` draw the modules and the eyes with your own `bacon/bacon-qr-code` module and eye ([upstream #250](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/250), [#258](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/258)). In `png` and `webp`, they need `imagick`.
- `calendar()`: a calendar event (iCalendar `VEVENT`) with times in UTC, all-day events and escaped text ([upstream #116](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/116)).

### Changed
- The archive Composer installs holds `src`, `composer.json`, the license, the readme and the changelog only: the tests, the documentation and its images are left out.

### Fixed
- `style()` takes a size of 1, which bacon accepts, and rejects a size of 0 for `dot` and `round` when it is called, where bacon failed later in `generate()` ([upstream #291](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/291)). `style('square', 0)` is still accepted.

### Documentation
- The e-mail example casts the QrCode to a string: since 4.1, `generate()` returns an `HtmlString` with Laravel, and `embedData()` only takes a string ([upstream #284](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/284), [#297](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/297)).
- An `svg` QrCode resizes with CSS, through its `viewBox` ([upstream #230](https://github.com/SimpleSoftwareIO/simple-qrcode/issues/230)).

### Thanks
[adrum](https://github.com/adrum), [muarachmann](https://github.com/muarachmann) and [DonCamillo11](https://github.com/DonCamillo11), whose upstream pull requests ([#258](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/258), [#202](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/202), [#291](https://github.com/SimpleSoftwareIO/simple-qrcode/pull/291)) proposed the custom styles and eyes, the calendar event and the bounds of `style()`; and [bilogic](https://github.com/bilogic), who described in upstream #192 how to clear the modules under a logo.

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
