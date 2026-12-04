import { track } from '../analytics.js';
import { initComparison } from './comparison.js';
import { CompressionError, compressInBrowser, compressOnServer, frameToFile, renderFrame, setEngineMessages, supportsWebpEncoding, usesServer } from './engine.js';
import { detectMime, formatBytes, formatDimensions, formatPercent, FORMAT_LABELS, loadImage, outputFilename } from './utils.js';
import { createZip, uniqueNames } from './zip.js';

/**
 * Fallback text for messages; the page passes the admin-managed versions in settings.messages.
 * :tokens are replaced with runtime values.
 */
const DEFAULT_MESSAGES = {
    unsupported: 'Please upload a JPG, PNG, or WebP image.',
    wrong_format: 'This tool only accepts :formats images. Please choose an image in that format.',
    too_large: 'Your image exceeds the maximum allowed file size of :mb MB.',
    invalid: "We couldn't process this image. Please try another file.",
    too_many_pixels: 'This image has very large dimensions and cannot be processed. Please resize it and try again.',
    server_too_many_pixels: 'This image is too large to process on our server. Choose JPG output, or resize the image first.',
    failed: 'Something went wrong while compressing your image. Please try again.',
    custom_target: 'Enter a target between 5 and :max KB.',
    pasted_image: 'Pasted image',
    loaded: ':name loaded. :dimensions pixels, :size. Choose settings and compress.',
    target_enter: 'Enter a custom target size in KB.',
    target_summary: 'Target size: approximately :size. Quality is lowered first, and dimensions are reduced only if needed. The exact result can vary.',
    no_target: 'No target size. The image is compressed at the selected quality.',
    quality_target: 'With a target size, this is the highest quality that will be used.',
    quality_png: 'For PNG, lower quality uses fewer colours. 100% keeps the PNG lossless.',
    quality_default: 'Lower quality produces smaller files. 70–85% is a good balance for most photos.',
    same_format: 'Same (:format)',
    png_help: 'PNG output reduces colours to a palette of up to 256 and keeps transparency. For photos, JPG or WebP is usually much smaller.',
    png_lossless: 'At 100% the PNG is lossless and keeps every colour. Lower quality reduces colours to a palette for a smaller file.',
    png_server: 'Your browser cannot run PNG compression, so PNG output is processed on our server.',
    webp_help: 'WebP supports transparency and is often smaller than JPG or PNG.',
    webp_server: 'Your browser cannot create WebP files, so WebP output is processed on our server.',
    jpg_transparency: 'JPG does not support transparency. Transparent areas become white.',
    jpg_help: 'JPG is ideal for photos. Compression is done in your browser.',
    uploading: 'Uploading and compressing…',
    compressing_browser: 'Compressing in your browser…',
    compressing: 'Compressing…',
    saved: 'You saved :percent',
    unchanged: 'The file size is unchanged',
    larger: 'The result is :percent larger',
    detail: 'Original: :original · Compressed: :compressed · Saved: :saved',
    target_reached: 'Target size reached: approximately :target requested, :produced produced.',
    target_missed: 'This image could not be reduced to approximately :target. This is the smallest result we could produce.',
    resized: 'Dimensions were reduced from :from to :to to get close to the target size.',
    already_optimized: 'The original (:size) is already well optimized for these settings. Try a lower quality or a different output format, or keep your original file.',
    processed_server: 'Compressed on our server in memory. The image was not stored.',
    processed_browser: 'Compressed in your browser. The image was not uploaded.',
    ready: 'Ready for a new image.',
    frame_invalid: 'Enter a width and height between 16 and :max pixels.',
    frame_too_many_pixels: 'That size is too large to process. Choose a smaller width and height.',
    framed: 'Resized to :size.',
    batch_count: ':count images',
    batch_loaded: ':count images ready. Choose settings and compress them all.',
    batch_skipped: ':name was skipped: :reason',
    batch_too_many: 'Only the first :max images were added. Compress the rest in another batch.',
    batch_compress: 'Compress :count Images',
    batch_waiting: 'Waiting',
    batch_working: 'Compressing…',
    batch_progress: 'Compressing image :current of :total…',
    batch_done: 'Compressed :count images. You saved :percent',
    batch_done_larger: 'Compressed :count images. The total is :percent larger',
    batch_detail: 'Total: :original → :compressed',
    batch_failed: 'Could not be compressed',
    batch_target_missed: 'Target not reached',
    batch_larger: 'Larger than the original',
    batch_download: 'Download',
    batch_zip_name: 'compressed-images.zip',
    batch_zip_preparing: 'Preparing ZIP…',
};

const fillTokens = (template, values = {}) => template.replace(/:([a-z_]+)/g, (token, name) => (name in values ? String(values[name]) : token));

