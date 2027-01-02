<?php
namespace RecentProductsBlock\Inc;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GetCSS {

	// ─── CSS Sanitization Helpers ───────────────────────────────────────

	/**
	 * Text of a saved value; '' for a list or object, which has no meaning as a CSS value.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	private static function text( $value ) {
		return is_scalar( $value ) ? (string) $value : '';
	}

	/**
	 * Sanitize a generic CSS value.
	 * Strips dangerous constructs like expression(), javascript:, extra braces.
	 *
	 * @param string $value     Raw CSS value.
	 * @param bool   $is_modern Whether var() may stay. Only for a color or gradient that was checked as such.
	 * @return string Sanitized CSS value.
	 */
	static function sanitize_css_value( $value, $is_modern = false ) {
		$value = self::text( $value );

		if ( '' === $value ) {
			return '';
		}

		// Remove null bytes.
		$value = str_replace( "\0", '', $value );

		// Block dangerous CSS expressions / script injections.
		$blocked_patterns = [
			'/expression\s*\(/i',
			'/javascript\s*:/i',
			'/behaviour\s*:/i',
			'/behavior\s*:/i',
			'/-moz-binding/i',
		];

		if ( ! $is_modern ) {
			$blocked_patterns[] = '/\bvar\s*\(/i'; // Disable CSS var() injection from user input
		}

		foreach ( $blocked_patterns as $pattern ) {
			if ( preg_match( $pattern, $value ) ) {
				return '';
			}
		}

		// Remove any stray braces or angle brackets that could break out of a CSS rule.
		$value = str_replace( [ '{', '}', '<', '>' ], '', $value );

		// Remove semicolons (they could terminate a rule and inject new ones).
		// Note: semicolons are added by the CSS generator, not expected in values.
		$value = str_replace( ';', '', $value );

		// Limit length to prevent abuse.
		if ( strlen( $value ) > 500 ) {
			return '';
		}

		return trim( $value );
	}

	/**
	 * A theme color or modern CSS color, such as var(--wp--preset--color--x, #123), color-mix(), oklch() or
	 * light-dark(). Only the characters such a value needs, every bracket closed, and no function that loads a file.
	 *
	 * @param string $value Raw value.
	 * @return bool
	 */
	private static function is_color_function( $value ) {
		if ( strlen( $value ) > 500 || ! preg_match( '/^[a-z0-9\s#%.,()+*\/_-]+$/iD', $value ) || false !== strpos( $value, '/*' ) || false !== strpos( $value, '*/' ) ) {
			return false;
		}

		// It starts with a color function, and only color functions may be used at every depth.
		if ( ! preg_match( '/^[a-z-]+\(/i', $value ) ) {
			return false;
		}

		preg_match_all( '/([a-z0-9_-]*)\s*\(/i', $value, $names );
		if ( array_diff( array_map( 'strtolower', $names[1] ), [ 'var', 'color-mix', 'color', 'light-dark', 'oklch', 'oklab', 'lch', 'lab', 'hwb', 'rgb', 'rgba', 'hsl', 'hsla' ] ) ) {
			return false;
		}

		// One function that closes at the very end.
		$depth = 0;
		$last  = strlen( $value ) - 1;
		for ( $i = 0; $i <= $last; $i++ ) {
			if ( '(' === $value[ $i ] ) {
				$depth++;
			} elseif ( ')' === $value[ $i ] && ( --$depth < 0 || ( 0 === $depth && $i < $last ) ) ) {
				return false;
			}
		}

		return 0 === $depth;
	}

