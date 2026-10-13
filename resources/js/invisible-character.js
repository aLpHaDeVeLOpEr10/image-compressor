import { track } from './analytics.js';

/**
 * Fallback text for messages; the page passes the admin-managed versions in settings.messages.
 * :tokens are replaced with runtime values.
 */
const DEFAULT_MESSAGES = {
    copied: 'Copied',
    copied_count: ':count invisible characters copied',
    copy_failed: 'Copying failed. Select the text and press Ctrl+C or Cmd+C.',
    count_invalid: 'Enter a number between 1 and :max.',
    none_found: 'No invisible characters found.',
    found: 'Found :count invisible characters:',
    removed: 'Removed :count invisible characters.',
    characters: 'Characters: :count',
    cleared: 'Text cleared.',
};

/** Format characters (Cf), separators other than the normal space (Zs), the Hangul/Braille blanks and the invisible Khmer and Mongolian marks. */
const INVISIBLE_PATTERN = /[\p{Cf}\u00A0\u2000-\u200A\u202F\u205F\u3000\u034F\u115F\u1160\u17B4\u17B5\u180B-\u180D\u2800\u3164\uFFA0]/gu;

const codePointOf = (character) => character.codePointAt(0).toString(16).toUpperCase().padStart(4, '0');

/** Copy text to the clipboard, falling back to a hidden textarea where the Clipboard API is unavailable. */
async function copyText(text) {
    if (navigator.clipboard?.writeText && window.isSecureContext) {
        try {
            await navigator.clipboard.writeText(text);

            return true;
        } catch {
            // Fall through to the legacy method.
        }
    }

    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.append(textarea);
    textarea.select();

    try {
        return document.execCommand('copy');
    } catch {
        return false;
    } finally {
        textarea.remove();
    }
}

class InvisibleCharacterTool {
    constructor(root) {
        this.root = root;
        this.settings = JSON.parse(root.dataset.settings || '{}');
        this.messages = { ...DEFAULT_MESSAGES, ...(this.settings.messages || {}) };
        this.names = new Map((this.settings.characters || []).map((character) => [character.code, character.name]));
        this.liveRegion = root.querySelector('[data-live-region]');

        this.bindCopyButtons();
        this.bindGenerator();
        this.bindTester();
        this.bindChecker();
    }

    message(key, tokens = {}) {
        return Object.entries(tokens).reduce((text, [token, value]) => text.replaceAll(`:${token}`, value), this.messages[key] || '');
    }

    announce(text) {
        this.liveRegion.textContent = '';
        requestAnimationFrame(() => {
            this.liveRegion.textContent = text;
        });
    }

    /** Copy text and show "Copied" on the button for a moment. */
    async copy(button, text, successMessage) {
        const copied = await copyText(text);
        const label = button.querySelector('[data-copy-label]');

        this.announce(copied ? successMessage : this.message('copy_failed'));

        if (!copied || !label) {
            return copied;
        }

        label.dataset.original ??= label.textContent;
        label.textContent = this.message('copied');
        clearTimeout(button.copyTimer);
        button.copyTimer = setTimeout(() => {
            label.textContent = label.dataset.original;
        }, 1500);

        return copied;
    }

    bindCopyButtons() {
        this.root.querySelectorAll('[data-copy]').forEach((button) => {
            button.addEventListener('click', async () => {
                const code = button.dataset.copy;

                if (await this.copy(button, String.fromCodePoint(parseInt(code, 16)), this.message('copied'))) {
                    track('invisible_character_copied', { code });
                }
            });
        });
    }