class Compressor {
    constructor(root) {
        this.root = root;
        this.settings = JSON.parse(root.dataset.settings);
        this.messages = { ...DEFAULT_MESSAGES, ...(this.settings.messages ?? {}) };
        setEngineMessages(this.messages);
        this.state = { file: null, mime: null, image: null, sourceUrl: null, resultUrl: null, result: null };
        this.busy = false;
        this.job = 0;
        this.abortController = null;

        this.el = {
            stages: [...root.querySelectorAll('[data-stage]')],
            errorRegion: root.querySelector('[data-error-region]'),
            errorMessage: root.querySelector('[data-error-message]'),
            live: root.querySelector('[data-live-region]'),
            dropzone: root.querySelector('[data-dropzone]'),
            fileInput: root.querySelector('[data-file-input]'),
            preview: {
                image: root.querySelector('[data-preview-image]'),
                name: root.querySelector('[data-preview-name]'),
                dimensions: root.querySelector('[data-preview-dimensions]'),
                size: root.querySelector('[data-preview-size]'),
                format: root.querySelector('[data-preview-format]'),
            },
            form: root.querySelector('[data-controls]'),
            qualityInput: root.querySelector('[data-quality-input]'),
            qualityValue: root.querySelector('[data-quality-value]'),
            qualityHelp: root.querySelector('[data-quality-help]'),
            customTarget: root.querySelector('[data-custom-target]'),
            customTargetInput: root.querySelector('[data-custom-target-input]'),
            customTargetError: root.querySelector('[data-custom-target-error]'),
            targetSummary: root.querySelector('[data-target-summary]'),
            originalFormatLabel: root.querySelector('[data-original-format-label]'),
            outputHelp: root.querySelector('[data-output-help]'),
            batch: root.querySelector('[data-batch-panel]')
                ? {
                      panel: root.querySelector('[data-batch-panel]'),
                      single: root.querySelector('[data-single-panel]'),
                      count: root.querySelector('[data-batch-count]'),
                      list: root.querySelector('[data-batch-list]'),
                      skipped: root.querySelector('[data-batch-skipped]'),
                      headline: root.querySelector('[data-batch-headline]'),
                      detail: root.querySelector('[data-batch-detail]'),
                      results: root.querySelector('[data-batch-results]'),
                      zip: root.querySelector('[data-batch-zip]'),
                      zipLabel: root.querySelector('[data-batch-zip-label]'),
                  }
                : null,
            frame: root.querySelector('[data-frame]')
                ? {
                      presets: [...root.querySelectorAll('[data-frame-preset]')],
                      width: root.querySelector('[data-frame-width]'),
                      height: root.querySelector('[data-frame-height]'),
                      lock: root.querySelector('[data-frame-lock]'),
                      position: root.querySelector('[data-frame-position]'),
                      zoom: root.querySelector('[data-frame-zoom]'),
                      x: root.querySelector('[data-frame-x]'),
                      y: root.querySelector('[data-frame-y]'),
                      error: root.querySelector('[data-frame-error]'),
                      preview: root.querySelector('[data-frame-preview]'),
                  }
                : null,
            compressButton: root.querySelector('[data-compress-button]'),
            compressLabel: root.querySelector('[data-compress-label]'),
            spinner: root.querySelector('[data-spinner]'),
            status: root.querySelector('[data-status]'),
            result: {
                icon: root.querySelector('[data-savings-icon]'),
                sizes: root.querySelector('[data-savings-sizes]'),
                headline: root.querySelector('[data-savings-headline]'),
                detail: root.querySelector('[data-savings-detail]'),
                notices: root.querySelector('[data-notices]'),
                download: root.querySelector('[data-download]'),
                compareBefore: root.querySelector('[data-compare-before]'),
                compareAfter: root.querySelector('[data-compare-after]'),
                sideBefore: root.querySelector('[data-side-before]'),
                sideAfter: root.querySelector('[data-side-after]'),
                sideBeforeSize: root.querySelector('[data-side-before-size]'),
                sideAfterSize: root.querySelector('[data-side-after-size]'),
            },
        };

        this.originalFormatText = this.el.originalFormatLabel?.textContent.trim() ?? '';
        this.compressButtonText = this.el.compressLabel.textContent.trim();
        this.comparison = initComparison(root);
        this.bindEvents();
        this.syncControls();
        track('compressor_opened');
    }