	/**
	 * Sanitize a CSS color value.
	 * Allows: hex, rgb(), rgba(), hsl(), hsla(), named colors, transparent, inherit, currentColor.
	 *
	 * @param string $color     Raw color string.
	 * @param bool   $is_modern Whether theme colors and modern color functions are allowed too.
	 * @return string Sanitized color or empty string.
	 */
	static function sanitize_css_color( $color, $is_modern = false ) {
		$color = trim( self::text( $color ) );

		if ( '' === $color ) {
			return '';
		}

		// Hex colors: #RGB, #RRGGBB, #RGBA, #RRGGBBAA
		if ( preg_match( '/^#[0-9a-fA-F]{3,8}$/', $color ) ) {
			return $color;
		}

		// rgb() / rgba() — allow numbers, commas, spaces, dots, slashes, percentages.
		if ( preg_match( '/^rgba?\(\s*[\d\s,.\/%]+\)$/i', $color ) ) {
			return $color;
		}

		// hsl() / hsla()
		if ( preg_match( '/^hsla?\(\s*[\d\s,.\/%deg]+\)$/i', $color ) ) {
			return $color;
		}

		// Named colors and keywords.
		$named_colors = [
			'transparent', 'inherit', 'initial', 'unset', 'currentcolor', 'currentColor',
			'aliceblue', 'antiquewhite', 'aqua', 'aquamarine', 'azure', 'beige', 'bisque',
			'black', 'blanchedalmond', 'blue', 'blueviolet', 'brown', 'burlywood', 'cadetblue',
			'chartreuse', 'chocolate', 'coral', 'cornflowerblue', 'cornsilk', 'crimson', 'cyan',
			'darkblue', 'darkcyan', 'darkgoldenrod', 'darkgray', 'darkgreen', 'darkgrey',
			'darkkhaki', 'darkmagenta', 'darkolivegreen', 'darkorange', 'darkorchid', 'darkred',
			'darksalmon', 'darkseagreen', 'darkslateblue', 'darkslategray', 'darkslategrey',
			'darkturquoise', 'darkviolet', 'deeppink', 'deepskyblue', 'dimgray', 'dimgrey',
			'dodgerblue', 'firebrick', 'floralwhite', 'forestgreen', 'fuchsia', 'gainsboro',
			'ghostwhite', 'gold', 'goldenrod', 'gray', 'green', 'greenyellow', 'grey',
			'honeydew', 'hotpink', 'indianred', 'indigo', 'ivory', 'khaki', 'lavender',
			'lavenderblush', 'lawngreen', 'lemonchiffon', 'lightblue', 'lightcoral', 'lightcyan',
			'lightgoldenrodyellow', 'lightgray', 'lightgreen', 'lightgrey', 'lightpink',
			'lightsalmon', 'lightseagreen', 'lightskyblue', 'lightslategray', 'lightslategrey',
			'lightsteelblue', 'lightyellow', 'lime', 'limegreen', 'linen', 'magenta', 'maroon',
			'mediumaquamarine', 'mediumblue', 'mediumorchid', 'mediumpurple', 'mediumseagreen',
			'mediumslateblue', 'mediumspringgreen', 'mediumturquoise', 'mediumvioletred',
			'midnightblue', 'mintcream', 'mistyrose', 'moccasin', 'navajowhite', 'navy',
			'oldlace', 'olive', 'olivedrab', 'orange', 'orangered', 'orchid', 'palegoldenrod',
			'palegreen', 'paleturquoise', 'palevioletred', 'papayawhip', 'peachpuff', 'peru',
			'pink', 'plum', 'powderblue', 'purple', 'rebeccapurple', 'red', 'rosybrown',
			'royalblue', 'saddlebrown', 'salmon', 'sandybrown', 'seagreen', 'seashell', 'sienna',
			'silver', 'skyblue', 'slateblue', 'slategray', 'slategrey', 'snow', 'springgreen',
			'steelblue', 'tan', 'teal', 'thistle', 'tomato', 'turquoise', 'violet', 'wheat',
			'white', 'whitesmoke', 'yellow', 'yellowgreen',
		];

		if ( in_array( strtolower( $color ), array_map( 'strtolower', $named_colors ), true ) ) {
			return $color;
		}

		return $is_modern && self::is_color_function( $color ) ? $color : '';
	}

