import { createInterpolateElement, renderToString } from "@wordpress/element";

const TAGS = { strong: <strong />, code: <code /> };

/**
 * The HTML of a translated text, for the bpl-tools Welcome parts that take an HTML string.
 *
 * Only the tags named here become elements. Everything else in the text is escaped, so a translation
 * can never add markup: <img onerror=…> is shown as text.
 *
 * @param {string} text   Translated text, with tags such as <strong> and without attributes.
 * @param {Object} [tags] More elements by tag name.
 * @return {string} Safe HTML.
 */
export const toHtml = (text, tags = {}) =>
  renderToString(<>{createInterpolateElement(text, { ...TAGS, ...tags })}</>);

/**
 * One line of the changelog: a coloured label and a text. The colour follows the type, not the label,
 * so it stays the same in every language.
 *
 * @param {string} type  New, Update, Fix, Improvement or Security.
 * @param {string} label Translated label.
 * @param {string} text  Translated text.
 * @return {string} Safe HTML.
 */
export const changelogItem = (type, label, text) =>
  renderToString(
    <>
      <strong className={`wrpbChangelogBadge wrpbBadge${type}`}>{label}</strong> {text}
    </>,
  );

/**
 * A translated plain text for a bpl-tools part that parses it as HTML (the feature names).
 *
 * @param {string} text Translated text.
 * @return {string} The same text, with no way to start a tag.
 */
export const plainText = (text) => text.replace(/</g, "&lt;");