    bindGenerator() {
        const count = this.root.querySelector('[data-generator-count]');
        const preview = this.root.querySelector('[data-generator-preview]');
        const button = this.root.querySelector('[data-generate]');
        const error = this.root.querySelector('[data-generator-error]');
        const character = String.fromCodePoint(parseInt(this.settings.generatorCode || '3164', 16));
        const max = this.settings.maxCount || 10000;

        const amount = () => Number(count.value);
        const isValid = () => Number.isInteger(amount()) && amount() >= 1 && amount() <= max;

        const update = () => {
            error.hidden = true;
            count.removeAttribute('aria-invalid');
            preview.textContent = character.repeat(isValid() ? Math.min(amount(), 200) : 1);
        };

        this.root.querySelectorAll('[data-step]').forEach((stepButton) => {
            stepButton.addEventListener('click', () => {
                const current = Number.isInteger(amount()) ? amount() : 1;
                count.value = String(Math.min(max, Math.max(1, current + Number(stepButton.dataset.step))));
                update();
            });
        });

        count.addEventListener('input', update);

        button.addEventListener('click', async () => {
            if (!isValid()) {
                error.textContent = this.message('count_invalid', { max: max.toLocaleString() });
                error.hidden = false;
                count.setAttribute('aria-invalid', 'true');
                count.focus();

                return;
            }

            if (await this.copy(button, character.repeat(amount()), this.message('copied_count', { count: amount().toLocaleString() }))) {
                track('invisible_text_generated', { code: this.settings.generatorCode, count: amount() });
            }
        });

        update();
    }

    /**
     * The test box shows a Paste button while empty, where the browser can read the clipboard. Once it has text, it shows
     * the character count (by code point, so each invisible character counts once) with copy and clear buttons.
     */
    bindTester() {
        const input = this.root.querySelector('[data-test-input]');
        const pasteButton = this.root.querySelector('[data-paste]');
        const footer = this.root.querySelector('[data-test-footer]');
        const count = this.root.querySelector('[data-test-count]');
        const copyButton = this.root.querySelector('[data-test-copy]');
        const clearButton = this.root.querySelector('[data-test-clear]');
        const canPaste = Boolean(navigator.clipboard?.readText) && window.isSecureContext;

        const update = () => {
            pasteButton.hidden = !canPaste || input.value !== '';
            footer.hidden = input.value === '';
            count.textContent = this.message('characters', { count: [...input.value].length.toLocaleString() });
        };

        input.addEventListener('input', update);

        copyButton.addEventListener('click', () => this.copy(copyButton, input.value, this.message('copied')));

        clearButton.addEventListener('click', () => {
            input.value = '';
            update();
            input.focus();
            this.announce(this.message('cleared'));
        });

        pasteButton.addEventListener('click', async () => {
            try {
                input.value = await navigator.clipboard.readText();
            } catch {
                input.focus();
            }

            update();
        });

        update();
    }

    bindChecker() {
        const input = this.root.querySelector('[data-checker-input]');
        const result = this.root.querySelector('[data-checker-result]');
        const summary = this.root.querySelector('[data-checker-summary]');
        const list = this.root.querySelector('[data-checker-list]');
        const removeButton = this.root.querySelector('[data-checker-remove]');
        const copyButton = this.root.querySelector('[data-checker-copy]');

        const check = () => {
            const counts = new Map();

            for (const match of input.value.matchAll(INVISIBLE_PATTERN)) {
                const code = codePointOf(match[0]);
                counts.set(code, (counts.get(code) || 0) + 1);
            }

            const total = [...counts.values()].reduce((sum, value) => sum + value, 0);

            result.hidden = input.value === '';
            removeButton.disabled = total === 0;
            copyButton.disabled = input.value === '';
            summary.textContent = total === 0 ? this.message('none_found') : this.message('found', { count: total.toLocaleString() });
            list.replaceChildren(...[...counts].map(([code, amount]) => {
                const item = document.createElement('li');
                item.className = 'rounded-full border border-warning-200 bg-warning-50 px-3 py-1 text-xs font-medium text-warning-800';
                item.textContent = `${this.names.get(code) ?? 'U+' + code} (U+${code}) × ${amount.toLocaleString()}`;

                return item;
            }));

            return total;
        };

        input.addEventListener('input', check);

        removeButton.addEventListener('click', () => {
            const removed = check();
            input.value = input.value.replace(INVISIBLE_PATTERN, '');
            check();
            this.announce(this.message('removed', { count: removed.toLocaleString() }));
            track('invisible_characters_removed', { count: removed });
        });

        copyButton.addEventListener('click', () => this.copy(copyButton, input.value, this.message('copied')));
    }
}

document.querySelectorAll('[data-invisible-character]').forEach((root) => new InvisibleCharacterTool(root));