	/**
	 * Sanitize a CSS dimension value (e.g., 10px, 1.5em, 100%).
	 *
	 * @param string $value Raw dimension.
	 * @return string Sanitized dimension or empty string.
	 */
	static function sanitize_css_dimension( $value ) {
		$value = trim( self::text( $value ) );

		if ( '' === $value ) {
			return '';
		}

		// Allow numeric values with optional unit.
		if ( preg_match( '/^-?\d+(\.\d+)?\s*(px|em|rem|%|vh|vw|vmin|vmax|pt|cm|mm|in|ex|ch)?$/i', $value ) ) {
			return $value;
		}

		// Allow keywords.
		$keywords = [ 'auto', 'inherit', 'initial', 'unset', 'none', '0' ];
		if ( in_array( strtolower( $value ), $keywords, true ) ) {
			return $value;
		}

		return '';
	}

	/**
	 * A dimension for a list of values: an emptied one counts as 0, or the next values would move to its place.
	 *
	 * @param mixed $value Raw dimension.
	 * @return string
	 */
	private static function dimension_or_zero( $value ) {
		$value = self::sanitize_css_dimension( $value );

		return '' === $value ? '0px' : $value;
	}

	/**
	 * Sanitize a border radius: one to four dimensions. The Border control saves four ("10px 10px 10px 10px").
	 *
	 * @param mixed $value Raw radius.
	 * @return string[] One to four dimensions, or an empty list.
	 */
	static function sanitize_css_radius( $value ) {
		$parts = preg_split( '/\s+/', trim( self::text( $value ) ), -1, PREG_SPLIT_NO_EMPTY );
		$clean = array_filter( array_map( [ __CLASS__, 'sanitize_css_dimension' ], $parts ), 'strlen' );

		return ( $parts && count( $parts ) <= 4 && count( $clean ) === count( $parts ) ) ? $parts : [];
	}

	/**
	 * Sanitize a CSS gradient value.
	 *
	 * @param string $gradient  Raw gradient string.
	 * @param bool   $is_modern Whether theme colors, var(--…), are allowed in it.
	 * @return string Sanitized gradient or empty string.
	 */
	static function sanitize_css_gradient( $gradient, $is_modern = false ) {
		$gradient = trim( self::text( $gradient ) );

		if ( '' === $gradient ) {
			return '';
		}

		// Must start with a gradient function.
		if ( ! preg_match( '/^(linear-gradient|radial-gradient|conic-gradient|repeating-linear-gradient|repeating-radial-gradient)\s*\(/i', $gradient ) ) {
			return '';
		}

		// Apply general sanitization (blocks expressions/scripts, removes braces).
		$gradient = self::sanitize_css_value( $gradient, $is_modern );

		// Re-check it still looks like a gradient after sanitization.
		if ( '' === $gradient ) {
			return '';
		}

		// Only colors, angles, percentages and keywords: no quotes, escapes or comments.
		if ( ! preg_match( '/^[a-z0-9\s#%.,()+*\/_-]+$/i', $gradient ) || false !== strpos( $gradient, '/*' ) ) {
			return '';
		}

		// No function that loads a file, so visitors never request an address from a saved gradient.
		if ( preg_match( '/(?:url|image|image-set|cross-fade|element|src|paint)\s*\(/i', $gradient ) ) {
			return '';
		}

		// Every bracket must close in order: an open one, as in "red))(", would swallow the CSS that follows.
		$depth = 0;
		foreach ( str_split( $gradient ) as $char ) {
			if ( '(' === $char ) {
				$depth++;
			} elseif ( ')' === $char && --$depth < 0 ) {
				return '';
			}
		}

		if ( 0 !== $depth ) {
			return '';
		}

		return $gradient;
	}

	/**
	 * Sanitize a CSS font family name.
	 *
	 * @param string $family Raw font family.
	 * @return string Sanitized font family.
	 */
	static function sanitize_css_font_family( $family ) {
		// Quotes are added where the name is printed; a quote inside it would end the CSS string.
		$family = trim( str_replace( [ '"', "'" ], '', self::text( $family ) ) );

		if ( '' === $family || 'Default' === $family ) {
			return '';
		}

		// Allow only alphanumeric, spaces, hyphens, underscores, commas and dots.
		if ( preg_match( '/^[a-zA-Z0-9\s\-_,.]+$/', $family ) ) {
			return $family;
		}

		return '';
	}