    bindEvents() {
        const { dropzone, fileInput, form, qualityInput, customTargetInput, result } = this.el;

        fileInput.addEventListener('change', () => {
            if (fileInput.files?.length) {
                this.handleFiles([...fileInput.files], 'picker');
            }
        });

        dropzone.addEventListener('click', (event) => {
            if (!event.target.closest('label')) {
                fileInput.click();
            }
        });

        ['dragenter', 'dragover'].forEach((type) =>
            dropzone.addEventListener(type, (event) => {
                event.preventDefault();
                dropzone.dataset.dragging = '';
            }),
        );

        ['dragleave', 'dragend'].forEach((type) =>
            dropzone.addEventListener(type, (event) => {
                if (!dropzone.contains(event.relatedTarget)) {
                    delete dropzone.dataset.dragging;
                }
            }),
        );

        dropzone.addEventListener('drop', (event) => {
            event.preventDefault();
            delete dropzone.dataset.dragging;
            const files = [...(event.dataTransfer?.files ?? [])];

            if (files.length) {
                this.handleFiles(files, 'drop');
            }
        });

        ['dragover', 'drop'].forEach((type) =>
            window.addEventListener(type, (event) => {
                if (event.dataTransfer?.types?.includes('Files') && !dropzone.contains(event.target)) {
                    event.preventDefault();
                }
            }),
        );

        document.addEventListener('paste', (event) => {
            const file = [...(event.clipboardData?.files ?? [])].find((item) => item.type.startsWith('image/'));
            const target = event.target;

            if (!file || this.busy || target.closest?.('input, textarea, [contenteditable="true"]')) {
                return;
            }

            event.preventDefault();
            this.handleFile(file, 'paste');
        });

        form.addEventListener('input', () => this.syncControls());
        form.addEventListener('change', () => this.syncControls());
        qualityInput.addEventListener('input', () => this.syncControls());
        customTargetInput.addEventListener('input', () => this.setCustomTargetError(null));
        this.bindFrameEvents();

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            this.compress();
        });

        this.root.querySelectorAll('[data-reset]').forEach((button) => button.addEventListener('click', () => this.reset()));

        this.root.querySelectorAll('[data-adjust]').forEach((button) =>
            button.addEventListener('click', () => {
                this.showStage('configure');
                this.el.compressButton.focus();
            }),
        );

        this.el.batch?.zip.addEventListener('click', () => this.downloadZip());

        this.root.querySelectorAll('[data-quick-target]').forEach((button) =>
            button.addEventListener('click', (event) => {
                // The chips sit inside the drop zone, whose own click handler would open the file picker a second time.
                event.stopPropagation();
                this.setTarget(Number(button.dataset.quickTarget));
                track('quick_target_chosen', { target_kb: Number(button.dataset.quickTarget) });
                this.el.fileInput.click();
            }),
        );

        this.bindInstallOffer();

        result.download.addEventListener('click', () => {
            track('image_downloaded', { format: this.state.result?.blob.type, processed_on: this.state.result?.processedOn });
            this.offerInstall();
        });
    }

    bindFrameEvents() {
        const frame = this.el.frame;

        if (!frame) {
            return;
        }

        frame.presets.forEach((radio) => radio.addEventListener('change', () => this.applyFramePreset(Number(radio.value))));

        frame.width.addEventListener('input', () => {
            this.clearFramePreset();
            this.keepProportions('width');
        });

        frame.height.addEventListener('input', () => {
            this.clearFramePreset();
            this.keepProportions('height');
        });

        frame.lock.addEventListener('change', () => {
            this.clearFramePreset();
            this.keepProportions('width');
        });

        [frame.zoom, frame.x, frame.y].forEach((input) => input.addEventListener('input', () => this.syncFrame()));
    }

    /** Fills the size fields from the page's default preset, or with the image's own size. */
    initFrame() {
        const frame = this.el.frame;

        if (!frame || !this.state.image) {
            return;
        }

        const preset = this.settings.frame.default;
        frame.zoom.value = 100;
        frame.x.value = 50;
        frame.y.value = 50;

        if (Number.isInteger(preset) && this.settings.frame.presets?.[preset]) {
            frame.presets[preset].checked = true;
            this.applyFramePreset(preset);

            return;
        }

        frame.width.value = this.state.image.naturalWidth;
        frame.height.value = this.state.image.naturalHeight;
        this.syncFrame();
    }

    applyFramePreset(index) {
        const preset = this.settings.frame.presets?.[index];
        const { image } = this.state;
        const frame = this.el.frame;

        if (!preset || !image) {
            return;
        }

        if (preset.percent) {
            frame.lock.checked = true;
            frame.width.value = Math.max(1, Math.round((image.naturalWidth * preset.percent) / 100));
            this.keepProportions('width');

            return;
        }

        frame.width.value = preset.width;
        frame.height.value = preset.height;
        frame.lock.checked = Math.abs(preset.width / preset.height - image.naturalWidth / image.naturalHeight) < 0.01;
        this.syncFrame();
    }

    clearFramePreset() {
        this.el.frame.presets.forEach((radio) => (radio.checked = false));
    }

    keepProportions(changed) {
        const { image } = this.state;
        const frame = this.el.frame;

        if (image && frame.lock.checked) {
            const ratio = image.naturalWidth / image.naturalHeight;

            if (changed === 'width' && Number(frame.width.value) > 0) {
                frame.height.value = Math.max(1, Math.round(Number(frame.width.value) / ratio));
            } else if (changed === 'height' && Number(frame.height.value) > 0) {
                frame.width.value = Math.max(1, Math.round(Number(frame.height.value) * ratio));
            }
        }

        this.syncFrame();
    }

    /**
     * The source rectangle and output size the image is drawn with: null when it keeps its own size, false when the
     * entered size is invalid. A different shape crops the image from the chosen position; it is never stretched.
     */
    readFrame() {
        const frame = this.el.frame;
        const { image } = this.state;

        if (!frame || !image) {
            return null;
        }

        const width = Number(frame.width.value);
        const height = Number(frame.height.value);
        const max = this.settings.frame.maxDimension;

        if (![width, height].every((value) => Number.isInteger(value) && value >= 16 && value <= max)) {
            return false;
        }

        const sourceWidth = image.naturalWidth;
        const sourceHeight = image.naturalHeight;

        if (frame.lock.checked) {
            return width === sourceWidth && height === sourceHeight ? null : { sx: 0, sy: 0, sw: sourceWidth, sh: sourceHeight, width, height };
        }

        const ratio = width / height;
        const zoom = Number(frame.zoom.value) / 100;
        let sw = sourceWidth / sourceHeight > ratio ? sourceHeight * ratio : sourceWidth;
        let sh = sw / ratio;
        sw /= zoom;
        sh /= zoom;

        return {
            sx: ((sourceWidth - sw) * Number(frame.x.value)) / 100,
            sy: ((sourceHeight - sh) * Number(frame.y.value)) / 100,
            sw,
            sh,
            width,
            height,
        };
    }

    /** Shows the crop controls and a live preview when the new size crops the image. */
    syncFrame() {
        const frame = this.el.frame;

        if (!frame) {
            return;
        }

        this.setFrameError(null);
        const cropping = !frame.lock.checked;
        frame.position.hidden = !cropping;

        const settings = this.state.image ? this.readFrame() : null;
        const showPreview = cropping && settings;
        frame.preview.hidden = !showPreview;
        this.el.preview.image.hidden = Boolean(showPreview);

        if (!showPreview) {
            return;
        }

        cancelAnimationFrame(this.framePreviewRequest);
        this.framePreviewRequest = requestAnimationFrame(() => {
            const scale = Math.min(1, 640 / Math.max(settings.width, settings.height));
            const preview = renderFrame(this.state.image, { ...settings, width: Math.max(1, Math.round(settings.width * scale)), height: Math.max(1, Math.round(settings.height * scale)) });
            frame.preview.width = preview.width;
            frame.preview.height = preview.height;
            frame.preview.getContext('2d').drawImage(preview, 0, 0);
            preview.width = 0;
            preview.height = 0;
        });
    }

    setFrameError(message) {
        const frame = this.el.frame;

        if (!frame) {
            return;
        }

        frame.error.hidden = !message;
        frame.error.textContent = message ?? '';
        [frame.width, frame.height].forEach((input) => input.setAttribute('aria-invalid', message ? 'true' : 'false'));
    }

    /** Selects a target size: its preset when there is one, otherwise Custom size with the value filled in. */
    setTarget(kb) {
        const preset = this.el.form.querySelector(`input[name="target"][value="${kb}"]`);

        if (preset) {
            preset.checked = true;
        } else {
            this.el.form.querySelector('[data-target-custom-radio]').checked = true;
            this.el.customTargetInput.value = kb;
        }

        this.syncControls();
    }

    /**
     * Browsers that can install the site as an app fire beforeinstallprompt. The offer is shown once, after a
     * successful download, and never again once it has been answered.
     */
    bindInstallOffer() {
        this.installButtons = [...this.root.querySelectorAll('[data-install]')];

        window.addEventListener('beforeinstallprompt', (event) => {
            event.preventDefault();
            this.installPrompt = event;
        });

        window.addEventListener('appinstalled', () => {
            this.installPrompt = null;
            this.installButtons.forEach((button) => (button.hidden = true));
            track('app_installed');
        });

        this.installButtons.forEach((button) =>
            button.addEventListener('click', async () => {
                const prompt = this.installPrompt;
                this.installPrompt = null;
                this.installButtons.forEach((other) => (other.hidden = true));
                this.rememberInstallOffer();

                if (prompt) {
                    prompt.prompt();
                    const { outcome } = await prompt.userChoice;
                    track('app_install_prompt', { outcome });
                }
            }),
        );
    }

    offerInstall() {
        if (!this.installPrompt || this.installOfferAnswered()) {
            return;
        }

        this.installButtons.forEach((button) => (button.hidden = false));
    }

    installOfferAnswered() {
        try {
            return localStorage.getItem('picscompressor_install_offered') === '1';
        } catch {
            return true;
        }
    }

    rememberInstallOffer() {
        try {
            localStorage.setItem('picscompressor_install_offered', '1');
        } catch {
            // Storage may be blocked (private mode); the offer then simply does not persist.
        }
    }

    /** Routes one file to the single-image flow, and several to a batch (on pages that allow batches). */
    async handleFiles(files, source) {
        if (this.busy) {
            return;
        }

        if (files.length === 1 || this.settings.maxBatch <= 1 || !this.el.batch) {
            return this.handleFile(files[0], source);
        }

        this.clearError();
        const accepted = this.settings.input ?? [];
        const items = [];
        const skipped = [];

        for (const file of files.slice(0, this.settings.maxBatch)) {
            const mime = file.size > 0 ? await detectMime(file) : null;
            let reason = null;

            if (file.size > this.settings.maxBytes) {
                reason = this.t('too_large', { mb: Math.round(this.settings.maxBytes / 1048576) });
            } else if (!mime) {
                reason = this.t('unsupported');
            } else if (accepted.length && !accepted.includes(mime)) {
                reason = this.t('wrong_format', { formats: this.settings.inputLabel });
            }

            reason ? skipped.push({ file, reason }) : items.push({ file, mime, status: 'waiting', result: null, resultUrl: null, error: null });
        }

        const overflow = files.length > this.settings.maxBatch;

        if (items.length === 0) {
            return this.fail(skipped[0]?.reason ?? this.t('unsupported'), 'batch_none_valid');
        }

        if (items.length === 1 && !overflow) {
            return this.handleFile(items[0].file, source);
        }

        this.releaseUrls();
        this.releaseBatchUrls();
        this.state = { file: null, mime: null, image: null, sourceUrl: null, resultUrl: null, result: null, batch: items };

        const { batch } = this.el;
        batch.single.hidden = true;
        batch.panel.hidden = false;
        batch.count.textContent = this.t('batch_count', { count: items.length });
        batch.list.replaceChildren(...items.map((item) => this.batchRow(item)));
        batch.skipped.replaceChildren(
            ...[
                ...(overflow ? [this.t('batch_too_many', { max: this.settings.maxBatch })] : []),
                ...skipped.map(({ file, reason }) => this.t('batch_skipped', { name: file.name || this.t('pasted_image'), reason })),
            ].map((message) => {
                const li = document.createElement('li');
                li.className = 'rounded-lg border border-warning-200 bg-warning-50 px-3.5 py-2.5 text-sm text-warning-800';
                li.textContent = message;

                return li;
            }),
        );

        this.syncControls();
        this.showStage('configure');
        this.announce(this.t('batch_loaded', { count: items.length }));
        this.el.compressButton.focus({ preventScroll: true });
        track('batch_uploaded', { count: items.length, skipped: skipped.length, source });
    }

    batchRow(item) {
        const li = document.createElement('li');
        li.className = 'flex items-center justify-between gap-3 bg-surface px-3.5 py-2.5 text-sm';
        const name = document.createElement('span');
        name.className = 'min-w-0 truncate font-medium text-ink';
        name.textContent = item.file.name || this.t('pasted_image');
        name.title = item.file.name || '';
        const meta = document.createElement('span');
        meta.className = 'shrink-0 text-muted';
        meta.textContent = `${FORMAT_LABELS[item.mime]} · ${formatBytes(item.file.size)}`;
        const status = document.createElement('span');
        status.className = 'shrink-0 text-xs text-muted';
        status.textContent = this.t('batch_waiting');
        item.statusNode = status;
        const right = document.createElement('span');
        right.className = 'flex shrink-0 items-center gap-3';
        right.append(meta, status);
        li.append(name, right);

        return li;
    }

    /** Compresses the batch one image at a time, so only one decoded image is held in memory. */
    async runBatch({ quality, targetKb, outputMime }) {
        const items = this.state.batch;
        const job = ++this.job;
        const targetBytes = targetKb ? targetKb * 1024 : null;
        this.setBusy(true, this.t('batch_progress', { current: 1, total: items.length }));
        track('batch_started', { count: items.length, output: outputMime, quality, target_kb: targetKb ?? 0 });

        for (const [index, item] of items.entries()) {
            if (job !== this.job) {
                return;
            }

            this.el.status.textContent = this.t('batch_progress', { current: index + 1, total: items.length });
            item.statusNode.textContent = this.t('batch_working');
            const mime = outputMime ?? item.mime;
            const sourceUrl = URL.createObjectURL(item.file);

            try {
                const image = await loadImage(sourceUrl);

                if (image.naturalWidth * image.naturalHeight > this.settings.maxPixels) {
                    throw new CompressionError(this.t('too_many_pixels'));
                }

                if (usesServer(mime) && image.naturalWidth * image.naturalHeight > this.settings.serverMaxPixels) {
                    throw new CompressionError(this.t('server_too_many_pixels'));
                }

                const result = await this.runEngine({ file: item.file, image, mime, quality, targetBytes, frame: null, job });

                if (job !== this.job) {
                    return;
                }

                if (item.resultUrl) {
                    URL.revokeObjectURL(item.resultUrl);
                }

                item.result = { ...result, targetBytes };
                item.resultUrl = URL.createObjectURL(result.blob);
                item.error = null;
                item.status = 'done';
                item.statusNode.textContent = `${formatBytes(result.blob.size)}`;
            } catch (error) {
                if (job !== this.job || error.name === 'AbortError') {
                    return;
                }

                item.result = null;
                item.error = error instanceof CompressionError && error.message.includes(' ') ? error.message : this.t('batch_failed');
                item.status = 'failed';
                item.statusNode.textContent = this.t('batch_failed');
            } finally {
                URL.revokeObjectURL(sourceUrl);
            }
        }

        this.setBusy(false);
        this.abortController = null;
        this.showBatchResult();
    }

    showBatchResult() {
        const items = this.state.batch;
        const done = items.filter((item) => item.result);
        const { batch } = this.el;
        const original = done.reduce((sum, item) => sum + item.file.size, 0);
        const compressed = done.reduce((sum, item) => sum + item.result.blob.size, 0);
        const saved = original ? ((original - compressed) / original) * 100 : 0;
        const names = uniqueNames(done.map((item) => outputFilename(item.file.name, item.result.blob.type)));
        done.forEach((item, index) => (item.downloadName = names[index]));

        batch.headline.textContent = this.t(saved >= 0 ? 'batch_done' : 'batch_done_larger', { count: done.length, percent: formatPercent(saved) });
        batch.detail.textContent = this.t('batch_detail', { original: formatBytes(original), compressed: formatBytes(compressed) });
        batch.zip.disabled = done.length === 0;

        batch.results.replaceChildren(
            ...items.map((item) => {
                const li = document.createElement('li');
                li.className = 'flex flex-col gap-2 bg-surface px-3.5 py-3 text-sm sm:flex-row sm:items-center sm:justify-between';
                const info = document.createElement('div');
                info.className = 'min-w-0';
                const name = document.createElement('p');
                name.className = 'truncate font-medium text-ink';
                name.textContent = item.file.name || this.t('pasted_image');
                const detail = document.createElement('p');
                detail.className = 'text-muted';
                info.append(name, detail);
                li.append(info);

                if (!item.result) {
                    detail.className = 'text-danger-700';
                    detail.textContent = item.error ?? this.t('batch_failed');

                    return li;
                }

                const { result } = item;
                const change = ((item.file.size - result.blob.size) / item.file.size) * 100;
                const notes = [`${formatBytes(item.file.size)} → ${formatBytes(result.blob.size)}`, change >= 0 ? `−${formatPercent(change)}` : `+${formatPercent(change)}`, formatDimensions(result.width, result.height)];

                if (result.targetBytes && result.targetMet === false) {
                    notes.push(this.t('batch_target_missed'));
                }

                if (change < 0) {
                    notes.push(this.t('batch_larger'));
                }

                detail.textContent = notes.join(' · ');
                const link = document.createElement('a');
                link.className = 'btn btn-secondary shrink-0';
                link.href = item.resultUrl;
                link.download = item.downloadName;
                link.textContent = this.t('batch_download');
                link.addEventListener('click', () => {
                    track('image_downloaded', { format: result.blob.type, processed_on: result.processedOn, batch: true });
                    this.offerInstall();
                });
                li.append(link);

                return li;
            }),
        );

        this.showStage('batch-result');
        batch.headline.focus({ preventScroll: true });
        this.root.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
        this.announce(`${batch.headline.textContent}. ${batch.detail.textContent}`);
        track('batch_completed', { count: done.length, failed: items.length - done.length, saved_percent: Math.round(saved * 10) / 10 });
    }

    async downloadZip() {
        const done = (this.state.batch ?? []).filter((item) => item.result);
        const { zip, zipLabel } = this.el.batch;

        if (!done.length || zip.disabled) {
            return;
        }

        const label = zipLabel.textContent;
        zip.disabled = true;
        zipLabel.textContent = this.t('batch_zip_preparing');

        try {
            const archive = await createZip(done.map((item) => ({ name: item.downloadName, blob: item.result.blob })));
            const url = URL.createObjectURL(archive);
            const link = document.createElement('a');
            link.href = url;
            link.download = this.t('batch_zip_name');
            document.body.append(link);
            link.click();
            link.remove();
            setTimeout(() => URL.revokeObjectURL(url), 60_000);
            track('batch_zip_downloaded', { count: done.length });
            this.offerInstall();
        } catch {
            this.fail(this.t('failed'), 'zip_failed');
        } finally {
            zip.disabled = false;
            zipLabel.textContent = label;
        }
    }

    releaseBatchUrls() {
        (this.state.batch ?? []).forEach((item) => item.resultUrl && URL.revokeObjectURL(item.resultUrl));
    }

    /** Compresses one decoded image in the browser, or on the server when the browser cannot encode the format. */
    async runEngine({ file, image, mime, quality, targetBytes, frame, job }) {
        if (usesServer(mime)) {
            this.abortController = new AbortController();
            const upload = frame ? await frameToFile(image, frame, file.name || 'image') : file;

            if (upload.size > this.settings.maxBytes) {
                throw new CompressionError(this.t('server_too_many_pixels'));
            }

            return compressOnServer(upload, { endpoint: this.settings.endpoint, mime, quality, targetBytes, signal: this.abortController.signal });
        }

        return compressInBrowser(image, {
            mime,
            quality,
            targetBytes,
            frame,
            onProgress: (message) => {
                if (job === this.job && !this.state.batch) {
                    this.el.status.textContent = `${message}…`;
                }
            },
        });
    }

    async handleFile(file, source) {
        if (this.busy) {
            return;
        }

        this.clearError();

        if (file.size > this.settings.maxBytes) {
            return this.fail(this.t('too_large', { mb: Math.round(this.settings.maxBytes / 1048576) }), 'too_large');
        }

        const mime = file.size > 0 ? await detectMime(file) : null;

        if (!mime) {
            return this.fail(this.t('unsupported'), 'unsupported_format');
        }

        const accepted = this.settings.input ?? [];

        if (accepted.length && !accepted.includes(mime)) {
            return this.fail(this.t('wrong_format', { formats: this.settings.inputLabel }), 'wrong_format');
        }

        const sourceUrl = URL.createObjectURL(file);
        let image;

        try {
            image = await loadImage(sourceUrl);
        } catch {
            URL.revokeObjectURL(sourceUrl);

            return this.fail(this.t('invalid'), 'invalid_image');
        }

        if (!image.naturalWidth || !image.naturalHeight) {
            URL.revokeObjectURL(sourceUrl);

            return this.fail(this.t('invalid'), 'invalid_image');
        }

        if (image.naturalWidth * image.naturalHeight > this.settings.maxPixels) {
            URL.revokeObjectURL(sourceUrl);

            return this.fail(this.t('too_many_pixels'), 'too_many_pixels');
        }

        this.releaseUrls();
        this.releaseBatchUrls();
        this.state = { file, mime, image, sourceUrl, resultUrl: null, result: null };

        if (this.el.batch) {
            this.el.batch.single.hidden = false;
            this.el.batch.panel.hidden = true;
        }

        const { preview } = this.el;
        preview.image.src = sourceUrl;
        preview.name.textContent = file.name || this.t('pasted_image');
        preview.name.title = file.name || '';
        preview.dimensions.textContent = formatDimensions(image.naturalWidth, image.naturalHeight);
        preview.size.textContent = formatBytes(file.size);
        preview.format.textContent = FORMAT_LABELS[mime];

        this.syncControls();
        this.initFrame();
        this.showStage('configure');
        this.announce(this.t('loaded', { name: preview.name.textContent, dimensions: preview.dimensions.textContent, size: preview.size.textContent }));
        this.el.compressButton.focus({ preventScroll: true });

        track('image_uploaded', { format: FORMAT_LABELS[mime], size_kb: Math.round(file.size / 1024), source });
    }

    readSettings() {
        const data = new FormData(this.el.form);
        const target = data.get('target');
        const output = data.get('output');
        let targetKb = null;

        if (target === 'custom') {
            const value = Number(this.el.customTargetInput.value);
            targetKb = Number.isInteger(value) && value >= 5 && value <= this.settings.maxCustomTargetKb ? value : NaN;
        } else if (target) {
            targetKb = Number(target);
        }

        return {
            quality: Number(data.get('quality')),
            targetKb,
            targetMode: target,
            outputMime: output === 'original' || !output ? this.state.mime : output,
        };
    }

    syncControls() {
        const { quality, targetKb, targetMode, outputMime } = this.readSettings();
        const el = this.el;

        el.qualityValue.textContent = String(quality);
        el.customTarget.hidden = targetMode !== 'custom';

        if (targetMode === 'custom' && Number.isNaN(targetKb)) {
            el.targetSummary.textContent = this.t('target_enter');
        } else if (targetKb) {
            el.targetSummary.textContent = this.t('target_summary', { size: formatBytes(targetKb * 1024) });
        } else {
            el.targetSummary.textContent = this.t('no_target');
        }

        const isPng = outputMime === 'image/png';

        el.qualityHelp.textContent = targetKb
            ? this.t('quality_target')
            : isPng
              ? this.t('quality_png')
              : this.t('quality_default');

        if (el.originalFormatLabel) {
            el.originalFormatLabel.textContent = this.state.mime ? this.t('same_format', { format: FORMAT_LABELS[this.state.mime] }) : this.originalFormatText;
        }

        const help = [];

        if (isPng) {
            help.push(quality === 100 ? this.t('png_lossless') : this.t('png_help'));

            if (usesServer(outputMime)) {
                help.push(this.t('png_server'));
            }
        } else if (outputMime === 'image/webp') {
            help.push(this.t('webp_help'));

            if (!supportsWebpEncoding()) {
                help.push(this.t('webp_server'));
            }
        } else if (outputMime === 'image/jpeg' && this.state.mime && this.state.mime !== 'image/jpeg') {
            help.push(this.t('jpg_transparency'));
        } else if (outputMime === 'image/jpeg') {
            help.push(this.t('jpg_help'));
        }

        el.outputHelp.textContent = help.join(' ');

        if (!this.busy) {
            el.compressLabel.textContent = this.compressLabel();
        }
    }

    compressLabel() {
        return this.state.batch ? this.t('batch_compress', { count: this.state.batch.length }) : this.compressButtonText;
    }

    setCustomTargetError(message) {
        const { customTargetInput, customTargetError } = this.el;
        customTargetError.hidden = !message;
        customTargetError.textContent = message ?? '';
        customTargetInput.setAttribute('aria-invalid', message ? 'true' : 'false');
    }

    async compress() {
        if (this.busy || (!this.state.file && !this.state.batch)) {
            return;
        }

        this.clearError();
        const { quality, targetKb, outputMime } = this.readSettings();

        if (Number.isNaN(targetKb)) {
            this.setCustomTargetError(this.t('custom_target', { max: this.settings.maxCustomTargetKb }));
            this.el.customTargetInput.focus();

            return;
        }

        if (this.state.batch) {
            return this.runBatch({ quality, targetKb, outputMime });
        }

        const { file, image } = this.state;
        const frame = this.readFrame();
        const onServer = usesServer(outputMime);

        if (frame === false) {
            this.setFrameError(this.t('frame_invalid', { max: this.settings.frame.maxDimension }));
            this.el.frame.width.focus();

            return;
        }

        const pixels = frame ? frame.width * frame.height : image.naturalWidth * image.naturalHeight;

        if (frame && pixels > this.settings.maxPixels) {
            this.setFrameError(this.t('frame_too_many_pixels'));

            return;
        }

        if (onServer && pixels > this.settings.serverMaxPixels) {
            return this.fail(this.t('server_too_many_pixels'), 'too_many_pixels');
        }

        const job = ++this.job;
        const targetBytes = targetKb ? targetKb * 1024 : null;
        this.setBusy(true, onServer ? this.t('uploading') : this.t('compressing_browser'));
        track('compression_started', { output: FORMAT_LABELS[outputMime], quality, target_kb: targetKb ?? 0, processed_on: onServer ? 'server' : 'browser' });

        try {
            const result = await this.runEngine({ file, image, mime: outputMime, quality, targetBytes, frame, job });

            if (job !== this.job) {
                return;
            }

            this.showResult({ ...result, targetBytes, frame });
        } catch (error) {
            if (job !== this.job || error.name === 'AbortError') {
                return;
            }

            const message = error instanceof CompressionError && error.message.includes(' ') ? error.message : this.t('failed');
            this.fail(message, 'compression_failed');
        } finally {
            if (job === this.job) {
                this.setBusy(false);
                this.abortController = null;
            }
        }
    }

    showResult(result) {
        const { file, image, sourceUrl, mime } = this.state;
        const el = this.el.result;

        if (this.state.resultUrl) {
            URL.revokeObjectURL(this.state.resultUrl);
        }

        const resultUrl = URL.createObjectURL(result.blob);
        this.state.resultUrl = resultUrl;
        this.state.result = result;

        const originalSize = file.size;
        const compressedSize = result.blob.size;
        const saved = ((originalSize - compressedSize) / originalSize) * 100;
        const smaller = compressedSize < originalSize;

        el.headline.textContent = smaller
            ? this.t('saved', { percent: formatPercent(saved) })
            : compressedSize === originalSize
              ? this.t('unchanged')
              : this.t('larger', { percent: formatPercent(saved) });
        el.detail.textContent = this.t('detail', { original: formatBytes(originalSize), compressed: formatBytes(compressedSize), saved: smaller ? formatPercent(saved) : '0%' });

        if (el.sizes) {
            el.sizes.textContent = `${formatBytes(originalSize)} → ${formatBytes(compressedSize)}`;
        }
        el.icon.className = smaller
            ? 'flex size-11 shrink-0 items-center justify-center rounded-full bg-success-50 text-success-700 ring-1 ring-success-600/20'
            : 'flex size-11 shrink-0 items-center justify-center rounded-full bg-warning-50 text-warning-800 ring-1 ring-warning-200';

        el.download.href = resultUrl;
        el.download.download = outputFilename(file.name, result.blob.type);

        el.compareBefore.src = sourceUrl;
        el.compareAfter.src = resultUrl;
        el.sideBefore.src = sourceUrl;
        el.sideAfter.src = resultUrl;
        el.sideBeforeSize.textContent = formatBytes(originalSize);
        el.sideAfterSize.textContent = formatBytes(compressedSize);

        const stats = {
            'original-size': formatBytes(originalSize),
            'original-dimensions': formatDimensions(image.naturalWidth, image.naturalHeight),
            'original-format': FORMAT_LABELS[mime],
            'compressed-size': formatBytes(compressedSize),
            'compressed-dimensions': formatDimensions(result.width, result.height),
            'compressed-format': FORMAT_LABELS[result.blob.type] ?? FORMAT_LABELS[mime],
        };

        Object.entries(stats).forEach(([key, value]) => {
            this.root.querySelector(`[data-stat="${key}"]`).textContent = value;
        });

        this.renderNotices(result, { smaller, originalSize, sourceWidth: image.naturalWidth, sourceHeight: image.naturalHeight });
        this.comparison.reset();
        this.showStage('result');

        el.headline.focus({ preventScroll: true });
        this.root.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
        this.announce(`${el.headline.textContent}. ${el.detail.textContent}`);

        track('compression_completed', {
            output: FORMAT_LABELS[result.blob.type],
            saved_percent: Math.round(saved * 10) / 10,
            target_met: result.targetMet,
            processed_on: result.processedOn,
        });
    }

    renderNotices(result, { smaller, originalSize, sourceWidth, sourceHeight }) {
        const notices = [];

        if (result.targetBytes && result.targetMet) {
            notices.push(['success', this.t('target_reached', { target: formatBytes(result.targetBytes), produced: formatBytes(result.blob.size) })]);
        } else if (result.targetBytes && result.targetMet === false) {
            notices.push(['warning', this.t('target_missed', { target: formatBytes(result.targetBytes) })]);
        }

        if (result.frame) {
            notices.push(['info', this.t('framed', { size: formatDimensions(result.frame.width, result.frame.height) })]);
        }

        if (result.resized) {
            const from = result.frame ? formatDimensions(result.frame.width, result.frame.height) : formatDimensions(sourceWidth, sourceHeight);
            notices.push(['info', this.t('resized', { from, to: formatDimensions(result.width, result.height) })]);
        }

        if (!smaller) {
            notices.push(['warning', this.t('already_optimized', { size: formatBytes(originalSize) })]);
        }

        notices.push(['info', result.processedOn === 'server'
            ? this.t('processed_server')
            : this.t('processed_browser')]);

        const styles = {
            success: 'border-success-600/25 bg-success-50 text-success-700',
            warning: 'border-warning-200 bg-warning-50 text-warning-800',
            info: 'border-line bg-canvas text-body',
        };

        this.el.result.notices.replaceChildren(
            ...notices.map(([type, text]) => {
                const item = document.createElement('li');
                item.className = `rounded-lg border px-3.5 py-2.5 text-sm ${styles[type]}`;
                item.textContent = text;

                return item;
            }),
        );
    }

    reset() {
        this.job++;
        this.abortController?.abort();
        this.abortController = null;
        this.setBusy(false);
        this.releaseUrls();
        this.releaseBatchUrls();
        this.state = { file: null, mime: null, image: null, sourceUrl: null, resultUrl: null, result: null };

        if (this.el.batch) {
            this.el.batch.single.hidden = false;
            this.el.batch.panel.hidden = true;
            this.el.batch.list.replaceChildren();
            this.el.batch.skipped.replaceChildren();
            this.el.batch.results.replaceChildren();
        }

        const { preview, result, fileInput, form } = this.el;
        [preview.image, result.compareBefore, result.compareAfter, result.sideBefore, result.sideAfter].forEach((img) => img.removeAttribute('src'));
        result.download.setAttribute('href', '#');
        result.notices.replaceChildren();
        this.root.querySelectorAll('[data-stat]').forEach((node) => (node.textContent = ''));

        fileInput.value = '';
        form.reset();
        this.setCustomTargetError(null);
        this.syncFrame();
        this.clearError();
        this.syncControls();
        this.comparison.reset();
        this.showStage('upload');
        this.announce(this.t('ready'));
        fileInput.focus({ preventScroll: true });
    }

    releaseUrls() {
        [this.state.sourceUrl, this.state.resultUrl].filter(Boolean).forEach((url) => URL.revokeObjectURL(url));
    }

    showStage(name) {
        this.el.stages.forEach((stage) => {
            stage.hidden = stage.dataset.stage !== name;
        });
    }

    setBusy(busy, message = '') {
        this.busy = busy;
        const { compressButton, compressLabel, spinner, status, form } = this.el;
        compressButton.disabled = busy;
        compressButton.setAttribute('aria-busy', String(busy));
        compressLabel.textContent = busy ? this.t('compressing') : this.compressLabel();
        spinner.classList.toggle('hidden', !busy);
        status.textContent = message;
        form.querySelectorAll('input').forEach((input) => {
            input.disabled = busy;
        });
    }

    fail(message, code) {
        this.el.errorMessage.textContent = message;
        this.el.errorRegion.hidden = false;
        this.el.fileInput.value = '';
        track('compression_error', { error: code });
    }

    clearError() {
        this.el.errorRegion.hidden = true;
        this.el.errorMessage.textContent = '';
    }

    t(key, values) {
        return fillTokens(this.messages[key] ?? '', values);
    }

    announce(message) {
        this.el.live.textContent = message;
    }
}

document.querySelectorAll('[data-compressor]').forEach((root) => new Compressor(root));