	/**
	 * Validate a CSS keyword against an allowlist.
	 *
	 * @param string $value   Raw value.
	 * @param array  $allowed Allowed values.
	 * @return string Validated value or empty string.
	 */
	static function sanitize_css_keyword( $value, $allowed ) {
		$value = trim( strtolower( self::text( $value ) ) );
		return in_array( $value, $allowed, true ) ? $value : '';
	}

	/**
	 * Sanitize a URL for use inside url("…") in CSS.
	 *
	 * @param string $url Raw URL.
	 * @return string Sanitized URL or empty string.
	 */
	static function sanitize_css_url( $url ) {
		$url = trim( self::text( $url ) );

		if ( '' === $url ) {
			return '';
		}

		// Not esc_url(): it is for HTML and turns & into &#038;, which a <style> tag does not turn back.
		$url = esc_url_raw( $url, [ 'http', 'https' ] );

		// Only allow http/https protocols.
		if ( ! preg_match( '/^https?:\/\//i', $url ) && ! empty( $url ) ) {
			return '';
		}

		// Encode every character that could end the CSS string or the url().
		return strtr( $url, [
			'"'  => '%22',
			"'"  => '%27',
			'('  => '%28',
			')'  => '%29',
			'\\' => '%5C',
			' '  => '%20',
		] );
	}


	// ─── CSS Generation Methods ────────────────────────────────────────
	// $is_applied: whether the corrected style may be printed (Recent_Products_Block_Legacy::is_applied()).
	// Without it each method prints exactly what it printed before, so existing pages keep their look.

	static function isValidCSS( $property, $value, $is_modern = false ) {
		if ( empty( $value ) && $value !== '0' && $value !== 0 ) {
			return '';
		}

		$value = self::sanitize_css_value( $value, $is_modern );

		if ( '' === $value ) {
			return '';
		}

		return "$property: $value;";
	}

	static function getBackgroundCSS( $bg, $isSolid = true, $isGradient = true, $isImage = true, $is_applied = false ) {

		$type       = self::sanitize_css_keyword( $bg['type'] ?? 'solid', [ 'solid', 'gradient', 'image' ] ) ?: 'solid';
		$color      = self::sanitize_css_color( $bg['color'] ?? '', $is_applied );
		$gradient   = self::sanitize_css_gradient( $bg['gradient'] ?? 'linear-gradient(135deg, #0040E3, #18D4FD)', $is_applied );
		$image      = $bg['image'] ?? [];
		$positions  = [
			'center center', 'center top', 'center bottom',
			'left top', 'left center', 'left bottom',
			'right top', 'right center', 'right bottom',
			'top', 'bottom', 'left', 'right', 'center',
		];
		if ( $is_applied ) {
			// The order the position control saves.
			$positions = array_merge( $positions, [ 'top left', 'top center', 'top right', 'center left', 'center right', 'bottom left', 'bottom center', 'bottom right' ] );
		}
		$position   = self::sanitize_css_keyword( $bg['position'] ?? 'center center', $positions ) ?: 'center center';
		$attachment = self::sanitize_css_keyword( $bg['attachment'] ?? '', [ 'scroll', 'fixed', 'local', '' ] );
		$repeat     = self::sanitize_css_keyword( $bg['repeat'] ?? '', [ 'repeat', 'no-repeat', 'repeat-x', 'repeat-y', 'space', 'round', '' ] );
		$size       = self::sanitize_css_keyword( $bg['size'] ?? '', [ 'auto', 'cover', 'contain', '' ] );
		$overlay    = self::sanitize_css_color( $bg['overlayColor'] ?? '', $is_applied );

		if ( 'gradient' === $type && $isGradient ) {
			$styles = self::isValidCSS( 'background', $gradient, $is_applied );

		} elseif ( 'image' === $type && $isImage ) {

			$imgUrl = self::sanitize_css_url( $image['url'] ?? '' );

			$styles =
				( '' === $imgUrl ? 'background: url();' : "background: url(\"$imgUrl\");" ) .
				self::isValidCSS( 'background-color', $overlay, $is_applied ) .
				self::isValidCSS( 'background-position', $position ) .
				self::isValidCSS( 'background-size', $size ) .
				self::isValidCSS( 'background-repeat', $repeat ) .
				self::isValidCSS( 'background-attachment', $attachment ) .
				"background-blend-mode: overlay;";

		} else {
			$styles = $isSolid ? self::isValidCSS( 'background', $color, $is_applied ) : '';
		}

		return $styles;
	}

	static function getBorderCSS( $border, $is_applied = false ) {

		$width  = self::sanitize_css_dimension( $border['width'] ?? '0px' );
		$style  = self::sanitize_css_keyword( $border['style'] ?? 'solid', [ 'solid', 'dashed', 'dotted', 'double', 'groove', 'ridge', 'inset', 'outset', 'none', 'hidden' ] ) ?: 'solid';
		$color  = self::sanitize_css_color( $border['color'] ?? '#0000', $is_applied );
		$sides  = [ 'all', 'top', 'right', 'bottom', 'left', 'top right', 'top left', 'bottom right', 'bottom left', 'top bottom', 'left right' ];
		if ( $is_applied ) {
			// The names the Sides control saves (topRight), in lower case.
			$sides = array_merge( $sides, [ 'topright', 'topbottom', 'topleft', 'toprightbottom', 'toprightleft', 'topbottomleft', 'rightbottom', 'rightleft', 'rightbottomleft', 'bottomleft' ] );
		}
		$side   = self::sanitize_css_keyword( $border['side'] ?? 'all', $sides ) ?: 'all';
		$radius = $is_applied
			? implode( ' ', self::sanitize_css_radius( $border['radius'] ?? '0px' ) )
			: self::sanitize_css_dimension( $border['radius'] ?? '0px' );

		$borderSideCheck = function( $s ) use ( $side ) {
			$bSide = strtolower( $side );
			return false !== strpos( $bSide, 'all' ) || false !== strpos( $bSide, $s );
		};

		$noWidth    = $width === '0px' || ! $width;
		$borderCSS  = "$width $style $color";
		$styles     = '';

		foreach ( [ 'top', 'right', 'bottom', 'left' ] as $s ) {
			if ( ! $noWidth && $borderSideCheck( $s ) ) {
				$styles .= "border-$s: $borderCSS;";
			}
		}

		if ( $radius ) {
			$styles .= "border-radius: $radius;";
		}

		return $styles;
	}

	static function getColorsCSS( $colors, $is_applied = false ) {

		$color     = self::sanitize_css_color( $colors['color'] ?? '', $is_applied );
		$bgType    = self::sanitize_css_keyword( $colors['bgType'] ?? 'solid', [ 'solid', 'gradient' ] ) ?: 'solid';
		$bg        = self::sanitize_css_color( $colors['bg'] ?? '', $is_applied );
		$gradient  = self::sanitize_css_gradient( $colors['gradient'] ?? 'linear-gradient(135deg, #0040E3, #18D4FD)', $is_applied );

		$background = ( 'gradient' === $bgType ) ? $gradient : $bg;

		$styles  = self::isValidCSS( 'color', $color, $is_applied );
		$styles .= ( $gradient || $bg ) ? self::isValidCSS( 'background', $background, $is_applied ) : '';

		return $styles;
	}

	static function getShadowCSS( $shadow, $is_applied = false ) {
		// The Shadow control saves a list; older blocks have one shadow.
		if ( $is_applied && is_array( $shadow ) && isset( $shadow[0] ) ) {
			return self::getMuiltShadowCSS( $shadow, true );
		}

		$type     = self::sanitize_css_keyword( $shadow['type'] ?? 'box', [ 'box', 'text' ] ) ?: 'box';
		$hOffset  = self::sanitize_css_dimension( $shadow['hOffset'] ?? '0px' );
		$vOffset  = self::sanitize_css_dimension( $shadow['vOffset'] ?? '0px' );
		$blur     = self::sanitize_css_dimension( $shadow['blur'] ?? '0px' );
		$spread   = self::sanitize_css_dimension( $shadow['spreed'] ?? '0px' );
		$color    = self::sanitize_css_color( $shadow['color'] ?? '#7090b0', $is_applied );
		$isInset  = ! empty( $shadow['isInset'] );

		$inset       = $isInset ? 'inset' : '';
		$offsetBlur  = "$hOffset $vOffset $blur";

		$styles = ( 'text' === $type )
			? "$offsetBlur $color"
			: "$offsetBlur $spread $color $inset";

		return $styles ?: 'none';
	}

	static function checkUnit( $size, $is_applied = false ) {

		$value = self::text( $size );
		// "3rem" also ends with "em", so rem must come first to be found.
		$units = $is_applied ? [ 'px', 'rem', 'em', '%', 'vh', 'vw' ] : [ 'px', 'em', 'rem', '%', 'vh', 'vw' ];

		foreach ( $units as $unit ) {
			if ( substr( $value, -strlen( $unit ) ) === $unit ) {
				// Validate the numeric part.
				$numPart = substr( $value, 0, -strlen( $unit ) );
				if ( is_numeric( $numPart ) ) {
					return $value;
				}
				return '';
			}
		}

		if ( is_numeric( $size ) ) {
			return $value . 'px';
		}

		return '';
	}

	static function getTypoCSS( $selector, $typo, $isFamily = true, $is_applied = false ) {

		$fontFamily     = $typo['fontFamily'] ?? 'Default';
		$fontCategory   = self::sanitize_css_font_family( $typo['fontCategory'] ?? 'sans-serif' );
		$fontVariant    = $typo['fontVariant'] ?? 400;
		$fontWeight     = self::sanitize_css_keyword( $typo['fontWeight'] ?? '', [ '', '100', '200', '300', '400', '500', '600', '700', '800', '900', 'normal', 'bold', 'bolder', 'lighter' ] );
		$isUploadFont   = $typo['isUploadFont'] ?? true;

		$fontSize = $typo['fontSize'] ?? [
			'desktop' => null,
			'tablet'  => null,
			'mobile'  => null
		];

		$fontStyle      = self::sanitize_css_keyword( $typo['fontStyle'] ?? '', [ '', 'normal', 'italic', 'oblique' ] );
		$textTransform  = self::sanitize_css_keyword( $typo['textTransform'] ?? '', [ '', 'none', 'capitalize', 'uppercase', 'lowercase' ] );
		$textDecoration = self::sanitize_css_keyword( $typo['textDecoration'] ?? '', [ '', 'none', 'underline', 'overline', 'line-through' ] );
		$lineHeight     = self::sanitize_css_dimension( $typo['lineHeight'] ?? '' );
		$letterSpace    = self::sanitize_css_dimension( $typo['letterSpace'] ?? '' );

		$cleanedFontFamily = self::sanitize_css_font_family( $fontFamily );
		$isEmptyFamily   = ! $isFamily || ! $cleanedFontFamily || 'Default' === $fontFamily;

		$desktop = $fontSize['desktop'] ?? $fontSize;
		$tablet  = $fontSize['tablet'] ?? $desktop;
		$mobile  = $fontSize['mobile'] ?? $tablet;

		$tabBreakpoint    = '@media only screen and (max-width: 1024px)';
		$mobileBreakpoint = '@media only screen and (max-width: 640px)';

		// Removed external Google Fonts call to comply with WordPress.org guidelines and privacy rules (GDPR).
		// Replaced with a system default fonts fallback stack to ensure no external HTTP requests are made,
		// optimizing performance and preventing layout shifts.
		$systemFontStack = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';
		$finalFontFamily = $isEmptyFamily ? "font-family: $systemFontStack;" : "font-family: '$cleanedFontFamily', $fontCategory, $systemFontStack;";

		$styles =
			$finalFontFamily .
			self::isValidCSS( 'font-weight', $fontWeight ) .
			self::isValidCSS( 'font-size', self::checkUnit( $desktop, $is_applied ) ) .
			self::isValidCSS( 'font-style', $fontStyle ) .
			self::isValidCSS( 'text-transform', $textTransform ) .
			self::isValidCSS( 'text-decoration', $textDecoration ) .
			self::isValidCSS( 'line-height', $lineHeight ) .
			self::isValidCSS( 'letter-spacing', $letterSpace );

		return [
			'googleFontLink' => '', // External font loading completely removed

			'styles' => preg_replace(
				'/\s+/',
				' ',
				trim("
					$selector { $styles }

					$tabBreakpoint {
						$selector { " . self::isValidCSS( 'font-size', self::checkUnit( $tablet, $is_applied ) ) . " }
					}

					$mobileBreakpoint {
						$selector { " . self::isValidCSS( 'font-size', self::checkUnit( $mobile, $is_applied ) ) . " }
					}
				")
			)
		];
	}

	static function getBoxCSS( $margin, $is_applied = false ) {
		if ( $is_applied ) {
			return implode( ' ', array_map( function ( $side ) use ( $margin ) {
				return self::dimension_or_zero( $margin[ $side ] ?? '0px' );
			}, [ 'top', 'right', 'bottom', 'left' ] ) );
		}

		return self::sanitize_css_dimension( $margin['top'] ?? '0px' ) . ' ' .
		       self::sanitize_css_dimension( $margin['right'] ?? '0px' ) . ' ' .
		       self::sanitize_css_dimension( $margin['bottom'] ?? '0px' ) . ' ' .
		       self::sanitize_css_dimension( $margin['left'] ?? '0px' );
	}

	static function getMuiltShadowCSS( $shadow, $is_applied = false ) {

		if ( empty( $shadow ) || ! is_array( $shadow ) ) {
			return 'none';
		}

		if ( $is_applied ) {
			return implode( ', ', array_map( [ __CLASS__, 'getOneShadowCSS' ], array_values( $shadow ) ) );
		}

		$shadow    = $shadow[0] ?? [];
		$type      = self::sanitize_css_keyword( $shadow['type'] ?? 'box', [ 'box', 'text' ] ) ?: 'box';
		$hOffset   = self::sanitize_css_dimension( $shadow['hOffset'] ?? '0px' );
		$vOffset   = self::sanitize_css_dimension( $shadow['vOffset'] ?? '0px' );
		$blur      = self::sanitize_css_dimension( $shadow['blur'] ?? '0px' );
		$spread    = self::sanitize_css_dimension( $shadow['spreed'] ?? '0px' );
		$color     = self::sanitize_css_color( $shadow['color'] ?? '#7090b0' );
		$isInset   = ! empty( $shadow['isInset'] );

		$inset = $isInset ? 'inset' : '';
		$offset = "$hOffset $vOffset $blur";

		return ( 'text' === $type )
			? "$offset $color"
			: "$offset $spread $color $inset";
	}

	/**
	 * One shadow of a list.
	 *
	 * @param mixed $shadow Saved shadow.
	 * @return string
	 */
	private static function getOneShadowCSS( $shadow ) {
		$type   = self::sanitize_css_keyword( $shadow['type'] ?? 'box', [ 'box', 'text' ] ) ?: 'box';
		$color  = self::sanitize_css_color( $shadow['color'] ?? '#7090b0', true );
		$offset = self::dimension_or_zero( $shadow['hOffset'] ?? '' ) . ' ' . self::dimension_or_zero( $shadow['vOffset'] ?? '' ) . ' ' . self::dimension_or_zero( $shadow['blur'] ?? '' );

		return 'text' === $type
			? trim( "$offset $color" )
			: trim( $offset . ' ' . self::dimension_or_zero( $shadow['spreed'] ?? '' ) . " $color" ) . ( empty( $shadow['isInset'] ) ? '' : ' inset' );
	}
}